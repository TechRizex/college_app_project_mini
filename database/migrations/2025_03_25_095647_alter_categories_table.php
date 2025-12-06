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
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('name'); // Category name (e.g., "Electronics", "Clothing")
            $table->string('slug')->unique(); // URL-friendly slug (e.g., "electronics", "clothing")
            $table->string('image')->nullable(); // Path to category image
            $table->boolean('status')->default(1); // Status (1 = Active, 0 = Blocked)
            $table->string('showHome')->default('No'); // Show on homepage (e.g., "Yes" or "No")
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};