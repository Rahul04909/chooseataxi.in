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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('message_id')->nullable()->comment('For received messages');
            $table->text('message');
            $table->enum('type', ['text', 'image', 'location', 'system', 'payment', 'profile']);
            $table->unsignedBigInteger('recipient_id')->nullable()->comment('For sent messages');
            $table->unsignedBigInteger('sender_id')->nullable()->comment('For received messages');
            $table->string('sender_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};