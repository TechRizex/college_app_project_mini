<?php

namespace App\Http\Controllers\User; // Adjusted namespace (use this if controller is in app/Http/Controllers/User folder)
// OR use namespace App\Http\Controllers; if it's directly in Controllers folder

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShippingAddress;
use Illuminate\Support\Facades\Auth;

class ShippingController extends Controller
{
    public function saveShippingAddress(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country' => 'required|string|max:2',
            'address' => 'required|string|max:500',
            'apartment' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip' => 'required|string|max:20',
            'mobile' => 'required|string|regex:/^\d{10,15}$/',
            'order_notes' => 'nullable|string|max:1000',
            'save_address' => 'nullable|boolean',
        ]);

        try {
            // If user wants to save the address and it's not an existing address
            if ($request->save_address && !$request->existing_address) {
                $shippingAddress = new ShippingAddress();
                $shippingAddress->user_id = Auth::id();
                $shippingAddress->first_name = $validated['first_name'];
                $shippingAddress->last_name = $validated['last_name'];
                $shippingAddress->email = $validated['email'];
                $shippingAddress->country = $validated['country'];
                $shippingAddress->address = $validated['address'];
                $shippingAddress->apartment = $validated['apartment'];
                $shippingAddress->city = $validated['city'];
                $shippingAddress->state = $validated['state'];
                $shippingAddress->zip = $validated['zip'];
                $shippingAddress->mobile = $validated['mobile'];
               

                // If this is the first address, make it default
                $existingAddresses = ShippingAddress::where('user_id', Auth::id())->count();
                $shippingAddress->is_default = $existingAddresses === 0;

                $shippingAddress->save();

                // Return success response
                return redirect()->back()->with('success', 'Shipping address saved successfully!');
            }

            // If not saving (just using for checkout), proceed with checkout logic
            return redirect()->route('cart.checkout.process', $validated);

        } catch (\Exception $e) {
            // Handle any errors
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to save shipping address: ' . $e->getMessage());
        }
    }



    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'country' => 'required|string|max:2',
            'address' => 'required|string|max:500',
            'apartment' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip' => 'required|string|max:20',
            'mobile' => 'required|string|regex:/^\d{10,15}$/',
            'order_notes' => 'nullable|string|max:1000',
        ]);

        try {
            $shippingAddress = ShippingAddress::where('user_id', Auth::id())->findOrFail($id);
            $shippingAddress->update($validated);
            return redirect()->route('user.settings')->with('success', 'Shipping address updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update shipping address: ' . $e->getMessage())->withInput();
        }
    }



} // Added closing brace for class