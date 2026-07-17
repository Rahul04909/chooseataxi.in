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
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('firebase_notification')->nullable()->after('carrier');
            $table->boolean('email_notification')->nullable()->after('carrier');
            $table->boolean('sms_notification')->nullable()->after('carrier');
            $table->boolean('whatsapp_notification')->nullable()->after('carrier');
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