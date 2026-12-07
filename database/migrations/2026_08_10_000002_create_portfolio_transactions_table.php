<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('virtual_portfolios')->cascadeOnDelete();
            $table->string('type'); // initial_deposit | top_up | withdrawal
            $table->decimal('amount', 14, 2);
            $table->decimal('balance_after', 14, 2);
            $table->string('note')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();

            $table->index(['portfolio_id', 'occurred_at'], 'portfolio_transactions_portfolio_occurred_idx');
            $table->index(['portfolio_id', 'type'], 'portfolio_transactions_portfolio_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_transactions');
    }
};
