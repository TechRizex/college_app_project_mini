<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderBy('id', 'asc')->paginate(10);
        return view('admin.brand.list', compact('brands'));
    }

    public function create()
    {
        return view('admin.brand.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:brands,slug',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image_url' => 'nullable|url',
            'status' => 'required|boolean',
        ]);

        $data = $request->only(['name', 'slug', 'status']);

        // Handle image (priority: file upload > URL)
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('public/brands', $fileName);
            $data['image'] = str_replace('public/', '', $filePath); // Save as "brands/filename"
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url'); // Save URL directly
        }

        $brand = Brand::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Brand created successfully',
            'data' => $brand,
        ]);
    }
    public function edit(Brand $brand)
    {
        return view('admin.brand.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:brands,slug,' . $brand->id,
            'image' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $brand->update($request->all());
        return redirect()->route('brands.index')->with('success', 'Brand updated successfully');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully');
    }
}
