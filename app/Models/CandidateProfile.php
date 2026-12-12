<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'phone', 'headline', 'experience_years', 'skills',
        'college_name', 'branch', 'graduation_year', 'cgpa',
        'backlogs', 'twelfth_percentage', 'academic_gap_years', 'academic_verified_at',
        'academic_verified_by', 'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'cgpa' => 'decimal:2',
            'backlogs' => 'integer',
            'twelfth_percentage' => 'decimal:2',
            'academic_gap_years' => 'integer',
            'academic_verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    public function currentResume(): HasOne
    {
        return $this->hasOne(Resume::class)->where('is_current', true)->latestOfMany('uploaded_at');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
