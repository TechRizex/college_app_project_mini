<?php  
namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to view wishlist.');
        }

        // Get wishlist from session (ensure it's an array)
        $wishlist = session('wishlist', []);
        $products = [];

        // Fetch product details for each item in the wishlist
        foreach ($wishlist as $productId => $item) {
            $product = Product::with('primaryImage')->find($productId);
            if ($product) {
                $products[] = $product;
            }
        }

        return view('front.user.whitelist.whitelist', compact('products'));
    }

    public function addToWishlist($productId)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first.'], 401);
        }

        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        // Get current wishlist
        $wishlist = session('wishlist', []);

        if (isset($wishlist[$productId])) {
            return response()->json(['success' => false, 'message' => 'Product is already in wishlist.']);
        }

        // Add product to wishlist
        $wishlist[$productId] = [
            'id' => $productId,
            'title' => $product->title,
            'price' => $product->price,
            'slug' => $product->slug,
        ];

        session(['wishlist' => $wishlist]);
        session()->save(); // ✅ Ensure session is saved

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist!',
            'wishlistCount' => count($wishlist)
        ]);
    }

    public function removeFromWishlist($productId)
    {
        logger()->info("removeFromWishlist called for Product ID: " . $productId);

        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Please login first.'], 401);
        }

        // Get wishlist
        $wishlist = session('wishlist', []);

        if (!isset($wishlist[$productId])) {
            logger()->info("Product ID " . $productId . " not found in wishlist.");
            return response()->json(['success' => false, 'message' => 'Product not found in wishlist.'], 404);
        }

        // Remove product
        unset($wishlist[$productId]);
        session(['wishlist' => $wishlist]);
        session()->save(); // ✅ Ensure session updates

        return response()->json([
            'success' => true,
            'message' => 'Product removed from wishlist!',
            'wishlistCount' => count($wishlist)
        ]);
    }
}
