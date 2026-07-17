<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductStockTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Purchased', 'Sold Out', 'Lost', 'Damaged']);
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('purchase_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->float('cost', 10, 2);
            $table->float('mrp', 10, 2);
            $table->float('price', 10, 2);
            $table->integer('quantity');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_stock_transactions');
    }
}
