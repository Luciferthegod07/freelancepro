<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_requests', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('client_user_id');

            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('budget', 10, 2)->default(0);
            $table->date('deadline')->nullable();

            $table->string('status')->default('open');
            // open, assigned, completed, cancelled

            $table->unsignedBigInteger('selected_freelancer_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_requests');
    }
};