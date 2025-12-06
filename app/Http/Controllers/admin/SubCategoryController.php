<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Import Storage facade

class SubCategoryController extends Controller
{
    public function index()
    {
        $subCategories = SubCategory::with('category')->paginate(10); // Adjust per-page as needed
        $categories = Category::all(); // For potential filtering in the view
        return view('admin.sub_category.list', compact('subCategories', 'categories')); // Updated view path
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.sub_category.create', compact('categories')); // Updated view path
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug',
            'status' => 'required|in:0,1',
            'showHome' => 'required|in:Yes,No',
            'image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $data = $request->only(['category_id', 'name', 'slug', 'status', 'showHome']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('subcategories', 'public');
            $data['image'] = $imagePath;
        }

        SubCategory::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Subcategory created successfully',
        ]);
    }

    public function edit(SubCategory $subCategory)
    {
        $categories = Category::all();
        return view('admin.sub_category.edit', compact('subCategory', 'categories')); // Updated view path
    }

    public function update(Request $request, SubCategory $subCategory)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug,' . $subCategory->id,
            'status' => 'required|in:0,1',
            'showHome' => 'required|in:Yes,No',
            'image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $data = $request->only(['category_id', 'name', 'slug', 'status', 'showHome']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($subCategory->image && Storage::disk('public')->exists($subCategory->image)) {
                Storage::disk('public')->delete($subCategory->image);
            }
            $imagePath = $request->file('image')->store('subcategories', 'public');
            $data['image'] = $imagePath;
        }

        $subCategory->update($data);



       return redirect()->route('sub-categories.index')->with('success', 'Subcategory Updated successfully');
    }

    public function destroy(SubCategory $subCategory)
    {
        // Delete the image if it exists
        if ($subCategory->image && Storage::disk('public')->exists($subCategory->image)) {
            Storage::disk('public')->delete($subCategory->image);
        }

        $subCategory->delete();

        return redirect()->route('sub-categories.index')->with('success', 'Subcategory deleted successfully');
    }

   
}