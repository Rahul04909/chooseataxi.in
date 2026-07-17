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
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_profile_hide')->default(false)->after('payment_confirmed'); // replace 'some_column' with actual column
            $table->boolean('is_best_quote')->default(false)->after('is_profile_hide');
            $table->timestamp('trip_started_at')->nullable()->after('is_best_quote');
            $table->timestamp('trip_ended_at')->nullable()->after('trip_started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};