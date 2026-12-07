<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'website', 'description', 'status',
        'verification_document_path', 'verification_submitted_at', 'verified_until',
        'reviewed_by', 'reviewed_at', 'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'verification_submitted_at' => 'datetime',
            'verified_until' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function jobPostings(): HasMany
    {
        return $this->hasMany(JobPosting::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Approved and still within its verification period. */
    public function isApproved(): bool
    {
        return $this->status === 'approved'
            && ($this->verified_until === null || $this->verified_until->isFuture());
    }

    public function verificationExpired(): bool
    {
        return $this->status === 'approved'
            && $this->verified_until !== null
            && $this->verified_until->isPast();
    }
}