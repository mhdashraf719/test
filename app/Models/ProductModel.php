<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    /** @var list<string> */
    protected $allowedFields = [
        'slug', 'name', 'category', 'tagline', 'description', 'details',
        'price', 'compare_at_price', 'image', 'badge', 'stock',
        'rating', 'reviews_count', 'featured', 'sort_order', 'created_at',
    ];

    /**
     * Curated pieces for the home page and "featured" sorting.
     *
     * @return list<array<string, mixed>>
     */
    public function featured(int $limit = 4): array
    {
        return $this->where('featured', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll($limit);
    }

    /**
     * Product totals per category slug.
     *
     * @return array<string, int>
     */
    public function categoryCounts(): array
    {
        $rows = $this->select('category, COUNT(*) AS total')
            ->groupBy('category')
            ->findAll();

        return array_map('intval', array_column($rows, 'total', 'category'));
    }
}
