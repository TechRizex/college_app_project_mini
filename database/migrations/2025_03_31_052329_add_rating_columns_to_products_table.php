<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->float('avg_rating')->default(0)->after('price'); // Average rating
            $table->integer('rating_count')->default(0)->after('avg_rating'); // Number of ratings
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['avg_rating', 'rating_count']);
        });
    }
};
