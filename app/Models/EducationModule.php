<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EducationModule extends Model
{
    protected $fillable = [
        'title',
        'content',
        'category',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(LiteracyQuiz::class, 'module_id');
    }

    public function userProgress(): HasMany
    {
        return $this->hasMany(UserModuleProgress::class, 'module_id');
    }
}
