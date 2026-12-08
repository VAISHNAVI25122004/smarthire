<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Interview extends Model
{
    use HasFactory;

    public const STATUSES = ['scheduled', 'completed', 'cancelled'];

    protected $fillable = [
        'application_id', 'round_name', 'scheduled_at',
        'mode', 'location', 'status', 'created_by', 'questions',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'questions' => 'array',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scorecards(): HasMany
    {
        return $this->hasMany(InterviewScorecard::class);
    }
}
