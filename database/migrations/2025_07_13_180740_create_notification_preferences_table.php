<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->json('vehicle_types')->nullable();      // e.g. ["SUV", "Bus"]
            $table->json('trip_types')->nullable();         // e.g. ["Round Trip", "Airport Transfer"]
            $table->json('pickup_locations')->nullable();   // e.g. ["Delhi", "Chennai"]
            $table->json('drop_locations')->nullable();   // e.g. ["Delhi", "Chennai"]

            $table->boolean('is_enabled')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
