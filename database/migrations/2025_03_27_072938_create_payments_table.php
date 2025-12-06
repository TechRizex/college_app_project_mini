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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->string('method')->default('card');
            $table->string('status')->default('pending'); // pending, completed, failed
            $table->string('card_last_four')->nullable();
            $table->string('upi_id')->nullable(); // New field for UPI ID
            $table->string('reference_number')->nullable(); // New field for reference number
            $table->string('razorpay_payment_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
