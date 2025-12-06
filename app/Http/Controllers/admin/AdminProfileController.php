<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminProfileController extends Controller
{
     

    public function settings()
    {
        return view('admin.setting.setting');
    }

    public function updateProfile(Request $request)
    {
        // Check if the user is an admin (role = 2)
        if (Auth::user()->role != 2) {
            return back()->with('error', 'Access denied. Only admins can update their profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:15',
        ]);

        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone']));

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword()
    {
        return view('admin.changepassword.changepassword');
    }

    public function updatePassword(Request $request)
    {
        // Check if the user is an admin (role = 2)
        if (Auth::user()->role != 2) {
            return back()->with('error', 'Access denied. Only admins can change their password.');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages(['current_password' => 'The current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password changed successfully.');
    }
}
