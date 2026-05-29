<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PROJECTS TABLE
        Schema::table('projects', function (Blueprint $table) {

            if (!Schema::hasColumn('projects', 'deadline')) {
                $table->date('deadline')->nullable();
            }

            if (!Schema::hasColumn('projects', 'invoice_created')) {
                $table->boolean('invoice_created')->default(false);
            }

        });

        // INVOICES TABLE
        Schema::table('invoices', function (Blueprint $table) {

            if (!Schema::hasColumn('invoices', 'project_id')) {
                $table->unsignedBigInteger('project_id')->nullable();
            }

            if (!Schema::hasColumn('invoices', 'due_date')) {
                $table->date('due_date')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            if (Schema::hasColumn('projects', 'deadline')) {
                $table->dropColumn('deadline');
            }

            if (Schema::hasColumn('projects', 'invoice_created')) {
                $table->dropColumn('invoice_created');
            }

        });

        Schema::table('invoices', function (Blueprint $table) {

            if (Schema::hasColumn('invoices', 'project_id')) {
                $table->dropColumn('project_id');
            }

            if (Schema::hasColumn('invoices', 'due_date')) {
                $table->dropColumn('due_date');
            }

        });
    }
};