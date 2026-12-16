<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    /** @var list<string> */
    protected $allowedFields = [
        'order_number', 'customer_name', 'email', 'phone',
        'address', 'apartment', 'city', 'region', 'postal_code', 'country',
        'shipping_method', 'shipping_cost', 'subtotal', 'total',
        'notes', 'status', 'created_at',
    ];
}
