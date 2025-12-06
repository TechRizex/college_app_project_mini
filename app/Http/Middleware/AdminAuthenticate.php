<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AdminAuthenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('admin.login');
    }

    protected function authenticate($request, array $guards)
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin->role == 2 && $admin->status == true) {
                $this->auth->shouldUse('admin');
                return;
            }
            Auth::guard('admin')->logout();
            $request->session()->forget('admin');
            throw new \Illuminate\Auth\AuthenticationException('Unauthenticated.', ['admin']);
        }

        $this->unauthenticated($request, ['admin']);
    }
    


      
}
