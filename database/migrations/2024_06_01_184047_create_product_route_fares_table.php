<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_route_fares', function (Blueprint $table) {
            $table->id();
            $table->integer('extra_per_km')->nullable();
            $table->float('compare_at_price', 10, 2);
            $table->float('price', 10, 2);
            $table->unsignedBigInteger('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('route_fare_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_route_fares');
    }
};