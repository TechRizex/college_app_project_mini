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
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('razorpay_order_id');
            $table->string('stripe_payment_intent_id')->nullable()->after('status');
            $table->string('payment_method')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('stripe_payment_intent_id');
            $table->dropColumn('payment_method');
            $table->string('razorpay_order_id')->nullable()->after('status');
        });
    }
};
