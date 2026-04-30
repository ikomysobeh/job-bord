<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoRejectRule extends Model
{
    protected $fillable = [
        'job_id',
        'question_id',
        'condition',
        'value',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function question()
    {
        return $this->belongsTo(ScreeningQuestion::class, 'question_id');
    }
}
