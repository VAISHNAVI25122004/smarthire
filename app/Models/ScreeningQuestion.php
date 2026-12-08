<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScreeningQuestion extends Model
{
    public const TYPES = [
        'yes_no' => 'Yes / No',
        'number' => 'Number (e.g. years of experience)',
        'choice' => 'Dropdown (you list the options)',
        'text' => 'Short answer',
    ];

    protected $fillable = [
        'job_posting_id', 'question', 'type', 'options', 'is_required', 'position',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'is_required' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }
}