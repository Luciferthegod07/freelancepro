<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('conversation_id');

            $table->unsignedBigInteger('sender_user_id');
            $table->unsignedBigInteger('receiver_user_id');

            $table->text('message');

            $table->boolean('is_read')->default(false);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};