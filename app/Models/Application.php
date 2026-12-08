<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    protected $fillable = [
        'job_posting_id', 'candidate_profile_id', 'resume_id', 'status', 'applied_at',
        'eligibility_snapshot', 'screening_answers',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
            'eligibility_snapshot' => 'array',
            'screening_answers' => 'array',
        ];
    }

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function recruitmentStage(): BelongsTo
    {
        return $this->belongsTo(RecruitmentStage::class);
    }

    public function candidateProfile(): BelongsTo
    {
        return $this->belongsTo(CandidateProfile::class);
    }

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class)->orderBy('scheduled_at');
    }

    public function offer(): HasOne
    {
        return $this->hasOne(Offer::class);
    }
}
