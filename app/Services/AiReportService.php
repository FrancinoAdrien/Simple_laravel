<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class AiReportService
{
    /**
     * Sales count and total amount for today.
     */
    public function salesToday(): array
    {
        $result = Sale::whereDate('sold_at', today())
            ->selectRaw('COUNT(*) as sales_count, COALESCE(SUM(total_price), 0) as total_amount')
            ->first();

        return [
            'sales_count'  => (int) $result->sales_count,
            'total_amount' => (float) $result->total_amount,
        ];
    }

    /**
     * Sales count and total amount for the current month.
     */
    public function salesMonth(): array
    {
        $result = Sale::whereYear('sold_at', now()->year)
            ->whereMonth('sold_at', now()->month)
            ->selectRaw('COUNT(*) as sales_count, COALESCE(SUM(total_price), 0) as total_amount')
            ->first();

        return [
            'sales_count'  => (int) $result->sales_count,
            'total_amount' => (float) $result->total_amount,
        ];
    }

    /**
     * Top products by total quantity sold.
     */
    public function topProducts(int $limit = 10): array
    {
        return Sale::select('product_id', DB::raw('SUM(quantity) as quantity_sold'))
            ->with('product:id,name')
            ->groupBy('product_id')
            ->orderByDesc('quantity_sold')
            ->limit($limit)
            ->get()
            ->map(fn ($row) => [
                'name'          => $row->product->name ?? 'Inconnu',
                'quantity_sold' => (int) $row->quantity_sold,
            ])
            ->values()
            ->toArray();
    }

    /**
     * Products whose stock is at or below the given threshold.
     */
    public function lowStock(int $threshold = 5): array
    {
        return Product::where('stock_quantity', '<=', $threshold)
            ->orderBy('stock_quantity')
            ->get(['name', 'stock_quantity'])
            ->map(fn ($p) => [
                'name'  => $p->name,
                'stock' => $p->stock_quantity,
            ])
            ->values()
            ->toArray();
    }
}
