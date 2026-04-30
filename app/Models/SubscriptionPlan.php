<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'price_monthly',
        'price_yearly',
        'features',
        'stripe_monthly_price_id',
        'stripe_yearly_price_id',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price_monthly' => 'integer',
            'price_yearly' => 'integer',
        ];
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }

    public function getFeature(string $key, mixed $default = null): mixed
    {
        return $this->features[$key] ?? $default;
    }
}
