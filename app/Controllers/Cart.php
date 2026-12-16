<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\HTTP\RedirectResponse;

class Cart extends BaseController
{
    public function index(): string
    {
        $lines    = $this->cart->lines();
        $subtotal = $this->cart->subtotal($lines);

        return $this->render('cart', [
            'title'           => 'Your Bag — Nicky Collections by Nimzana',
            'metaDescription' => 'Review the pieces in your bag and continue to checkout.',
            'active'          => 'cart',
            'lines'           => $lines,
            'subtotal'        => $subtotal,
            'hasStockIssue'   => $this->cart->hasStockIssue($lines),
            'featured'        => $lines === [] ? (new ProductModel())->featured(3) : [],
        ]);
    }

    public function add(): RedirectResponse
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) ($this->request->getPost('quantity') ?? 1);
        $returnTo  = store_return_path($this->request->getPost('return'), 'shop');
        $product   = (new ProductModel())->find($productId);

        if ($product === null) {
            return redirect()->to(base_url($returnTo))->with('error', 'That piece could not be found.');
        }

        $result = $this->cart->add($productId, $quantity, (int) $product['stock']);
        $name   = $product['name'];

        if ($result['sold_out']) {
            return redirect()->to(base_url($returnTo))->with('error', "So sorry — {$name} is sold out.");
        }

        if ($result['added'] > 0) {
            $message = $result['capped']
                ? "We added what we could. Your bag now has {$result['quantity']} × {$name}."
                : "{$name} was added to your bag.";

            return redirect()->to(base_url($returnTo))->with('success', $message);
        }

        return redirect()->to(base_url($returnTo))
            ->with('error', "You already have the maximum available quantity of {$name} in your bag.");
    }

    public function update(): RedirectResponse
    {
        $productId = (int) $this->request->getPost('product_id');
        $quantity  = (int) $this->request->getPost('quantity');
        $product   = (new ProductModel())->find($productId);

        if ($product === null) {
            $this->cart->remove($productId);

            return redirect()->to(base_url('cart'))->with('error', 'That piece is no longer available and was removed from your bag.');
        }

        $name   = $product['name'];
        $result = $this->cart->setQuantity($productId, $quantity, (int) $product['stock']);

        if ($result['removed']) {
            $message = $quantity <= 0
                ? "{$name} was removed from your bag."
                : "{$name} is no longer available and was removed from your bag.";

            return redirect()->to(base_url('cart'))->with('success', $message);
        }

        if ($result['capped']) {
            return redirect()->to(base_url('cart'))
                ->with('success', "Only {$result['quantity']} × {$name} can be added, so we updated your bag.");
        }

        return redirect()->to(base_url('cart'))->with('success', 'Your bag has been updated.');
    }

    public function remove(): RedirectResponse
    {
        $productId = (int) $this->request->getPost('product_id');
        $product   = (new ProductModel())->find($productId);

        $this->cart->remove($productId);

        $message = $product !== null
            ? "{$product['name']} was removed from your bag."
            : 'The piece was removed from your bag.';

        return redirect()->to(base_url('cart'))->with('success', $message);
    }
}
