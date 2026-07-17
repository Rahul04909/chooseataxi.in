<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRouteFaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('route_fares', function (Blueprint $table) {
            $table->id();
            $table->string('pickup')->nullable();
            $table->string('drop')->nullable();
            $table->string('fare')->nullable();
            $table->enum('toll', ['Excluded','Included'])->default('Excluded');
            $table->enum('tax', ['Excluded','Included'])->default('Excluded');
            $table->enum('night_charges', ['Excluded','Included'])->default('Excluded');
            $table->enum('driver_allowance', ['Excluded','Included'])->default('Excluded');
            $table->enum('parking', ['Excluded','Included'])->default('Included');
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
        Schema::dropIfExists('route_fares');
    }
}
