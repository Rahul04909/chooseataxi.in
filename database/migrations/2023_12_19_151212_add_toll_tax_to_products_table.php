<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTollTaxToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('total_seats')->default(4)->after('discount');
            $table->enum('toll', ['Excluded','Included'])->default('Excluded')->after('discount');
            $table->enum('tax', ['Excluded','Included'])->default('Excluded')->after('discount');
            $table->enum('night_charges', ['Excluded','Included'])->default('Excluded')->after('discount');
            $table->enum('driver_allowance', ['Excluded','Included'])->default('Excluded')->after('discount');
            $table->enum('parking', ['Excluded','Included'])->default('Included')->after('discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('toll');
            $table->dropColumn('tax');
            $table->dropColumn('night_charges');
            $table->dropColumn('driver_allowance');
            $table->dropColumn('parking');
            $table->dropColumn('total_seats');
        });
    }
}
