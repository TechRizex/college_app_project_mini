<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id'); // Foreign key to products
            $table->decimal('discount_percentage', 5, 2); // e.g., 25.50 for 25.5%
            $table->decimal('disc_warned_price', 10, 2)->nullable(); // Discounted price (optional)
            $table->dateTime('start_date');           // Discount start date
            $table->dateTime('end_date')->nullable(); // Discount end date (nullable if ongoing)
            $table->boolean('is_active')->default(true); // Discount status
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_discounts');
    }
};
