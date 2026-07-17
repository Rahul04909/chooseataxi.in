<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('pickup')->nullable();
            $table->string('drop')->nullable();
            $table->integer('total_hours');
            $table->integer('total_kms');
            $table->text('tag_line')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('position')->default(0);
            $table->enum('type', ['Local', 'Tour Package']);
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
        Schema::dropIfExists('packages');
    }
}
