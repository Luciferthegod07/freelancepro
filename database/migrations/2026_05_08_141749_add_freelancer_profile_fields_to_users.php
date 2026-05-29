<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }

            if (!Schema::hasColumn('users', 'freelancer_category')) {
                $table->string('freelancer_category')->nullable();
            }

            if (!Schema::hasColumn('users', 'service_title')) {
                $table->string('service_title')->nullable();
            }

            if (!Schema::hasColumn('users', 'service_description')) {
                $table->text('service_description')->nullable();
            }

            if (!Schema::hasColumn('users', 'skills')) {
                $table->text('skills')->nullable();
            }

            if (!Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable();
            }

            if (!Schema::hasColumn('users', 'experience')) {
                $table->string('experience')->nullable();
            }

            if (!Schema::hasColumn('users', 'starting_price')) {
                $table->decimal('starting_price', 10, 2)->nullable();
            }

            if (!Schema::hasColumn('users', 'hourly_rate')) {
                $table->decimal('hourly_rate', 10, 2)->nullable();
            }

            if (!Schema::hasColumn('users', 'availability')) {
                $table->string('availability')->nullable();
            }

            if (!Schema::hasColumn('users', 'instagram_url')) {
                $table->string('instagram_url')->nullable();
            }

            if (!Schema::hasColumn('users', 'linkedin_url')) {
                $table->string('linkedin_url')->nullable();
            }

            if (!Schema::hasColumn('users', 'github_url')) {
                $table->string('github_url')->nullable();
            }

            if (!Schema::hasColumn('users', 'portfolio_url')) {
                $table->string('portfolio_url')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $columns = [
                'profile_image',
                'freelancer_category',
                'service_title',
                'service_description',
                'skills',
                'bio',
                'experience',
                'starting_price',
                'hourly_rate',
                'availability',
                'instagram_url',
                'linkedin_url',
                'github_url',
                'portfolio_url',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }

        });
    }
};