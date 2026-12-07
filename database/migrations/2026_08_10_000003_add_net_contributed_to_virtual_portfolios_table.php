<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('virtual_portfolios', function (Blueprint $table): void {
            $table->decimal('net_contributed', 14, 2)->nullable()->after('initial_balance');
        });
    }

    public function down(): void
    {
        Schema::table('virtual_portfolios', function (Blueprint $table): void {
            $table->dropColumn('net_contributed');
        });
    }
};
