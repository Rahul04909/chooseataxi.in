<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->float('total_cost', 10, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('domain')->nullable();
            $table->string('domain_login')->nullable();
            $table->string('domain_username')->nullable();
            $table->string('domain_password')->nullable();
            $table->string('hosting')->nullable();
            $table->string('hosting_login')->nullable();
            $table->string('hosting_username')->nullable();
            $table->string('hosting_password')->nullable();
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
        Schema::dropIfExists('projects');
    }
}
