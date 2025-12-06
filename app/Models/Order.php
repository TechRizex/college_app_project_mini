<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'shipping_address_id', 'subtotal', 'shipping', 'total', 
        'payment_status', 'stripe_payment_intent_id', 'payment_method','custom_order_id','order_status'
    ];
     

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(ShippingAddress::class);
    }


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id'); // Adjust 'order_id' if needed
    }


    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}