<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_value_cache', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('virtual_portfolios')->cascadeOnDelete();
            $table->date('date');
            $table->decimal('computed_value', 14, 2);
            $table->boolean('is_clamped')->default(false); // true kalau tanggal > data historis tersedia
            $table->timestamps();
            $table->unique(['portfolio_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_value_cache');
    }
};
