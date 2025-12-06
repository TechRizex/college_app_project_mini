<?php

namespace App\Http\Controllers\Admin; // Capitalized 'Admin'
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
      
    
        return view('admin.category.list', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate as image file
            'showHome' => 'required|in:Yes,No',
        ]);
    
        $data = $request->only(['name', 'slug', 'status', 'showHome']);
    
        // Handle image upload if present
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('public/categories', $fileName);
            $data['image'] = str_replace('public/', '', $filePath); // Save path as "categories/filename"
        }
    
        $category = Category::create($data);
    
        return response()->json([
            'status' => true,
            'message' => 'Category created successfully',
            'data' => $category,
        ]);
    }

public function uploadImage(Request $request)
{
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('public/categories', $fileName);

        return response()->json([
            'status' => true,
            'filePath' => str_replace('public/', '', $filePath), // Remove 'public/' from storage path
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'No file uploaded',
    ], 400);
}


    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate as image file
            'showHome' => 'required|in:Yes,No',
        ]);
    
        $data = $request->only(['name', 'slug', 'status', 'showHome']);
    
        // Handle image upload if present
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($category->image && Storage::exists('public/' . $category->image)) {
                Storage::delete('public/' . $category->image);
            }
    
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('public/categories', $fileName);
            $data['image'] = str_replace('public/', '', $filePath); // Save path as "categories/filename"
        }
    
        $category->update($data);
    
        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully',
            'data' => $category,
        ]);
    }

    public function destroy(Request $request, Category $category)
    {
        try {
            $category->delete();
            return response()->json([
                'status' => true,
                'message' => 'Category deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete category: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getSlug(Request $request)
    {
        $request->validate(['title' => 'required|string']);
        $title = $request->input('title');
        $slug = Str::slug($title);

        // Ensure slug uniqueness
        $count = Category::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        return response()->json([
            'status' => true,
            'slug' => $slug,
        ]);
    }
}