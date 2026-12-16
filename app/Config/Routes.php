<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Storefront
$routes->get('/', 'Shop::index');
$routes->get('shop', 'Shop::shop');
$routes->get('product/(:segment)', 'Shop::product/$1');

// Shopping bag
$routes->get('cart', 'Cart::index');
$routes->post('cart/add', 'Cart::add');
$routes->post('cart/update', 'Cart::update');
$routes->post('cart/remove', 'Cart::remove');

// Checkout and order confirmation
$routes->get('checkout', 'Checkout::index');
$routes->post('checkout/place', 'Checkout::place');
$routes->get('order/(:segment)', 'Checkout::confirmation/$1');

// Help pages
$routes->get('pages/shipping-returns', 'Pages::shipping');
$routes->get('pages/size-guide', 'Pages::sizeGuide');

// Friendly not-found page
$routes->set404Override('App\Controllers\Shop::notFound');
