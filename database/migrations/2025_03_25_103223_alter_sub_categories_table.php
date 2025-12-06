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
        Schema::create('sub_categories', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('category_id'); // Foreign key referencing categories table
            $table->string('name'); // Subcategory name (e.g., "Laptops", "Shirts")
            $table->string('slug')->unique(); // URL-friendly slug (e.g., "laptops", "shirts")
            $table->boolean('status')->default(1); // Status (1 = Active, 0 = Blocked)
            $table->string('showHome')->default('No'); // Show on homepage (e.g., "Yes" or "No")
            $table->string('image')->nullable(); // Path to subcategory image
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraint
            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade'); // Deletes subcategories if parent category is deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_categories');
    }
};