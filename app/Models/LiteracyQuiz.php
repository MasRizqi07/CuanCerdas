<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiteracyQuiz extends Model
{
    protected $fillable = [
        'module_id',
        'questions',
    ];

    protected function casts(): array
    {
        return [
            'questions' => 'array',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(EducationModule::class, 'module_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(LiteracyQuizAttempt::class, 'quiz_id');
    }
}
