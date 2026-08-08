<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('virtual_portfolios')->cascadeOnDelete();
            $table->foreignId('asset_category_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('percentage');
            $table->decimal('amount_invested', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_allocations');
    }
};
