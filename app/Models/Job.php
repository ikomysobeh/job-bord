<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[ScopedBy([TenantScope::class])]
class Job extends Model
{
    protected $table = 'job_listings';

    protected $fillable = [
        'tenant_id',
        'title',
        'description',
        'location',
        'type',
        'experience_level',
        'salary_min',
        'salary_max',
        'category',
        'required_skills',
        'status',
        'deadline',
        'published_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'required_skills' => 'array',
            'deadline' => 'datetime',
            'published_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'tenant_id');
    }

    public function screeningQuestions()
    {
        return $this->hasMany(ScreeningQuestion::class, 'job_id');
    }

    public function autoRejectRules()
    {
        return $this->hasMany(AutoRejectRule::class, 'job_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $q) {
                $q->whereNull('deadline')->orWhere('deadline', '>=', now());
            });
    }
}
