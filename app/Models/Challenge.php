<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Challenge extends Model
{
    protected $fillable = [
        'title',
        'description',
        'difficulty',
        'points',
        'correct_answer',
    ];

    /**
     * Never include the correct answer when this model is turned into
     * an array or JSON. A safety net against accidentally leaking it.
     */
    protected $hidden = [
        'correct_answer',
    ];

    /**
     * A challenge has many submissions.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function difficultyBadge(): string
    {
        return match ($this->difficulty) {
            'easy' => 'success',
            'medium' => 'warning',
            'hard' => 'danger',
            default => 'secondary',
        };
    }
}