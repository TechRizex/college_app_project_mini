<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'subcategory', 'brand', 'primaryImage')
            ->orderBy('id', 'asc')
            ->paginate(10);
        return view('admin.product.list', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $brands = Brand::all();
        return view('admin.product.create', compact('categories', 'subcategories', 'brands'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'is_featured' => 'required|in:Yes,No',
            'sku' => 'required|string|max:255',
            'barcode' => 'nullable|string|max:255',
            'track_qty' => 'required|in:Yes,No',
            'qty' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $data = $request->only(
            'title', 'slug', 'description', 'price', 'compare_price', 'category_id', 'sub_category_id',
            'brand_id', 'is_featured', 'sku', 'barcode', 'track_qty', 'qty', 'status'
        );
    
        $product = Product::create($data);
    
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'sort_order' => $index,
                ]);
            }
        }
    
        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
        ]);
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $brands = Brand::all();
        return view('admin.product.edit', compact('product', 'categories', 'subcategories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'is_featured' => 'required|in:Yes,No',
            'sku' => 'required|string|max:255',
            'barcode' => 'nullable|string|max:255',
            'track_qty' => 'required|in:Yes,No',
            'qty' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $product->update($request->only(
            'title', 'slug', 'description', 'price', 'compare_price', 'category_id', 'sub_category_id',
            'brand_id', 'is_featured', 'sku', 'barcode', 'track_qty', 'qty', 'status'
        ));

        if ($request->hasFile('images')) {
            $maxSortOrder = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'sort_order' => $maxSortOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

    public function gallery(Product $product)
    {
        $product->load('images');
        return view('admin.product.gallery', compact('product'));
    }

    public function addGalleryImage(Request $request, Product $product)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        $maxSortOrder = $product->images()->max('sort_order') ?? 0;
        $path = $request->file('image')->store('products', 'public');
        ProductImage::create([
            'product_id' => $product->id,
            'image' => $path,
            'sort_order' => $maxSortOrder + 1,
        ]);

        return back()->with('success', 'Image added to gallery successfully');
    }

    public function deleteGalleryImage(Product $product, ProductImage $image)
    {
        // Ensure the image belongs to the product
        if ($image->product_id !== $product->id) {
            return back()->with('error', 'Image does not belong to this product.');
        }

        // Delete the image file from storage
        if (file_exists(storage_path('app/public/' . $image->image))) {
            unlink(storage_path('app/public/' . $image->image));
        }

        $image->delete();
        return back()->with('success', 'Image deleted successfully');
    }

    public function sortGallery(Request $request, Product $product)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*.id' => 'required|exists:product_images,id',
            'images.*.sort_order' => 'required|integer|min:1',
        ]);

        foreach ($request->images as $imageData) {
            ProductImage::where('id', $imageData['id'])
                ->where('product_id', $product->id)
                ->update(['sort_order' => $imageData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    public function getSlug(Request $request)
{
    $request->validate(['title' => 'required|string']);
    $title = $request->input('title');
    $slug = Str::slug($title);

    // Ensure slug uniqueness
    $count = Product::where('slug', $slug)->count();
    if ($count > 0) {
        $slug = $slug . '-' . ($count + 1);
    }

    return response()->json([
        'status' => true,
        'slug' => $slug,
    ]);
}
}