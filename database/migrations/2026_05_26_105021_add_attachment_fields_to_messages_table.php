<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {

            if (!Schema::hasColumn('messages', 'attachment')) {
                $table->string('attachment')->nullable();
            }

            if (!Schema::hasColumn('messages', 'attachment_name')) {
                $table->string('attachment_name')->nullable();
            }

            if (!Schema::hasColumn('messages', 'attachment_type')) {
                $table->string('attachment_type')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {

            if (Schema::hasColumn('messages', 'attachment')) {
                $table->dropColumn('attachment');
            }

            if (Schema::hasColumn('messages', 'attachment_name')) {
                $table->dropColumn('attachment_name');
            }

            if (Schema::hasColumn('messages', 'attachment_type')) {
                $table->dropColumn('attachment_type');
            }

        });
    }
};