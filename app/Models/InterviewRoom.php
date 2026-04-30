<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewRoom extends Model
{
    protected $fillable = [
        'application_id',
        'tenant_id',
        'type',
        'status',
        'channel_name',
        'scheduled_at',
        'started_at',
        'ended_at',
        'notes',
        'ai_suggested_questions',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at'           => 'datetime',
            'started_at'             => 'datetime',
            'ended_at'               => 'datetime',
            'ai_suggested_questions' => 'array',
        ];
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function getCandidateIdAttribute(): int
    {
        return $this->application->candidate_id;
    }
}
