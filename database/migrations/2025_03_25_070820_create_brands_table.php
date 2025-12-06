<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('name'); // Brand name (e.g., "Nike", "Dell")
            $table->string('slug')->unique(); // URL-friendly slug (e.g., "nike", "dell")
            $table->string('image')->nullable(); // Path to brand logo/image
            $table->boolean('status')->default(1); // Status (1 = Active, 0 = Blocked)
            $table->timestamps(); // created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('brands');
    }
};