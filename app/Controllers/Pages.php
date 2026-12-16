<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function shipping(): string
    {
        return $this->render('pages/shipping', [
            'title'           => 'Shipping & Returns — Nicky Collections by Nimzana',
            'metaDescription' => 'Delivery times, shipping costs and our 14-day returns policy.',
            'active'          => '',
        ]);
    }

    public function sizeGuide(): string
    {
        return $this->render('pages/size_guide', [
            'title'           => 'Size Guide — Nicky Collections by Nimzana',
            'metaDescription' => 'Find your fit with our ready-to-wear size guide.',
            'active'          => '',
        ]);
    }
}
