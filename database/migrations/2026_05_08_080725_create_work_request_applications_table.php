<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_request_applications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('work_request_id');
            $table->unsignedBigInteger('freelancer_user_id');

            $table->text('message')->nullable();
            $table->decimal('proposed_budget', 10, 2)->nullable();

            $table->string('status')->default('pending');
            // pending, approved, declined

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_request_applications');
    }
};