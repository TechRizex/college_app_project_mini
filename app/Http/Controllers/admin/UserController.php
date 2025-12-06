<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Display the list of users with role = 1
    public function index(Request $request)
    {
        $query = User::query();

        // Filter users by role = 1
        $query->where('role', 1);

        // Search functionality
        if ($request->filled('table_search')) {
            $search = $request->input('table_search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(10); // Paginate users, 10 per page
        return view('admin.users.list', compact('users'));
    }

    // Show the form to create a new user
    public function create()
    {
        return view('admin.users.create');
    }

    // Store a new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|digits_between:10,15',
            'gender' => 'required|in:Male,Female,Other',
            'password' => 'required|min:8|confirmed',
            'status' => 'required|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 1; // Set role to 1 for regular users
        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    // Show the details of a specific user
    public function show(User $user)
    {
        // Ensure only users with role = 1 can be viewed
        if ($user->role != 1) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }
        return view('admin.users.show', compact('user'));
    }

    // Show the form to edit a user
    public function edit(User $user)
    {
        // Ensure only users with role = 1 can be edited
        if ($user->role != 1) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }
        return view('admin.users.edit', compact('user'));
    }

    // Update a user
    public function update(Request $request, User $user)
    {
        // Ensure only users with role = 1 can be updated
        if ($user->role != 1) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|digits_between:10,15',
            'gender' => 'required|in:Male,Female,Other',
            'password' => 'nullable|min:8|confirmed',
            'status' => 'required|boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    // Toggle user status (active/inactive)
    public function toggleStatus(User $user)
    {
        // Ensure only users with role = 1 can have their status toggled
        if ($user->role != 1) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }

        $user->status = !$user->status;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User status updated successfully.');
    }
}