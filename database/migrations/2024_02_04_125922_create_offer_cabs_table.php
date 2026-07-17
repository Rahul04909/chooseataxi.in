<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferCabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_cabs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->constrained()->cascadeOnDelete();
            $table->string('pickup');
            $table->string('drop');
            $table->date('start_date');
            $table->date('start_time');
            $table->date('end_date');
            $table->date('end_time');
            $table->integer('total_kms');
            $table->enum('type', ['One Way Trip','Round Trip','Local / Rental Trip','Airport Transfer']);
            $table->enum('toll', ['Excluded','Included']);
            $table->enum('tax', ['Excluded','Included']);
            $table->enum('night_charges', ['Excluded','Included']);
            $table->enum('driver_allowance', ['Excluded','Included']);
            $table->enum('parking', ['Excluded','Included']);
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
        Schema::dropIfExists('offer_cabs');
    }
}