<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Store;

class Shop extends BaseController
{
    /**
     * Home page.
     */
    public function index(): string
    {
        $model = new ProductModel();

        return $this->render('home', [
            'title'           => 'Nicky Collections by Nimzana — Kurtas, Bags & Jewellery',
            'metaDescription' => 'Discover Nicky Collections by Nimzana: hand-finished kurtas, floaty dresses, woven bags and keepsake jewellery. Complimentary shipping over $150.',
            'active'          => 'home',
            'featured'        => $model->featured(4),
            'categoryCounts'  => $model->categoryCounts(),
            'productCount'    => array_sum($model->categoryCounts()),
        ]);
    }

    /**
     * Shop listing with category, search and sort.
     */
    public function shop(): string
    {
        $store    = config(Store::class);
        $category = trim((string) $this->request->getGet('category'));
        $q        = trim((string) $this->request->getGet('q'));
        $sort     = (string) ($this->request->getGet('sort') ?? 'featured');

        if ($category !== '' && ! array_key_exists($category, $store->categories)) {
            $category = '';
        }

        $allowedSorts = ['featured', 'newest', 'price-asc', 'price-desc'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'featured';
        }

        $q = mb_substr($q, 0, 80);

        $model      = new ProductModel();
        $totalCount = $model->countAllResults();
        $counts     = $model->categoryCounts();

        if ($category !== '') {
            $model->where('category', $category);
        }

        if ($q !== '') {
            $model->groupStart()
                ->like('name', $q)
                ->orLike('tagline', $q)
                ->orLike('description', $q);

            $hint = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $q), '-'));
            if ($hint !== '' && isset($store->categories[$hint])) {
                $model->orWhere('category', $hint);
            }

            $model->groupEnd();
        }

        match ($sort) {
            'newest'     => $model->orderBy('created_at', 'DESC')->orderBy('id', 'DESC'),
            'price-asc'  => $model->orderBy('price', 'ASC')->orderBy('name', 'ASC'),
            'price-desc' => $model->orderBy('price', 'DESC')->orderBy('name', 'ASC'),
            default      => $model->orderBy('featured', 'DESC')->orderBy('sort_order', 'ASC'),
        };

        $products = $model->findAll();

        $title = 'Shop All Pieces';
        if ($category !== '') {
            $title = $store->categories[$category]['name'];
        }
        if ($q !== '') {
            $title = $category !== '' ? $title . ' · Search' : 'Search Results';
        }

        $query = array_filter([
            'category' => $category,
            'q'        => $q,
            'sort'     => $sort !== 'featured' ? $sort : '',
        ], static fn ($value): bool => $value !== '' && $value !== null);
        $returnTo = store_return_path('shop' . ($query !== [] ? '?' . http_build_query($query) : ''), 'shop');

        return $this->render('shop', [
            'title'           => $title . ' — Nicky Collections by Nimzana',
            'metaDescription' => 'Shop kurtas, dresses, bags and jewellery from Nicky Collections by Nimzana.',
            'active'          => 'shop',
            'products'        => $products,
            'totalCount'      => $totalCount,
            'categoryCounts'  => $counts,
            'category'        => $category,
            'q'               => $q,
            'sort'            => $sort,
            'returnTo'        => $returnTo,
        ]);
    }

    /**
     * Single product page.
     */
    public function product(string $slug): string
    {
        $product = (new ProductModel())->where('slug', $slug)->first();

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $related = (new ProductModel())
            ->where('category', $product['category'])
            ->where('id !=', $product['id'])
            ->orderBy('sort_order', 'ASC')
            ->findAll(4);

        if (count($related) < 4) {
            $exclude = array_merge([(int) $product['id']], array_map('intval', array_column($related, 'id')));
            $more    = (new ProductModel())
                ->whereNotIn('id', $exclude)
                ->orderBy('sort_order', 'ASC')
                ->findAll(4 - count($related));
            $related = array_merge($related, $more);
        }

        return $this->render('product', [
            'title'           => $product['name'] . ' — Nicky Collections by Nimzana',
            'metaDescription' => $product['tagline'],
            'active'          => 'shop',
            'product'         => $product,
            'related'         => $related,
            'returnTo'        => 'product/' . $product['slug'],
        ]);
    }

    /**
     * Custom 404 page.
     */
    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return $this->render('errors/not_found', [
            'title'  => 'Page Not Found — Nicky Collections by Nimzana',
            'active' => '',
        ]);
    }
}
