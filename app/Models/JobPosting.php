<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'created_by', 'title', 'description',
        'location', 'employment_type', 'status', 'published_at',
        'eligible_batch_year', 'min_cgpa', 'eligible_branch', 'application_deadline',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'eligible_batch_year' => 'integer',
            'min_cgpa' => 'decimal:2',
            'application_deadline' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeInLocation(Builder $query, ?string $location): Builder
    {
        return $query->when($location, fn (Builder $q) => $q->where('location', $location));
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when($type, fn (Builder $q) => $q->where('employment_type', $type));
    }

    /**
     * Returns the reason a candidate is not eligible for this drive, or null if they are eligible.
     * A null batch year, branch, or CGPA means that rule does not apply.
     */
    public function eligibilityProblem(CandidateProfile $profile): ?string
    {
        if ($this->eligible_batch_year !== null
            && (int) $profile->graduation_year !== (int) $this->eligible_batch_year) {
            return "This drive is only open to the {$this->eligible_batch_year} batch.";
        }

        if ($this->eligible_branch !== null
            && strcasecmp((string) $profile->branch, $this->eligible_branch) !== 0) {
            return "This drive is only open to {$this->eligible_branch} students.";
        }

        if ($this->min_cgpa !== null
            && ($profile->cgpa === null || (float) $profile->cgpa < (float) $this->min_cgpa)) {
            return "This drive requires a minimum CGPA of {$this->min_cgpa}.";
        }

        return null;
    }
}
