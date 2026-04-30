<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationAnswer extends Model
{
    protected $fillable = [
        'application_id',
        'question_id',
        'answer',
        'ai_score',
        'ai_feedback',
    ];

    protected function casts(): array
    {
        return [
            'ai_score' => 'integer',
        ];
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function question()
    {
        return $this->belongsTo(ScreeningQuestion::class, 'question_id');
    }

    public function screeningQuestion()
    {
        return $this->belongsTo(ScreeningQuestion::class, 'question_id');
    }
}
