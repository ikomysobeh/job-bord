<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic',
                'price_monthly' => 29,
                'price_yearly' => 290,
                'features' => [
                    'max_active_jobs' => 5,
                    'max_applications_per_job' => 50,
                    'can_video_interview' => false,
                    'can_auto_reject' => false,
                    'can_see_analytics' => false,
                    'can_branded_page' => false,
                    'can_scheduled_interview' => false,
                    'can_instant_interview' => false,
                ],
            ],
            [
                'name' => 'Pro',
                'price_monthly' => 89,
                'price_yearly' => 890,
                'features' => [
                    'max_active_jobs' => 25,
                    'max_applications_per_job' => 500,
                    'can_video_interview' => true,
                    'can_auto_reject' => true,
                    'can_see_analytics' => true,
                    'can_branded_page' => true,
                    'can_scheduled_interview' => true,
                    'can_instant_interview' => false,
                ],
            ],
            [
                'name' => 'Enterprise',
                'price_monthly' => 249,
                'price_yearly' => 2490,
                'features' => [
                    'max_active_jobs' => -1,
                    'max_applications_per_job' => -1,
                    'can_video_interview' => true,
                    'can_auto_reject' => true,
                    'can_see_analytics' => true,
                    'can_branded_page' => true,
                    'can_scheduled_interview' => true,
                    'can_instant_interview' => true,
                ],
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::firstOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
