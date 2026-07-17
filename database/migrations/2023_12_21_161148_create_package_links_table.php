<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackageLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('package_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('link_id');
            $table->enum('type', ['Source','Destination','Source Top City','Destination Top City','Source Nearby City','Destination Nearby City','Source Airport','Destination Airport','Top City','None'])->default('None');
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
        Schema::dropIfExists('package_links');
    }
}
