<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_inventories', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Purchased', 'Sold Out', 'Lost', 'Damaged']);
            $table->float('cost', 10, 2);
            $table->integer('quantity');
            $table->float('previous_cost', 10, 2);
            $table->integer('previous_quantity');
            $table->integer('available_stock');
            $table->float('average_cost', 10, 2)->comment('(cost * quantity + previous_cost *previous_quantity)/(quantity+previous_quantity)');
            $table->string('name');
            $table->string('description')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('order_id')->nullable();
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
        Schema::dropIfExists('product_inventories');
    }
}
