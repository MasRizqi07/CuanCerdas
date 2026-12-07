<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_allocations', function (Blueprint $table): void {
            $table->unique(['portfolio_id', 'asset_category_id'], 'portfolio_allocations_portfolio_category_unique');
        });

        Schema::table('risk_profiles', function (Blueprint $table): void {
            $table->index(['user_id', 'created_at'], 'risk_profiles_user_created_idx');
        });

        Schema::table('literacy_quiz_attempts', function (Blueprint $table): void {
            $table->index(['user_id', 'quiz_id'], 'literacy_quiz_attempts_user_quiz_idx');
        });

        Schema::table('education_modules', function (Blueprint $table): void {
            $table->index('order', 'education_modules_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_allocations', function (Blueprint $table): void {
            $table->dropUnique('portfolio_allocations_portfolio_category_unique');
        });

        Schema::table('risk_profiles', function (Blueprint $table): void {
            $table->dropIndex('risk_profiles_user_created_idx');
        });

        Schema::table('literacy_quiz_attempts', function (Blueprint $table): void {
            $table->dropIndex('literacy_quiz_attempts_user_quiz_idx');
        });

        Schema::table('education_modules', function (Blueprint $table): void {
            $table->dropIndex('education_modules_order_idx');
        });
    }
};
