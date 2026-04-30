<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreeningQuestion extends Model
{
    protected $fillable = [
        'job_id',
        'tenant_id',
        'question',
        'type',
        'options',
        'correct_answer',
        'ideal_answer',
        'weight',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'weight' => 'integer',
        ];
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function answers()
    {
        return $this->hasMany(ApplicationAnswer::class, 'question_id');
    }
}
