<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shipping_addresses', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('user_id'); // Foreign key referencing users table
            $table->string('first_name'); // First name for shipping
            $table->string('last_name'); // Last name for shipping
            $table->string('email'); // Email for shipping contact
            $table->string('country'); // Shipping country
            $table->string('address'); // Shipping street address
            $table->string('apartment')->nullable(); // Apartment, suite, etc. (optional)
            $table->string('city'); // Shipping city
            $table->string('state'); // Shipping state/province
            $table->string('zip'); // ZIP or postal code
            $table->string('mobile'); // Mobile number for shipping contact
            $table->text('order_notes')->nullable(); // Additional notes for the order (optional)
            $table->boolean('is_default')->default(false); // Marks this as the default shipping address
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraint
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade'); // Deletes shipping addresses if the user is deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_addresses');
    }
};