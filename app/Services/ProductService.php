<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    /**
     * Return a paginated list of products.
     */
    public function index(int $perPage = 20): LengthAwarePaginator
    {
        return Product::orderBy('name')->paginate($perPage);
    }

    /**
     * Find a single product by its primary key.
     */
    public function show(int $id): Product
    {
        return Product::findOrFail($id);
    }

    /**
     * Create a new product.
     */
    public function store(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update an existing product.
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->fresh();
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product): void
    {
        $product->delete();
    }
}
