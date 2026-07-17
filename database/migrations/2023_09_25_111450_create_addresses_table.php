<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('shipping_first_name');
            $table->string('shipping_last_name');
            $table->string('shipping_phone_code');
            $table->string('shipping_phone');
            $table->string('shipping_email');
            $table->text('shipping_address');
            $table->string('shipping_address2')->nullable();
            $table->string('shipping_city');
            $table->string('shipping_state');
            $table->string('shipping_country');
            $table->string('shipping_pin_code');
            $table->tinyInteger('address');
            $table->unsignedBigInteger('shipping_state_id');
            $table->unsignedBigInteger('shipping_country_id');
            $table->string('billing_first_name');
            $table->string('billing_last_name');
            $table->string('billing_phone_code');
            $table->string('billing_phone');
            $table->string('billing_email');
            $table->text('billing_address');
            $table->string('billing_address2')->nullable();
            $table->string('billing_city');
            $table->string('billing_state');
            $table->string('billing_country');
            $table->unsignedBigInteger('billing_state_id');
            $table->unsignedBigInteger('billing_country_id');
            $table->string('billing_pin_code');
            $table->string('company_name')->nullable();
            $table->string('company_gst_no')->nullable();
            $table->tinyInteger('default')->nullable();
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
        Schema::dropIfExists('addresses');
    }
}
