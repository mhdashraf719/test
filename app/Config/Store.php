<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Storefront settings for Nicky Collections by Nimzana.
 * Prices are stored in cents (for example, 13800 = $138.00).
 */
class Store extends BaseConfig
{
    public string $brand        = 'Nicky Collections';
    public string $byline       = 'by Nimzana';
    public string $currency     = '$';
    public string $currencyCode = 'USD';

    /** Standard shipping is free at or above this amount (cents). */
    public int $freeShippingThreshold = 15000;

    /**
     * Shipping methods. "price" is in cents.
     *
     * @var array<string, array{label: string, eta: string, price: int}>
     */
    public array $shippingMethods = [
        'standard' => ['label' => 'Standard delivery', 'eta' => '4–6 business days', 'price' => 900],
        'express'  => ['label' => 'Express delivery', 'eta' => '2–3 business days', 'price' => 2200],
    ];

    /**
     * Categories shown in navigation, filters and home-page tiles.
     *
     * @var array<string, array{name: string, blurb: string, image: string}>
     */
    public array $categories = [
        'ready-to-wear' => [
            'name'  => 'Ready to Wear',
            'blurb' => 'Hand-finished kurtas, floaty dresses and easy separates for every plan on your calendar.',
            'image' => 'rida-kurta-set.jpg',
        ],
        'bags' => [
            'name'  => 'Bags',
            'blurb' => 'Woven, knotted and ready for slow weekends, market mornings and faraway plans.',
            'image' => 'ayla-macrame-tote.jpg',
        ],
        'jewellery' => [
            'name'  => 'Jewellery',
            'blurb' => 'Pearls, warm gold tones and a little sparkle for every day.',
            'image' => 'hira-pearl-necklace.jpg',
        ],
    ];

    /** @var list<string> */
    public array $countries = [
        'United States',
        'United Kingdom',
        'Canada',
        'Australia',
        'United Arab Emirates',
        'Saudi Arabia',
        'Pakistan',
        'India',
        'Sri Lanka',
        'Singapore',
        'Other',
    ];

    public string $supportEmail = 'hello@nickycollections.example';
}
