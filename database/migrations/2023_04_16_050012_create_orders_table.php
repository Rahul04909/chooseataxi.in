<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no', 100);
            $table->string('invoice_no', 100)->nullable();
            $table->float('subtotal', 10, 2);
            $table->integer('gst_charge')->comment('in (%)');
            $table->float('gst_amount', 10, 2);
            $table->float('product_discount', 10, 2);
            $table->float('total', 10, 2);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['Abandoned Cart', 'Placed', 'Confirmed', 'Shipped', 'Out For Delivery', 'Delivered', 'Cancelled', 'Returned']);
            $table->enum('payment_mode', ['Cash on delivery', 'Online']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
