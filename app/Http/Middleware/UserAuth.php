<?php

    namespace App\Http\Middleware;

    use Closure;
    use Illuminate\Http\Request;
    
    use Symfony\Component\HttpFoundation\Response;
    use Illuminate\Support\Facades\Auth; // Add this import
    class UserAuth
    {
        
        /**
         * Handle an incoming request.
         *
         * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
         */
        // public function handle(Request $request, Closure $next): Response
        // {
        //     return $next($request);
        // }


        public function handle(Request $request, Closure $next): Response
        {
            if (!Auth::guard('web')->check()) {
                return redirect()->route('user.login')
                    ->with('error', 'Please login to access this page.');
            }
    
            $user = Auth::guard('web')->user();
    
            if ($user->role != 1 || $user->status != true) {
                Auth::guard('web')->logout();
                $request->session()->forget('user');
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('user.login')
                    ->with('error', $user->role != 1 ? 'You are not authorized to access this page as a regular user.' : 'Your account is inactive. Please contact the administrator.');
            }
    
            if (!$request->session()->has('user')) {
                $request->session()->put('user', [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ]);
            }
    
            return $next($request);
        }
    }
