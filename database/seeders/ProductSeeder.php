<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
 // Add ratings
        ProductRating::create([
            'product_id' => $product->id,
            'user_id' => 1, // Assuming user with ID 1 exists
            'rating' => 4,
            'review' => 'Great product!',
        ]);
        ProductRating::create([
            'product_id' => $product->id,
            'user_id' => 2, // Assuming user with ID 2 exists
            'rating' => 5,
            'review' => 'Awesome!',
        ]);
        $product->updateRating();

        // Add discount
        ProductDiscount::create([
            'product_id' => $product->id,
            'discount_percentage' => 20.00,
            'discounted_price' => 80.00,
            'start_date' => now(),
            'end_date' => now()->addDays(7),
            'is_active' => true,
        ]);
    }
}
