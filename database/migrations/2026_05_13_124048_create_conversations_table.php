<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('client_user_id');
            $table->unsignedBigInteger('freelancer_user_id');

            $table->timestamps();

            $table->unique([
                'client_user_id',
                'freelancer_user_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};