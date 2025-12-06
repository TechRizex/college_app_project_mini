<?php
use App\Models\Category;
use App\Models\Product;



use Illuminate\Support\Facades\DB;


if (!function_exists('getDashboardData')) {
    function getDashboardData()
    {
        return [
            'totalOrders' => DB::table('orders')->where('order_status', 'delivered')->count(),
            'totalCustomers' => DB::table('users')->where('role', 1)->count(),
            'totalSales' => DB::table('orders')->where('order_status', 'delivered')->sum('total'),
        ];
    }
}

function getCategories()
{
    try {
        return Category::with(['subcategories' => function ($query) {
                $query->where('status', 1) // Filter subcategories by status
                      ->whereRaw('LOWER(showHome) = ?', ['yes']); // Filter subcategories by showHome (case-insensitive)
            }])
            ->where('status', 1) // Filter categories by status
            ->whereRaw('LOWER(showHome) = ?', ['yes']) // Filter categories by showHome (case-insensitive)
            ->orderBy('name', 'ASC')
            ->select('id', 'name', 'slug', 'image') // Include the image column
            ->get();
    } catch (\Exception $e) {
        \Log::error('Error fetching categories: ' . $e->getMessage());
        return collect([]); // Return an empty collection on error
    }
}

if (!function_exists('getFeaturedProducts')) {
    function getFeaturedProducts($limit = 8)    
    {
        try {
            return Product::with([
                    'primaryImage', // Fetch the primary image
                    'ratings',      // Fetch all ratings for averaging
                    'discounts'     // Fetch all discounts
                ])
                ->where('status', 1) // Only active products
                ->where('is_featured', 'Yes') // Only featured products
                ->orderBy('title', 'ASC') // Order by title
                ->select('id', 'title', 'slug', 'price', 'compare_price') // Select base columns
                ->withCount('ratings as rating_count') // Count the number of ratings
                ->withAvg('ratings as avg_rating', 'rating') // Average the rating column from ratings table
                ->take($limit) // Limit the number of products
                ->get()
                ->map(function ($product) {
                    // Attach active discount if available
                    $product->active_discount = $product->getActiveDiscount();
                    return $product;
                });
        } catch (\Exception $e) {
            \Log::error('Error fetching featured products: ' . $e->getMessage());
            return collect([]); // Return an empty collection on error
        }
    }
}

if (!function_exists('getLatestProducts')) {
    function getLatestProducts($limit = 8)
    {
        try {
            return Product::with([
                    'primaryImage', // Fetch the primary image
                    'ratings',      // Fetch all ratings for averaging
                    'discounts'     // Fetch all discounts
                ])
                ->where('status', 1) // Only active products
                ->orderBy('created_at', 'DESC') // Latest first
                ->select('id', 'title', 'slug', 'price', 'compare_price') // Select base columns
                ->withCount('ratings as rating_count') // Count the number of ratings
                ->withAvg('ratings as avg_rating', 'rating') // Average the rating column from ratings table
                ->take($limit) // Limit to 8 products
                ->get()
                ->map(function ($product) {
                    // Attach active discount if available
                    $product->active_discount = $product->getActiveDiscount();
                    return $product;
                });
        } catch (\Exception $e) {
            \Log::error('Error fetching latest products: ' . $e->getMessage());
            return collect([]); // Return an empty collection on error
        }
    }

}














?>