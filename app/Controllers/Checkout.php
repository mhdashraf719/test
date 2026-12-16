<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Store;
use Throwable;

class Checkout extends BaseController
{
    public function index(): string|RedirectResponse
    {
        $lines    = $this->cart->lines();
        $subtotal = $this->cart->subtotal($lines);

        if ($lines === []) {
            return redirect()->to(base_url('cart'))->with('error', 'Your bag is empty. Add a piece before checking out.');
        }

        if ($this->cart->hasStockIssue($lines)) {
            return redirect()->to(base_url('cart'))->with('error', 'One or more pieces in your bag have limited stock. Please update the quantity first.');
        }

        $store          = config(Store::class);
        $shippingMethod = (string) (old('shipping_method') ?? 'standard');
        if (! array_key_exists($shippingMethod, $store->shippingMethods)) {
            $shippingMethod = 'standard';
        }

        $shippingCosts = [];
        foreach (array_keys($store->shippingMethods) as $method) {
            $shippingCosts[$method] = store_shipping_cost($method, $subtotal);
        }

        $shipping = $shippingCosts[$shippingMethod];

        return $this->render('checkout', [
            'title'           => 'Checkout — Nicky Collections by Nimzana',
            'metaDescription' => 'Complete your order from Nicky Collections by Nimzana.',
            'active'          => 'cart',
            'lines'           => $lines,
            'subtotal'        => $subtotal,
            'shippingMethod'  => $shippingMethod,
            'shippingCosts'   => $shippingCosts,
            'shipping'        => $shipping,
            'total'           => $subtotal + $shipping,
            'errors'          => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function place(): RedirectResponse
    {
        $lines    = $this->cart->lines();
        $subtotal = $this->cart->subtotal($lines);
        $store    = config(Store::class);

        if ($lines === []) {
            return redirect()->to(base_url('cart'))->with('error', 'Your bag is empty. Add a piece before checking out.');
        }

        $rules = [
            'customer_name'   => 'required|min_length[2]|max_length[100]',
            'email'           => 'required|valid_email|max_length[160]',
            'phone'           => 'required|min_length[6]|max_length[30]|regex_match[/^[0-9+()\-\s.]+$/]',
            'address'         => 'required|min_length[5]|max_length[200]',
            'apartment'       => 'permit_empty|max_length[120]',
            'city'            => 'required|min_length[2]|max_length[100]',
            'region'          => 'permit_empty|max_length[100]',
            'postal_code'     => 'required|min_length[2]|max_length[20]',
            'country'         => 'required|in_list[' . implode(',', $store->countries) . ']',
            'shipping_method' => 'required|in_list[' . implode(',', array_keys($store->shippingMethods)) . ']',
            'notes'           => 'permit_empty|max_length[500]',
        ];

        $messages = [
            'customer_name'   => ['required' => 'Please tell us your full name.', 'min_length' => 'Please enter your full name.'],
            'email'           => ['required' => 'Please add an email address.', 'valid_email' => 'Please enter a valid email address.'],
            'phone'           => ['required' => 'Please add a phone number.', 'regex_match' => 'Please use digits, spaces or + ( ) - only.'],
            'address'         => ['required' => 'Please add your street address.', 'min_length' => 'Please enter a complete street address.'],
            'city'            => ['required' => 'Please add your city.'],
            'postal_code'     => ['required' => 'Please add your postal code.', 'min_length' => 'Please enter a valid postal code.'],
            'country'         => ['required' => 'Please choose your country.', 'in_list' => 'Please choose a country from the list.'],
            'shipping_method' => ['required' => 'Please choose a delivery method.', 'in_list' => 'Please choose a delivery method from the list.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->to(base_url('checkout'))->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($this->cart->hasStockIssue($lines)) {
            return redirect()->to(base_url('cart'))->with('error', 'One or more pieces in your bag have limited stock. Please update the quantity first.');
        }

        $fields = ['customer_name', 'email', 'phone', 'address', 'apartment', 'city', 'region', 'postal_code', 'country', 'shipping_method', 'notes'];
        $input  = [];
        foreach ($fields as $field) {
            $value         = $this->request->getPost($field);
            $input[$field] = is_string($value) ? trim($value) : '';
        }

        $shippingMethod = $input['shipping_method'];
        $shippingCost   = store_shipping_cost($shippingMethod, $subtotal);
        $total          = $subtotal + $shippingCost;
        $now            = date('Y-m-d H:i:s');

        $db = db_connect();
        $db->transBegin();

        try {
            $orderNumber = $this->newOrderNumber();

            $orderId = (new OrderModel())->insert([
                'order_number'    => $orderNumber,
                'customer_name'   => $input['customer_name'],
                'email'           => $input['email'],
                'phone'           => $input['phone'],
                'address'         => $input['address'],
                'apartment'       => $input['apartment'] !== '' ? $input['apartment'] : null,
                'city'            => $input['city'],
                'region'          => $input['region'] !== '' ? $input['region'] : null,
                'postal_code'     => $input['postal_code'],
                'country'         => $input['country'],
                'shipping_method' => $shippingMethod,
                'shipping_cost'   => $shippingCost,
                'subtotal'        => $subtotal,
                'total'           => $total,
                'notes'           => $input['notes'] !== '' ? $input['notes'] : null,
                'status'          => 'Confirmed',
                'created_at'      => $now,
            ], true);

            if ($orderId === false) {
                throw new \RuntimeException('Could not create the order row.');
            }

            $items = new OrderItemModel();

            foreach ($lines as $line) {
                $product  = $line['product'];
                $quantity = (int) $line['quantity'];

                $updated = $db->table('products')
                    ->where('id', $product['id'])
                    ->where('stock >=', $quantity)
                    ->set('stock', 'stock - ' . $quantity, false)
                    ->update();

                if (! $updated || $db->affectedRows() !== 1) {
                    throw new \RuntimeException('Stock changed for product ' . $product['id']);
                }

                $inserted = $items->insert([
                    'order_id'     => $orderId,
                    'product_id'   => $product['id'],
                    'product_name' => $product['name'],
                    'product_slug' => $product['slug'],
                    'image'        => $product['image'],
                    'price'        => (int) $product['price'],
                    'quantity'     => $quantity,
                    'line_total'   => (int) $product['price'] * $quantity,
                    'created_at'   => $now,
                ]);

                if ($inserted === false) {
                    throw new \RuntimeException('Could not create an order item row.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('The order transaction failed.');
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Order could not be placed: {message}', ['message' => $e->getMessage()]);

            return redirect()->to(base_url('checkout'))->withInput()
                ->with('error', 'We could not place your order. Please check your bag and try again.');
        }

        $this->cart->clear();

        return redirect()->to(base_url('order/' . $orderNumber))
            ->with('success', 'Your order is confirmed. Thank you for shopping with us.');
    }

    public function confirmation(string $orderNumber): string
    {
        $order = (new OrderModel())->where('order_number', $orderNumber)->first();

        if ($order === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $items = (new OrderItemModel())
            ->where('order_id', $order['id'])
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->render('order_confirmation', [
            'title'           => 'Order ' . $order['order_number'] . ' — Nicky Collections by Nimzana',
            'metaDescription' => 'Your order confirmation from Nicky Collections by Nimzana.',
            'active'          => '',
            'order'           => $order,
            'items'           => $items,
        ]);
    }

    /**
     * A short, hard-to-guess public order reference, for example NC-261215-A1B2C3.
     */
    private function newOrderNumber(): string
    {
        $model = new OrderModel();

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $number = 'NC-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

            if ($model->where('order_number', $number)->countAllResults() === 0) {
                return $number;
            }
        }

        return 'NC-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
