<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Helpers\OrderHelper;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderControllerOfAdmin extends Controller
{
    // List all orders
    public function index(Request $request)
    {
        // Use OrderHelper to fetch admin orders with pagination and search
        $orders = OrderHelper::getAdminOrders(15, $request->get('table_search'));

        return view('admin.order.index', compact('orders'));
    }

    // Show a specific order's details
    public function show($orderId)
    {
        // Fetch the order details using the helper method
        $orderDetails = OrderHelper::getOrderDetails($orderId);

        // If the order details do not exist, redirect back with an error
        if (!$orderDetails) {
            return redirect()->route('admin.orders.index')->with('error', 'Order not found');
        }

        // Pass the order details to the view
        return view('admin.order.orderdetail', compact('orderDetails'));
    }

    // Update order status
    public function updateStatus(Request $request, $orderId)
    {
        // Validate the incoming request to ensure the status is correct
        $request->validate([
            'order_status' => 'required|in:pending,processing,shipping,delivered', // Ensure valid status
        ]);

        // Use OrderHelper to update the order status
        $updated = OrderHelper::updateOrderStatus($orderId, $request->order_status);

        if ($updated) {
            return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully');
        } else {
            return redirect()->route('admin.orders.index')->with('error', 'Failed to update order status');
        }
    }
}
