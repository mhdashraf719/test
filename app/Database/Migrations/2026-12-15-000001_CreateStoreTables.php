<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStoreTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INTEGER', 'constraint' => 11, 'auto_increment' => true],
            'slug'             => ['type' => 'VARCHAR', 'constraint' => 140],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 160],
            'category'         => ['type' => 'VARCHAR', 'constraint' => 60],
            'tagline'          => ['type' => 'VARCHAR', 'constraint' => 220],
            'description'      => ['type' => 'TEXT'],
            'details'          => ['type' => 'TEXT'],
            'price'            => ['type' => 'INTEGER'],
            'compare_at_price' => ['type' => 'INTEGER', 'null' => true],
            'image'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'badge'            => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'stock'            => ['type' => 'INTEGER', 'default' => 0],
            'rating'           => ['type' => 'DECIMAL', 'constraint' => '3,2', 'default' => '4.90'],
            'reviews_count'    => ['type' => 'INTEGER', 'default' => 0],
            'featured'         => ['type' => 'INTEGER', 'default' => 0],
            'sort_order'       => ['type' => 'INTEGER', 'default' => 0],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('category');
        $this->forge->createTable('products', true);

        $this->forge->addField([
            'id'              => ['type' => 'INTEGER', 'constraint' => 11, 'auto_increment' => true],
            'order_number'    => ['type' => 'VARCHAR', 'constraint' => 40],
            'customer_name'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 160],
            'phone'           => ['type' => 'VARCHAR', 'constraint' => 40],
            'address'         => ['type' => 'VARCHAR', 'constraint' => 220],
            'apartment'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'city'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'region'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'postal_code'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'country'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'shipping_method' => ['type' => 'VARCHAR', 'constraint' => 30],
            'shipping_cost'   => ['type' => 'INTEGER', 'default' => 0],
            'subtotal'        => ['type' => 'INTEGER', 'default' => 0],
            'total'           => ['type' => 'INTEGER', 'default' => 0],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Confirmed'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_number');
        $this->forge->createTable('orders', true);

        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'constraint' => 11, 'auto_increment' => true],
            'order_id'     => ['type' => 'INTEGER', 'constraint' => 11],
            'product_id'   => ['type' => 'INTEGER', 'constraint' => 11, 'null' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 160],
            'product_slug' => ['type' => 'VARCHAR', 'constraint' => 140],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'price'        => ['type' => 'INTEGER'],
            'quantity'     => ['type' => 'INTEGER'],
            'line_total'   => ['type' => 'INTEGER'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->createTable('order_items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('products', true);
    }
}
