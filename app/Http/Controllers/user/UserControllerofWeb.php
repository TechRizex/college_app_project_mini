<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserControllerofWeb extends Controller
{
    public function updateLocation(Request $request)
    {
        $user = Auth::user();

        // Check if user role is 1 (assuming 1 is customer role)
        if ($user->role === 1) {
            $user->latitude = $request->input('latitude');
            $user->longitude = $request->input('longitude');
            $user->save();

            return response()->json(['message' => 'Location updated successfully']);
        }

        return response()->json(['message' => 'Location not updated, role not eligible'], 403);
    }
}
