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
            // Change the column 'quantity' to integer if it exists as a string
            $table->integer('quantity')->nullable()->change();  // This will change 'quantity' to integer
            
            // You can modify other columns like price or product_id as needed
            // Example:
            // $table->decimal('price', 8, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buy_products', function (Blueprint $table) {
            // Rollback the changes by reverting 'quantity' back to string
            $table->string('quantity')->nullable()->change();  // Rollback to string
            
            // You can also revert other changes if necessary
            // Example:
            // $table->string('price')->nullable()->change();
        });
    }
};
