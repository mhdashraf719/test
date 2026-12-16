<?php

namespace App\Libraries;

use App\Models\ProductModel;
use CodeIgniter\Session\Session;

/**
 * Session-backed shopping bag.
 * Only product IDs and quantities live in the session. Prices always come from the database.
 */
class ShoppingCart
{
    private const SESSION_KEY   = 'store_cart';
    private const MAX_PER_LINE  = 10;

    protected Session $session;

    public function __construct()
    {
        $this->session = session();
    }

    /**
     * @return array<int, int> Product ID => quantity
     */
    public function raw(): array
    {
        $raw = $this->session->get(self::SESSION_KEY);
        $raw = is_array($raw) ? $raw : [];

        $clean = [];
        foreach ($raw as $id => $qty) {
            $id  = (int) $id;
            $qty = (int) $qty;

            if ($id > 0 && $qty > 0) {
                $clean[$id] = min(self::MAX_PER_LINE, $qty);
            }
        }

        return $clean;
    }

    /**
     * @param array<int, int> $cart
     */
    protected function save(array $cart): void
    {
        $this->session->set(self::SESSION_KEY, $cart);
    }

    /**
     * Add a product, never going past its stock or the per-line limit.
     *
     * @return array{added: int, quantity: int, capped: bool, sold_out: bool, at_limit: bool}
     */
    public function add(int $productId, int $quantity, int $stock): array
    {
        $cart     = $this->raw();
        $quantity = max(1, min(self::MAX_PER_LINE, $quantity));
        $stock    = max(0, $stock);
        $current  = $cart[$productId] ?? 0;
        $limit    = min($stock, self::MAX_PER_LINE);
        $target   = min($limit, $current + $quantity);
        $added    = max(0, $target - $current);

        if ($added > 0) {
            $cart[$productId] = $target;
            $this->save($cart);
        }

        return [
            'added'    => $added,
            'quantity' => $target,
            'capped'   => $added > 0 && $added < $quantity,
            'sold_out' => $limit === 0,
            'at_limit' => $added === 0,
        ];
    }

    /**
     * Set an exact quantity. Zero (or no stock) removes the line.
     *
     * @return array{quantity: int, removed: bool, capped: bool}
     */
    public function setQuantity(int $productId, int $quantity, int $stock): array
    {
        $cart  = $this->raw();
        $stock = max(0, $stock);

        if ($quantity <= 0 || $stock === 0) {
            unset($cart[$productId]);
            $this->save($cart);

            return ['quantity' => 0, 'removed' => true, 'capped' => false];
        }

        $target = min(max(1, $quantity), min(self::MAX_PER_LINE, $stock));
        $cart[$productId] = $target;
        $this->save($cart);

        return ['quantity' => $target, 'removed' => false, 'capped' => $target < $quantity];
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        $this->session->remove(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    /**
     * Join session quantities with current product rows.
     *
     * @return list<array{product: array<string, mixed>, quantity: int, line_total: int}>
     */
    public function lines(): array
    {
        $cart = $this->raw();

        if ($cart === []) {
            return [];
        }

        $products = (new ProductModel())->whereIn('id', array_keys($cart))->findAll();
        $indexed  = array_column($products, null, 'id');
        $lines    = [];
        $clean    = [];

        foreach ($cart as $id => $quantity) {
            if (! isset($indexed[$id])) {
                continue;
            }

            $product = $indexed[$id];
            $clean[$id] = $quantity;
            $lines[] = [
                'product'    => $product,
                'quantity'   => $quantity,
                'line_total' => (int) $product['price'] * $quantity,
            ];
        }

        if (count($clean) !== count($cart)) {
            $this->save($clean);
        }

        return $lines;
    }

    /**
     * @param list<array{line_total: int}>|null $lines
     */
    public function subtotal(?array $lines = null): int
    {
        $lines ??= $this->lines();

        return array_sum(array_column($lines, 'line_total'));
    }

    /**
     * True when a line asks for more pieces than are in stock.
     *
     * @param list<array{product: array<string, mixed>, quantity: int}>|null $lines
     */
    public function hasStockIssue(?array $lines = null): bool
    {
        $lines ??= $this->lines();

        foreach ($lines as $line) {
            if ($line['quantity'] > (int) $line['product']['stock']) {
                return true;
            }
        }

        return false;
    }
}
