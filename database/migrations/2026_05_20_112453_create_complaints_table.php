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
        Schema::create('complaints', function (Blueprint $table) {

            $table->id();

            // User who submitted complaint
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Optional related user
            $table->foreignId('against_user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            // Complaint type
            $table->string('category');

            // Subject/title
            $table->string('subject');

            // Full complaint message
            $table->longText('message');

            // Status
            $table->enum('status', [
                'open',
                'reviewing',
                'resolved',
                'closed'
            ])->default('open');

            // Admin reply
            $table->longText('admin_reply')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};