<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        Sale::truncate();

        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('Aucun produit trouvé. Lancez ProductSeeder d\'abord.');
            return;
        }

        $now = Carbon::now();
        $sales = [];

        // 15 ventes aujourd'hui
        for ($i = 0; $i < 15; $i++) {
            $product  = $products->random();
            $qty      = rand(1, 5);
            $soldAt   = $now->copy()->subMinutes(rand(1, 480));

            $sales[] = [
                'product_id'  => $product->id,
                'quantity'    => $qty,
                'unit_price'  => $product->price,
                'total_price' => $product->price * $qty,
                'sold_at'     => $soldAt,
                'created_at'  => $soldAt,
                'updated_at'  => $soldAt,
            ];
        }

        // 35 ventes réparties sur les 30 derniers jours
        for ($i = 0; $i < 35; $i++) {
            $product  = $products->random();
            $qty      = rand(1, 10);
            $soldAt   = $now->copy()->subDays(rand(1, 30))->subMinutes(rand(0, 1440));

            $sales[] = [
                'product_id'  => $product->id,
                'quantity'    => $qty,
                'unit_price'  => $product->price,
                'total_price' => $product->price * $qty,
                'sold_at'     => $soldAt,
                'created_at'  => $soldAt,
                'updated_at'  => $soldAt,
            ];
        }

        foreach ($sales as $sale) {
            Sale::create($sale);
        }

        $this->command->info('50 ventes fictives insérées avec succès.');
    }
}
