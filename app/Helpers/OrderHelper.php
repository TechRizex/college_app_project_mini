<?php
namespace App\Helpers;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;

class OrderHelper
{    
    public static function getAdminOrders($perPage = 15, $search = null)
    {
        $query = Order::join('users', 'orders.user_id', '=', 'users.id')
            ->join('shipping_addresses', 'orders.shipping_address_id', '=', 'shipping_addresses.id')
            ->select(
                'orders.id as order_id',
                'orders.custom_order_id',
                'users.name as customer_name',
                'users.email',
                'users.phone',
                'orders.total',
                'orders.created_at',
                'orders.order_status',
                'orders.payment_status'
            )
            ->orderBy('orders.created_at', 'desc');

        $query->where('orders.payment_status', 'completed');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%")
                  ->orWhere('orders.custom_order_id', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }
    
    public static function getOrderDetails($orderId)
{
    // Fetch the order details along with user, shippingAddress, and orderItems
    $order = Order::with(['user', 'shippingAddress', 'orderItems'])
        ->where('id', $orderId)
        ->first();
    
    // Log the query and the fetched order to verify
    \Log::info('Order Query: ', [$order]);  // Log the order details
    
    // If the order doesn't exist, return null
    if (!$order) {
        return null;
    }
    
    // Calculate the subtotal by summing the price * quantity of each order item
    $subtotal = $order->orderItems->sum(function ($item) {
        return $item->price * $item->quantity;
    });
    
    // Set the shipping cost, for example, fixed $5.00
    $shipping = 5.00; // This could be dynamic based on the shipping method
    
    // Calculate the grand total (subtotal + shipping)
    $grandTotal = $subtotal + $shipping;
    
    // Prepare the response with order details, subtotal, shipping, and grand total
    return [
        'order' => $order,               // Full order details
        'user' => $order->user,           // User details (customer)
        'shipping_address' => $order->shippingAddress, // Shipping details
        'order_items' => $order->orderItems, // Product details (order items)
        'subtotal' => $subtotal,         // Calculated subtotal
        'shipping' => $shipping,         // Fixed shipping cost
        'grand_total' => $grandTotal     // Grand total including shipping
    ];
}


    
    public static function updateOrderStatus($orderId, $status)
{
    // Update the order status in the orders table
    $updated = Order::where('id', $orderId)->update(['order_status' => $status]);

    // Return true if the update was successful, false otherwise
    return $updated ? true : false;
}

}