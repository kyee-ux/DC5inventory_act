<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Inventory;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get all suppliers
        $suppliers = Supplier::all();

        foreach ($suppliers as $supplier) {

            // Create 5 products per supplier
            Product::factory()->count(5)->create([
                'supplier_id' => $supplier->id
            ])->each(function ($product) {

                // Create inventory for each product
                Inventory::create([
                    'product_id' => $product->id,
                    'quantity' => rand(1, 100),
                    'location' => fake()->city(),
                ]);

            });

        }
    }
}