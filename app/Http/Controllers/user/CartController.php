<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ShippingAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Exception;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'user.auth'])->only(['checkout', 'processCheckout', 'verifyPayment', 'showPayment']);
        \Log::info('Stripe Keys:', [
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET')
        ]);
    }

    public function update(Request $request)
    {
        $productId = $request->product_id;
        $action = $request->action;
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            if ($action === 'increase') {
                $cart[$productId]['quantity']++;
            } elseif ($action === 'decrease' && $cart[$productId]['quantity'] > 1) {
                $cart[$productId]['quantity']--;
            }

            session()->put('cart', $cart);
            return response()->json(['status' => true, 'message' => 'Quantity updated']);
        }

        return response()->json(['status' => false, 'message' => 'Item not found']);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $shippingAddresses = Auth::user()->shippingAddresses()->get();
        $defaultAddress = $shippingAddresses->where('is_default', true)->first();

        return view('front.user.cart.checkout', compact('cart', 'shippingAddresses', 'defaultAddress'));
    }

    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'existing_address' => 'nullable|exists:shipping_addresses,id',
            'first_name' => 'required_if:existing_address,null|string|max:255',
            'last_name' => 'required_if:existing_address,null|string|max:255',
            'email' => 'required_if:existing_address,null|email',
            'country' => 'required_if:existing_address,null|in:IN,UK',
            'address' => 'required_if:existing_address,null|string',
            'city' => 'required_if:existing_address,null|string',
            'state' => 'required_if:existing_address,null|string',
            'zip' => 'required_if:existing_address,null|string',
            'mobile' => 'required_if:existing_address,null|string',
            'save_address' => 'nullable|boolean',
            'payment_method' => 'required|in:stripe', // Only Stripe for now
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['message' => 'Your cart is empty'], 400);
        }

        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        $shipping = 20.00;
        $total = $subtotal + $shipping;

        \DB::beginTransaction();
        try {
            $shippingAddress = $request->existing_address
                ? ShippingAddress::findOrFail($request->existing_address)
                : ShippingAddress::create([
                    'user_id' => Auth::id(),
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'email' => $request->email,
                    'country' => $request->country,
                    'address' => $request->address,
                    'apartment' => $request->apartment,
                    'city' => $request->city,
                    'state' => $request->state,
                    'zip' => $request->zip,
                    'mobile' => $request->mobile,
                    'order_notes' => $request->order_notes,
                    'is_default' => $request->save_address && !$request->user()->shippingAddresses()->where('is_default', true)->exists(),
                ]);

            $order = Order::create([
                'user_id' => Auth::id(),
                'shipping_address_id' => $shippingAddress->id,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'order_status' => 'pending',
                'payment_status'=>'completed',
                'payment_method' => $request->payment_method,
                'custom_order_id' => $this->generateCustomOrderId(),
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id, // Using primary key 'id'
                    'product_title' => $item['title'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                    'image' => $item['image'],
                ]);
            }

            Stripe::setApiKey(env('STRIPE_SECRET'));
            $paymentIntent = PaymentIntent::create([
                'amount' => $total * 100, // Amount in cents
                'currency' => 'inr',
                'payment_method_types' => ['card'],
                'metadata' => ['order_id' => $order->id, 'user_id' => Auth::id()],
            ]);

            $order->update(['stripe_payment_intent_id' => $paymentIntent->id]);
            \DB::commit();

            return response()->json([
                'client_secret' => $paymentIntent->client_secret,
                'order_id' => $order->id,
                'redirect' => route('cart.payment', $order->id),
            ]);
        } catch (Exception $e) {
            \DB::rollBack();
            \Log::error('Checkout Process Failed: ' . $e->getMessage());
            return response()->json(['message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function showPayment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            return redirect()->route('cart.checkout')->with('error', 'Unauthorized access');
        }
    
        // No need to re-fetch the order with findOrFail since $order is already resolved
        Stripe::setApiKey(env('STRIPE_SECRET'));
    
        if ($order->stripe_payment_intent_id) {
            $paymentIntent = PaymentIntent::retrieve($order->stripe_payment_intent_id);
            $order->stripe_payment_intent = $paymentIntent; // Attach it to the order object
        }
    
        return view('front.user.payment.payment', compact('order'));
    }

    public function verifyPayment(Request $request)
    {
        $paymentIntentId = $request->query('payment_intent');
        if (!$paymentIntentId) {
            return redirect()->route('cart.checkout')->with('error', 'Invalid payment intent');
        }
    
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            \Log::info('Payment Intent Status: ' . $paymentIntent->status);
    
            $order = Order::where('stripe_payment_intent_id', $paymentIntentId)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();
    
            if ($paymentIntent->status === 'succeeded') {
                $order->update(['payment_status' => 'completed']); // This should now work
                session()->forget('cart');
                \Log::info('Cart cleared for order: ' . $order->custom_order_id);
    
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total,
                    'method' => 'stripe',
                    'status' => 'completed',
                    'stripe_payment_intent_id' => $paymentIntentId,
                ]);
    
                return redirect()->route('user.orders')->with('success', 'Order placed successfully! Your order ID is ' . $order->custom_order_id);
            }
    
            return redirect()->route('user.orders')->with('error', 'Payment not completed. Status: ' . $paymentIntent->status);
        } catch (Exception $e) {
            \Log::error('Payment Verification Failed: ' . $e->getMessage());
            return redirect()->route('user.orders')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('front.user.cart.cart', compact('cart'));
    }
    
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
    
        if (!$product->qty || $product->qty <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Product is out of stock.',
            ]);
        }
    
        $cart = session()->get('cart', []);
    
        if (isset($cart[$productId])) {
            $newQty = $cart[$productId]['quantity'] + 1;
            if ($newQty > $product->qty) {
                return response()->json([
                    'status' => false,
                    'message' => 'Not enough stock available.',
                ]);
            }
            $cart[$productId]['quantity'] = $newQty;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'title' => $product->title,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->primaryImage ? $product->primaryImage->image : null,
            ];
        }
    
        session()->put('cart', $cart);
        $cartCount = array_sum(array_column($cart, 'quantity'));
    
        $product->qty -= 1;
        $product->save();
    
        return response()->json([
            'status' => true,
            'message' => 'Product added to cart successfully!',
            'cartCount' => $cartCount,
        ]);
    }

    public function resetCart()
    {
        $cart = session()->get('cart', []);
        
        foreach ($cart as $item) {
            $product = Product::find($item['id']);
            if ($product) {
                $product->qty += $item['quantity'];
                $product->save();
            }
        }

        session()->forget('cart');
 
        return view('front.user.cart.cart', compact('cart'));
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
    
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
    
            return response()->json(['status' => true, 'message' => 'Item removed successfully']);
        }
    
        return response()->json(['status' => false, 'message' => 'Item not found in cart']);
    }

    /**
     * Generate a unique custom order ID in the format #4738374
     */
    private function generateCustomOrderId()
    {
        do {
            $number = mt_rand(1000000, 9999999); // Ensures a 7-digit number
            $customOrderId = '#' . $number;

            $exists = Order::where('custom_order_id', $customOrderId)->exists();
        } while ($exists);

        return $customOrderId;
    }
}