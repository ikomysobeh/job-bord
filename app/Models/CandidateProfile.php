<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CandidateProfile extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'bio',
        'location',
        'experience_level',
        'skills',
        'phone',
        'resume_path',
        'expected_salary',
        'linkedin_url',
        'github_url',
        'portfolio_url',
        'ai_skills',
        'ai_experience_years',
        'ai_education',
        'ai_parsed_at',
    ];

    protected function casts(): array
    {
        return [
            'skills'         => 'array',
            'ai_skills'      => 'array',
            'ai_education'   => 'array',
            'ai_parsed_at'   => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function resumeUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->resume_path ? asset('storage/' . $this->resume_path) : null,
        );
    }

    protected $appends = ['resume_url'];
}
