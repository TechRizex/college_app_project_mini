<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'user.auth']);
    }

    public function index()
    {
        $user = Auth::user();
        return view('front.user.setting.setting', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|digits_between:10,15',
            'country' => 'required|in:IN,UK',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image (max 2MB)
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            // Store new image
            $imagePath = $request->file('image')->store('user_images', 'public');
            $validated['image'] = $imagePath;
        }

        // Update user
        $user->update($validated);

        return redirect()->route('user.settings')->with('success', 'Personal information updated successfully.');
    }
}