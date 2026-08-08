<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocation_presets', function (Blueprint $table) {
            $table->id();
            $table->string('profile_type'); // konservatif | moderat | agresif
            $table->foreignId('asset_category_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('percentage'); // 0-100
            $table->timestamps();
            $table->unique(['profile_type', 'asset_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocation_presets');
    }
};
