<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'title', 'slug', 'description', 'price', 'compare_price', 'category_id', 'sub_category_id',
        'brand_id', 'is_featured', 'sku', 'barcode', 'track_qty', 'qty', 'status','avg_rating', 'rating_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_featured' => 'string',
        'track_qty' => 'string',
        'status' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order', 'asc');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', 0);
    }







    public function ratings()
    {
        return $this->hasMany(ProductRating::class);
    }

    public function discounts()
    {
        return $this->hasMany(ProductDiscount::class);
    }

    // Method to update average rating and count
    public function updateRating()
    {
        $this->avg_rating = $this->ratings()->avg('rating') ?? 0;
        $this->rating_count = $this->ratings()->count();
        $this->save();
    }

    // Get active discount
    public function getActiveDiscount()
    {
        return $this->discounts()
                    ->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where(function ($query) {
                        $query->whereNull('end_date')
                              ->orWhere('end_date', '>=', now());
                    })
                    ->first();
    }

}