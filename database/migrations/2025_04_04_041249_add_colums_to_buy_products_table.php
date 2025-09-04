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
        Schema::table('buy_products', function (Blueprint $table) {
            $table->string('product_id')->nullable();
            $table->string('product_title')->nullable();
            $table->string('price')->nullable();
            $table->string('quantity')->nullable();
            $table->string('image')->nullable();
            $table->string('delivery_status')->nullable();
            $table->string('payment_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buy_products', function (Blueprint $table) {
            $table->dropColumn(['product_id', 'product_title', 'price', 'quantity', 'image', 'delivery_status', 'payment_status']);
        });
    }
};
