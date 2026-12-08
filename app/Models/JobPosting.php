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
        'eligible_branches', 'max_backlogs', 'min_twelfth_percentage', 'max_academic_gap_years', 
        'required_skills', 'package_lpa', 'selection_process', 'benefits',  'min_experience_years',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'eligible_batch_year' => 'integer',
            'min_cgpa' => 'decimal:2',
            'application_deadline' => 'datetime',
            'eligible_branches' => 'array',
            'max_backlogs' => 'integer',
            'min_twelfth_percentage' => 'decimal:2',
            'max_academic_gap_years' => 'integer',
            'required_skills' => 'array',
            'package_lpa' => 'decimal:2',
            'min_experience_years' => 'decimal:1',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (JobPosting $jobPosting) {
            $jobPosting->createDefaultStages();
        });
    }

    public function createDefaultStages(): void
    {
        if ($this->stages()->exists()) {
            return;
        }

        foreach (['Under review', 'Shortlisted', 'Assessment', 'Interview', 'Selected'] as $index => $name) {
            $this->stages()->create(['name' => $name, 'position' => $index + 1]);
        }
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

    public function stages(): HasMany
    {
        return $this->hasMany(RecruitmentStage::class)->orderBy('position');
    }

    public function screeningQuestions(): HasMany
    {
        return $this->hasMany(ScreeningQuestion::class)->orderBy('position')->orderBy('id');
    }

    public function interviewQuestions(): HasMany
    {
        return $this->hasMany(InterviewQuestion::class)->orderBy('position')->orderBy('id');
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
     * Branches this drive accepts. Uses the multi-branch list when set,
     * otherwise the older single branch. An empty list means no branch rule.
     */
    public function allowedBranches(): array
    {
        if (! empty($this->eligible_branches)) {
            return $this->eligible_branches;
        }

        return $this->eligible_branch !== null ? [$this->eligible_branch] : [];
    }

    /**
     * Every reason a candidate is not eligible for this drive. Empty when they are eligible.
     *
     * @return list<string>
     */
    public function eligibilityProblems(CandidateProfile $profile): array
    {
        $problems = [];

        if ($this->eligible_batch_year !== null
            && (int) $profile->graduation_year !== (int) $this->eligible_batch_year) {
            $problems[] = "This drive is only open to the {$this->eligible_batch_year} batch.";
        }

        $branches = $this->allowedBranches();
        if ($branches !== [] && ! collect($branches)->contains(
            fn (string $branch) => strcasecmp((string) $profile->branch, $branch) === 0
        )) {
            $problems[] = 'This drive is only open to '.implode(', ', $branches).' students.';
        }

        if ($this->min_cgpa !== null
            && ($profile->cgpa === null || (float) $profile->cgpa < (float) $this->min_cgpa)) {
            $problems[] = "This drive requires a minimum CGPA of {$this->min_cgpa}.";
        }

        if ($this->min_twelfth_percentage !== null
            && ($profile->twelfth_percentage === null
                || (float) $profile->twelfth_percentage < (float) $this->min_twelfth_percentage)) {
            $problems[] = "This drive requires at least {$this->min_twelfth_percentage}% in 12th standard.";
        }

        if ($this->max_backlogs !== null && (int) $profile->backlogs > $this->max_backlogs) {
            $problems[] = "This drive allows at most {$this->max_backlogs} active backlog(s).";
        }

        if ($this->max_academic_gap_years !== null
            && (int) $profile->academic_gap_years > $this->max_academic_gap_years) {
            $problems[] = "This drive allows an academic gap of at most {$this->max_academic_gap_years} year(s).";
        }
        if ($this->min_experience_years !== null
            && ($profile->experience_years === null
                || (float) $profile->experience_years < (float) $this->min_experience_years)) {
            $problems[] = "This drive requires at least {$this->min_experience_years} year(s) of experience.";
        }

        return $problems;
    }

    /**
     * The first reason a candidate is not eligible, or null when they are eligible.
     */
    public function eligibilityProblem(CandidateProfile $profile): ?string
    {
        return $this->eligibilityProblems($profile)[0] ?? null;
    }

    /**
     * Copy of the candidate's details and this drive's rules, saved with the application.
     */
    public function eligibilitySnapshot(CandidateProfile $profile): array
    {
        return [
            'captured_at' => now()->toIso8601String(),
            'candidate' => [
                'graduation_year' => $profile->graduation_year,
                'branch' => $profile->branch,
                'cgpa' => $profile->cgpa,
                'twelfth_percentage' => $profile->twelfth_percentage,
                'backlogs' => $profile->backlogs,
                'academic_gap_years' => $profile->academic_gap_years,
            ],
            'rules' => [
                'batch_year' => $this->eligible_batch_year,
                'branches' => $this->allowedBranches(),
                'min_cgpa' => $this->min_cgpa,
                'min_twelfth_percentage' => $this->min_twelfth_percentage,
                'max_backlogs' => $this->max_backlogs,
                'max_academic_gap_years' => $this->max_academic_gap_years,
            ],
        ];
    }
}
