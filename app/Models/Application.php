<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'job_id',
        'candidate_id',
        'tenant_id',
        'status',
        'match_score',
        'match_breakdown',
        'resume_path',
        'applied_at',
        'ai_fit_score',
        'ai_strengths',
        'ai_concerns',
        'ai_recommendation',
        'ai_summary',
    ];

    protected function casts(): array
    {
        return [
            'match_breakdown' => 'array',
            'match_score'     => 'integer',
            'applied_at'      => 'datetime',
            'ai_strengths'    => 'array',
            'ai_concerns'     => 'array',
            'ai_fit_score'    => 'integer',
        ];
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function answers()
    {
        return $this->hasMany(ApplicationAnswer::class);
    }

    public function interviewRoom()
    {
        return $this->hasOne(InterviewRoom::class);
    }
}
