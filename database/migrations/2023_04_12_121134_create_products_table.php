<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('article_no')->nullable();
            $table->string('sku')->nullable();
            $table->string('barcode')->nullable();
            $table->string('slug')->nullable();
            $table->string('tag_line')->nullable();
            $table->text('description')->nullable();
            $table->float('cost',10,2)->nullable();
            $table->float('mrp',10,2)->nullable();
            $table->float('price',10,2)->nullable();
            $table->integer('discount')->nullable();
            $table->tinyInteger('has_stock')->nullable();
            $table->integer('stock')->nullable();
            $table->unsignedBigInteger('size_id')->nullable();
            $table->unsignedBigInteger('color_id')->nullable();
            $table->unsignedBigInteger('material_id')->nullable();
            $table->tinyInteger('has_timer')->nullable();
            $table->date('timer_start_date')->nullable();
            $table->time('timer_start_time')->nullable();
            $table->date('timer_end_date')->nullable();
            $table->time('timer_end_time')->nullable();
            $table->tinyInteger('has_shipping')->nullable();
            $table->float('width', 10, 2)->nullable();
            $table->float('height', 10, 2)->nullable();
            $table->float('breadth', 10, 2)->nullable();
            $table->float('weight', 10, 2)->nullable();
            $table->tinyInteger('position')->default(0);
            $table->integer('views')->nullable();
            $table->integer('liked')->nullable();
            $table->string('meta_title')->nullable(60);
            $table->string('meta_keywords')->nullable(255);
            $table->string('meta_description')->nullable(160);
            $table->tinyInteger('has_faqs')->nullable();
            $table->tinyInteger('has_youtube_videos')->nullable();
            $table->tinyInteger('has_reviews')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Inactive');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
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
        Schema::dropIfExists('products');
    }
}