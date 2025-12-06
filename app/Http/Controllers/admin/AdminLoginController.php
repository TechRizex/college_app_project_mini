<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
class AdminLoginController extends Controller
{
    //

    public function index()
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin->role == 2) {
                return redirect()->route('admin.dashboard');
            }
        }
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.login')
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
            $admin = Auth::guard('admin')->user();

            if ($admin->role != 2) {
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')
                    ->with('error', 'You are not authorized to access the admin panel.')
                    ->withInput($request->only('email'));
            }

            if ($admin->status != true) {
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')
                    ->with('error', 'Your account is inactive. Please contact the administrator.')
                    ->withInput($request->only('email'));
            }

            $admin->last_login_at = now();
            $admin->save();

            $request->session()->put('admin', [
                'id' => $admin->id,
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => $admin->role,
                'status' => $admin->status,
            ]);

            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.login')
            ->with('error', 'Either Email/Password is incorrect')
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->forget('admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if (Auth::guard('admin')->attempt($credentials)) {
            $admin = Auth::guard('admin')->user();
            $token = $admin->createToken('admin_token')->plainTextToken;
    
            return response()->json([
                'message' => 'Login successful',
                'admin' => $admin,
                'token' => $token,
            ], 200);
        }
    
        return response()->json(['error' => 'Invalid credentials'], 401);
    }
    
    public function apiLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
    
        return response()->json(['message' => 'Logout successful'], 200);
    }

}
