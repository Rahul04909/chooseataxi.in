<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnquiriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('request_no');
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            $table->text('custom_data')->nullable();
            $table->enum('type', ['Contact Us', 'Treatment', 'Doctor', 'Career', 'Facebook Ads', 'Google Ads','Health Checkup','Hospital','Ambulance','Ultrasound','X-Ray']);
            $table->enum('status', ['Unassigned','Scheduled','Re-Scheduled', 'Waiting for update from customer','Waiting for update from doctor','Waiting for update from driver', 'Resolved'])->default('Unassigned');
            $table->unsignedBigInteger('product_id')->nullable();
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
        Schema::dropIfExists('enquiries');
    }
}