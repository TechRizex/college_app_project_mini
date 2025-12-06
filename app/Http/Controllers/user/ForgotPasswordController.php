<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Password;
class ForgotPasswordController extends Controller
{
  /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('front.auth.forgot');
    }

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Validate the email input
        $request->validate([
            'email' => 'required|email',
        ]);

        // Check if the user exists and has role = 1
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can’t find a user with that email address.']);
        }

        if ($user->role != 1) {
            return back()->withErrors(['email' => 'Password reset is not allowed for this user role.']);
        }

        // // Send the password reset link
        // $status = Password::sendResetLink(
        //     $request->only('email')
        // );
        $status='Reset Link Send Succesffully';
        // Return response based on the status
        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
 
        
    }
}
