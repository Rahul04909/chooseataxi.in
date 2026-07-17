<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTollToPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->enum('toll', ['Excluded','Included'])->default('Excluded')->after('type');
            $table->enum('tax', ['Excluded','Included'])->default('Excluded')->after('type');
            $table->enum('night_charges', ['Excluded','Included'])->default('Excluded')->after('type');
            $table->enum('driver_allowance', ['Excluded','Included'])->default('Excluded')->after('type');
            $table->enum('parking', ['Excluded','Included'])->default('Included')->after('type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('packages', function (Blueprint $table) {
            //
        });
    }
}