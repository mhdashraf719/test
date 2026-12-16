<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    /** @var list<string> */
    protected $allowedFields = [
        'order_id', 'product_id', 'product_name', 'product_slug', 'image',
        'price', 'quantity', 'line_total', 'created_at',
    ];
}
