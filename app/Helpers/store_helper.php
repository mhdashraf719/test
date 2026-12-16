<?php

use Config\Store;

if (! function_exists('store_config')) {
    function store_config(): Store
    {
        return config(Store::class);
    }
}

if (! function_exists('store_money')) {
    /**
     * Format an amount in cents, for example 13800 becomes "$138.00".
     */
    function store_money(int $cents): string
    {
        $store = store_config();

        return $store->currency . number_format($cents / 100, 2);
    }
}

if (! function_exists('store_product_image')) {
    function store_product_image(string $image): string
    {
        return base_url('assets/images/' . ltrim($image, '/'));
    }
}

if (! function_exists('store_asset')) {
    /**
     * URL for a public asset, with a file-time query for cache busting.
     */
    function store_asset(string $path): string
    {
        $path = ltrim($path, '/');
        $file = FCPATH . $path;

        return base_url($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('store_shop_url')) {
    /**
     * Build a shop URL and drop empty query values.
     *
     * @param array<string, string|int|null> $params
     */
    function store_shop_url(array $params = []): string
    {
        $params = array_filter($params, static fn ($value): bool => $value !== null && $value !== '');
        $query  = http_build_query($params);

        return base_url('shop') . ($query !== '' ? '?' . $query : '');
    }
}

if (! function_exists('store_shipping_cost')) {
    /**
     * Shipping cost in cents for a method and a bag subtotal.
     */
    function store_shipping_cost(string $method, int $subtotal): int
    {
        $store   = store_config();
        $methods = $store->shippingMethods;

        if (! isset($methods[$method])) {
            $method = 'standard';
        }

        if ($method === 'standard' && $subtotal >= $store->freeShippingThreshold) {
            return 0;
        }

        return $methods[$method]['price'];
    }
}

if (! function_exists('store_return_path')) {
    /**
     * Keep only safe, relative in-app paths. This blocks open redirects.
     */
    function store_return_path(mixed $value, string $default = ''): string
    {
        $path = trim((string) $value);

        if ($path === '') {
            return $default;
        }

        if (str_starts_with($path, '/') || str_contains($path, '\\') || str_contains($path, '://')) {
            return $default;
        }

        if (! preg_match('/^[A-Za-z0-9_\-.\/?=&%+#]+$/', $path)) {
            return $default;
        }

        return $path;
    }
}

if (! function_exists('store_icon')) {
    /**
     * Inline SVG icon. All paths are static and safe to print.
     *
     * @param array<string, string> $attrs Extra attributes, for example ['width' => '18'].
     */
    function store_icon(string $name, string $class = 'icon', array $attrs = []): string
    {
        $icons = [
            'search'        => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/>',
            'bag'           => '<path d="M6 8h12l1 12H5L6 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
            'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'close'         => '<path d="M6 6l12 12M18 6 6 18"/>',
            'arrow-right'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'arrow-up-right'=> '<path d="M7 17 17 7M8 7h9v9"/>',
            'star'          => '<path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.8 1-6.1-4.4-4.3 6.1-.9L12 3Z" fill="currentColor" stroke="none"/>',
            'truck'         => '<path d="M3 6h11v10H3zM14 9h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
            'return'        => '<path d="M4 9h11a5 5 0 0 1 0 10h-3"/><path d="m8 5-4 4 4 4"/>',
            'shield'        => '<path d="M12 3 5 6v5c0 4.5 3 7.6 7 10 4-2.4 7-5.5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
            'check'         => '<path d="m5 12 4.5 4.5L19 7"/>',
            'plus'          => '<path d="M12 5v14M5 12h14"/>',
            'minus'         => '<path d="M5 12h14"/>',
            'trash'         => '<path d="M4 7h16M9 7V5h6v2M7 7l1 13h8l1-13"/><path d="M10 11v6M14 11v6"/>',
            'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
            'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
            'sparkle'       => '<path d="M12 3c.6 4.7 2.3 6.4 7 7-4.7.6-6.4 2.3-7 7-.6-4.7-2.3-6.4-7-7 4.7-.6 6.4-2.3 7-7Z"/><path d="M19 16c.2 1.6.8 2.2 2.4 2.4-1.6.2-2.2.8-2.4 2.4-.2-1.6-.8-2.2-2.4-2.4 1.6-.2 2.2-.8 2.4-2.4Z"/>',
            'lock'          => '<rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
            'alert'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5"/>',
            'heart'         => '<path d="M12 20s-7-4.3-7-9.5A4 4 0 0 1 12 8a4 4 0 0 1 7 2.5C19 15.7 12 20 12 20Z"/>',
        ];

        $extra = '';
        foreach ($attrs as $key => $value) {
            $extra .= ' ' . $key . '="' . esc($value, 'attr') . '"';
        }

        $body = $icons[$name] ?? '';

        return '<svg class="' . esc($class, 'attr') . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"' . $extra . '>' . $body . '</svg>';
    }
}
