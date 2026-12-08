<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillCorrection extends Model
{
    protected $fillable = [
        'resume_id', 'user_id', 'actor_role', 'skill', 'action', 'reason',
    ];
}