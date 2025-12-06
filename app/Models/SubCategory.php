<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $table = 'sub_categories';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'status', 
        'showHome',// Ensure this is present
        'image', // Add this
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'status' => 'boolean',
    ];
   // Define the relationship with Category
   public function category()
   {
       return $this->belongsTo(Category::class, 'category_id');
   }

   // Define the relationship with Product (if needed)
   public function products()
   {
       return $this->hasMany(Product::class, 'sub_category_id');
   }
}