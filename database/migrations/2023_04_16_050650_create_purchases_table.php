<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('note')->nullable();
            $table->string('invoice_no');
            $table->date('invoice_date');
            $table->time('invoice_time');
            $table->float('subtotal', 10, 2)->nullable();
            $table->integer('gst_value')->nullable()->comment('in (%)');
            $table->float('gst_amount', 10, 2)->nullable();
            $table->float('total', 10, 2)->nullable();
            $table->float('paid_amount', 10, 2)->nullable();
            $table->float('due_amount', 10, 2)->nullable();
            $table->date('due_date')->nullable();
            $table->time('due_time')->nullable();
            $table->enum('payment_mode', ['Cash', 'NEFT', 'UPI', 'Cheque']);
            $table->enum('type', ['Purchased', 'Returned']);
            $table->unsignedBigInteger('vendor_id');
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
        Schema::dropIfExists('purchases');
    }
}
