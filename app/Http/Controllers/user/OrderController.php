<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'user.auth']);
    }

  // In your Controller (e.g., PaymentController.php)
public function index()
{
    $orders = Order::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->paginate(10); // 10 items per page

    return view('front.user.order.order', compact('orders'));
}
    
}