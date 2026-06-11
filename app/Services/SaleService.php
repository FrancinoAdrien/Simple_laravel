<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /**
     * Return a paginated sales history (most recent first).
     */
    public function index(int $perPage = 20): LengthAwarePaginator
    {
        return Sale::with('product')
            ->orderByDesc('sold_at')
            ->paginate($perPage);
    }

    /**
     * Create a new sale and decrement the product stock atomically.
     *
     * @throws ValidationException when stock is insufficient
     */
    public function store(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            /** @var Product $product */
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if (! $product->hasStock($data['quantity'])) {
                throw ValidationException::withMessages([
                    'quantity' => [
                        "Stock insuffisant. Disponible : {$product->stock_quantity}, demandé : {$data['quantity']}.",
                    ],
                ]);
            }

            $sale = Sale::create([
                'product_id'  => $product->id,
                'quantity'    => $data['quantity'],
                'unit_price'  => $product->price,
                'total_price' => $product->price * $data['quantity'],
                'sold_at'     => now(),
            ]);

            $product->decrement('stock_quantity', $data['quantity']);

            return $sale->load('product');
        });
    }
}
