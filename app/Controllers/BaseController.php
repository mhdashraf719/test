<?php

namespace App\Controllers;

use App\Libraries\ShoppingCart;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Store;
use Psr\Log\LoggerInterface;

/**
 * Shared controller setup: helpers, shopping cart, and layout data.
 */
abstract class BaseController extends Controller
{
    protected ShoppingCart $cart;

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        // Helpers must be set before the parent loads them.
        $this->helpers = ['form', 'url', 'store'];

        parent::initController($request, $response, $logger);

        $this->cart = new ShoppingCart();
    }

    /**
     * Render a page with the data every layout needs.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): string
    {
        $data['cartCount'] = $this->cart->count();
        $data['store']     = config(Store::class);
        $data['active']    = $data['active'] ?? '';

        return view($view, $data);
    }
}
