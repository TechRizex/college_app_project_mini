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
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('name'); // User's name
            $table->string('email')->unique(); // User's email (unique)
            $table->string('password'); // User's password
            $table->string('phone')->nullable(); // User's phone number
            $table->string('country')->nullable(); // User's country
            $table->string('address')->nullable(); // User's address
            $table->string('image')->nullable(); // Path to user's profile image
            $table->integer('role')->default(1); // User's role (e.g., 1 = user, 2 = admin)
            $table->string('status')->nullable(); // User's status (e.g., "active", "inactive")
            $table->string('gender')->nullable(); // User's gender
            $table->timestamp('last_login_at')->nullable(); // Timestamp of last login
            $table->timestamp('email_verified_at')->nullable(); // Email verification timestamp
            $table->rememberToken(); // Token for "remember me" functionality
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};