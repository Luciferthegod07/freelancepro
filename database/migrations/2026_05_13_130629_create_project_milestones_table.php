<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_milestones', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('project_id');

            $table->string('title');

            $table->text('description')->nullable();

            $table->decimal('amount', 12, 2);

            $table->date('deadline')->nullable();

            $table->enum('status', [
                'pending',
                'in_progress',
                'submitted',
                'approved',
                'paid',
            ])->default('pending');

            $table->boolean('is_paid')->default(false);

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_milestones');
    }
};