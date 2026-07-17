<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('invoice_no');
            $table->string('name');
            $table->float('subtotal', 10, 2);
            $table->integer('gst')->nullable();
            $table->float('gst_amount', 10, 2)->nullable();
            $table->float('discount', 10, 2)->nullable();
            $table->float('total', 10, 2);
            $table->text('points')->nullable();
            $table->enum('status', ['Unpaid', 'Paid', 'Cancelled', 'Returned'])->default('Unpaid');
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
        Schema::dropIfExists('invoices');
    }
}
