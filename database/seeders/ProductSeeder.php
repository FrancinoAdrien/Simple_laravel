<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Coca Cola 33cl',      'price' => 500,   'stock_quantity' => 150],
            ['name' => 'Coca Cola 50cl',      'price' => 750,   'stock_quantity' => 120],
            ['name' => 'Fanta Orange 33cl',   'price' => 500,   'stock_quantity' => 80],
            ['name' => 'Sprite 33cl',         'price' => 500,   'stock_quantity' => 2],
            ['name' => 'Eau Minérale 1.5L',   'price' => 300,   'stock_quantity' => 200],
            ['name' => 'Eau Minérale 50cl',   'price' => 200,   'stock_quantity' => 3],
            ['name' => 'Jus d\'Orange 1L',    'price' => 1200,  'stock_quantity' => 60],
            ['name' => 'Café Soluble 200g',   'price' => 2500,  'stock_quantity' => 40],
            ['name' => 'Lait Entier 1L',      'price' => 900,   'stock_quantity' => 4],
            ['name' => 'Pain de Mie 500g',    'price' => 800,   'stock_quantity' => 30],
            ['name' => 'Biscuits Chocolat',   'price' => 600,   'stock_quantity' => 55],
            ['name' => 'Chips Nature 100g',   'price' => 500,   'stock_quantity' => 70],
            ['name' => 'Savon Liquide 1L',    'price' => 1500,  'stock_quantity' => 20],
            ['name' => 'Shampoing 400ml',     'price' => 2000,  'stock_quantity' => 1],
            ['name' => 'Dentifrice 75ml',     'price' => 1000,  'stock_quantity' => 35],
            ['name' => 'Papier Hygiénique x4','price' => 1200,  'stock_quantity' => 50],
            ['name' => 'Sucre 1kg',           'price' => 700,   'stock_quantity' => 90],
            ['name' => 'Huile de Palme 1L',   'price' => 1100,  'stock_quantity' => 45],
            ['name' => 'Riz Long Grain 5kg',  'price' => 4500,  'stock_quantity' => 5],
            ['name' => 'Sardines en boîte',   'price' => 800,   'stock_quantity' => 0],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }

        $this->command->info('20 produits insérés avec succès.');
    }
}
