<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('name');
            $table->string('email');
            $table->string('phone_code');
            $table->string('phone');
            $table->string('type');
            $table->string('pickup');
            $table->float('plat', 10, 8);
            $table->float('plng', 10, 8);
            $table->text('drop')->nullable();
            $table->date('start_date');
            $table->time('start_time');
            $table->date('end_date');
            $table->time('end_time');
            $table->string('source_url')->nullable();
            $table->string('package')->nullable();
            $table->string('city')->nullable();
            $table->string('product_name')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->string('total_seats')->nullable();
            $table->enum('toll', ['Excluded','Included']);
            $table->enum('tax', ['Excluded','Included']);
            $table->enum('night_charges', ['Excluded','Included']);
            $table->enum('driver_allowance', ['Excluded','Included']);
            $table->enum('parking', ['Excluded','Included']);
            $table->string('extra_per_km');
            $table->float('distance', 10, 2)->nullable();
            $table->float('subtotal', 10, 2);
            $table->integer('gst_charge')->comment('in (%)');
            $table->float('gst_amount', 10, 2);
            $table->string('company_name')->nullable();
            $table->string('company_gst_number')->nullable();
            $table->string('discount_code')->nullable();
            $table->float('coupon_discount', 10, 2)->nullable();
            $table->float('total', 10, 2);
            $table->float('paid_amount', 10, 2);
            $table->float('due_amount', 10, 2);
            $table->string('cancellation')->nullable();
            $table->string('image')->nullable();
            $table->text('note')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('city_id')->nullable();
            $table->unsignedBigInteger('package_id')->nullable();
            $table->enum('status', ['Booking Pending', 'Booking Confirmed', 'Booking Cancelled', 'Booking Refunded']);
            $table->enum('payment_mode', ['Paid 10%', 'Paid 100%','Pay Later']);
            $table->string('payment_confirmed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
}
