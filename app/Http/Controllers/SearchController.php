<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        // Fetch products matching the search query
        $products = Product::where('title', 'LIKE', "%{$query}%")
            ->where('status', 1) // Only active products
            ->with('primaryImage')
            ->paginate(12); // Paginate results

        // If you want to include category/subcategory in the view, you can fetch them separately
        $categories = Category::orderBy('name', 'ASC')
            ->with('subcategories')
            ->where('status', 1)
            ->get();

        // Return a view with search results
        return view('front.search.search', compact('products', 'categories', 'query'));
    }

    public function suggestions(Request $request)
{
    $query = $request->input('query');

    $suggestions = Product::where('title', 'LIKE', "%{$query}%")
        ->select('title', 'slug')  // Fetch only relevant fields
        ->limit(10)
        ->get();

    return response()->json($suggestions);
}

}