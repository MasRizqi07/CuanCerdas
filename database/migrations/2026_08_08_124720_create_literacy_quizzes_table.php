<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('literacy_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('education_modules')->cascadeOnDelete();
            $table->json('questions'); // lihat format di Fase 3
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('literacy_quizzes');
    }
};
