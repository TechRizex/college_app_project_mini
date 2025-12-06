<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request, $categorySlug = null, $subcategorySlug = null)
    {
        // Fetch all categories with their subcategories
        $categories = Category::orderBy('name', 'ASC')
            ->with('subcategories')
            ->where('status', 1)
            ->get();

        // Fetch all brands
        $brands = Brand::orderBy('name', 'ASC')
            ->where('status', 1)
            ->get();

        // Initialize the products query
        $productsQuery = Product::where('status', 1)
            ->with('primaryImage');

        // Filter by subcategory if provided
        if ($categorySlug && $subcategorySlug) {
            $subcategory = SubCategory::where('slug', $subcategorySlug)
                ->whereHas('category', function ($query) use ($categorySlug) {
                    $query->where('slug', $categorySlug);
                })
                ->firstOrFail();

            $productsQuery->where('sub_category_id', $subcategory->id);
        }

        // Handle sorting
        $sort = $request->query('sort', 'latest');
        switch ($sort) {
            case 'price_high':
                $productsQuery->orderBy('price', 'DESC');
                break;
            case 'price_low':
                $productsQuery->orderBy('price', 'ASC');
                break;
            case 'latest':
            default:
                $productsQuery->orderBy('id', 'DESC');
                break;
        }

        // Handle brand filter
        $selectedBrands = $request->query('brand', []);
        if (!empty($selectedBrands)) {
            $productsQuery->whereIn('brand_id', $selectedBrands);
        }

        // Handle price filter
        $priceRanges = $request->query('price', []);
        if (!empty($priceRanges)) {
            $productsQuery->where(function ($query) use ($priceRanges) {
                foreach ($priceRanges as $range) {
                    if ($range == '0-100') {
                        $query->orWhereBetween('price', [0, 100]);
                    } elseif ($range == '100-200') {
                        $query->orWhereBetween('price', [100, 200]);
                    } elseif ($range == '200-500') {
                        $query->orWhereBetween('price', [200, 500]);
                    } elseif ($range == '500+') {
                        $query->orWhere('price', '>=', 500);
                    }
                }
            });
        }

        // Paginate the products
        $products = $productsQuery->paginate(15);

        // Pass data to the view
        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['products'] = $products;
        $data['sort'] = $sort;
        $data['selectedBrands'] = $selectedBrands;
        $data['selectedPriceRanges'] = $priceRanges;
        $data['categorySlug'] = $categorySlug;
        $data['subcategorySlug'] = $subcategorySlug;

        return view('front.shop', $data);
    }
    public function product($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 1)
            ->with('primaryImage')
            ->firstOrFail();

        $relatedProducts = Product::where('sub_category_id', $product->sub_category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->with('primaryImage')
            ->limit(4)
            ->get();

        $subcategory = SubCategory::find($product->sub_category_id);
        $category = $subcategory ? Category::find($subcategory->category_id) : null;

        $categories = Category::orderBy('name', 'ASC')
            ->with('subcategories')
            ->where('status', 1)
            ->get();

        return view('front.product.show', compact(
            'product',
            'relatedProducts',
            'categories',
            'category',
            'subcategory'
        ));
    }





    public function category($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)
            ->where('status', 1)
            ->with(['subcategories' => function ($query) {
                $query->where('status', 1);
            }])
            ->firstOrFail();

        $categories = Category::orderBy('name', 'ASC')
            ->where('status', 1)
            ->get();

        return view('front.category.show', compact('category', 'categories'));
    }

    public function subcategory($categorySlug, $subcategorySlug)
    {
        $category = Category::where('slug', $categorySlug)
            ->where('status', 1)
            ->firstOrFail();

        $subcategory = SubCategory::where('slug', $subcategorySlug)
            ->where('category_id', $category->id)
            ->where('status', 1)
            ->firstOrFail();

        $products = Product::where('sub_category_id', $subcategory->id)
            ->where('status', 1)
            ->with('primaryImage')
            ->paginate(6);

        $categories = Category::orderBy('name', 'ASC')
            ->where('status', 1)
            ->get();

        return view('front.subcategory.show', compact('category', 'subcategory', 'products', 'categories'));
    }

}