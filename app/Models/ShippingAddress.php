<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Factories\HasFactory;
    use Illuminate\Database\Eloquent\Model;

    class ShippingAddress extends Model
    {
        use HasFactory;


        protected $fillable = [
            'user_id', 'first_name', 'last_name', 'email', 'country', 'address',
            'apartment', 'city', 'state', 'zip', 'mobile', 'order_notes', 'is_default'
        ];
        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
