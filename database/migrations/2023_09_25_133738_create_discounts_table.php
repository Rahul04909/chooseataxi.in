<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code');
            $table->enum('type', ['Percentage', 'Fixed amount', 'Free shipping', 'Buy X get Y']);
            $table->enum('applied_to', ['All', 'Collections', 'Products']);
            $table->integer('value')->nullable();
            $table->integer('up_to_value')->nullable();
            $table->enum('requirements', ['None', 'Minimum Amount', 'Minimum Quantity']);
            $table->float('requirements_value', 10, 2)->nullable();
            $table->enum('eligibility', ['Everyone', 'Groups', 'Customers']);
            $table->integer('usage_limit')->nullable();
            $table->integer('user_limit')->nullable();
            $table->date('start_date');
            $table->time('start_time');
            $table->date('end_date')->nullable();
            $table->time('end_time')->nullable();
            $table->tinyInteger('position')->default(0);
            $table->enum('status', ['Active', 'Inactive'])->default('Inactive');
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
        Schema::dropIfExists('discounts');
    }
}