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
        Schema::create('saved_freelancers', function (Blueprint $table) {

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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_freelancers');
    }
};