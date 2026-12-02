<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CandidateProfile extends Model
{
    protected $fillable = ['user_id', 'phone', 'headline', 'experience_years', 'skills'];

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