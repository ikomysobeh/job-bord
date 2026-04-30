<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\ApplicationAnswer;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\Job;
use App\Models\ScreeningQuestion;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $proPlan = SubscriptionPlan::where('name', 'Pro')->first();

        // Create 2 test companies with managers
        $companies = [];
        $managers = [];

        foreach (['TechCorp Inc.', 'StartupXYZ'] as $i => $companyName) {
            $company = Company::firstOrCreate(
                ['name' => $companyName],
                [
                    'slug' => Str::slug($companyName),
                    'website' => 'https://' . Str::slug($companyName) . '.com',
                    'description' => "We are $companyName, a leading tech company.",
                    'industry' => 'Technology',
                    'status' => 'active',
                ]
            );
            $companies[] = $company;

            Subscription::firstOrCreate(
                ['company_id' => $company->id],
                [
                    'plan_id' => $proPlan->id,
                    'status' => 'active',
                    'billing_cycle' => 'monthly',
                    'starts_at' => now(),
                    'ends_at' => now()->addMonth(),
                ]
            );

            $manager = User::firstOrCreate(
                ['email' => 'manager' . ($i + 1) . '@hireflow.com'],
                [
                    'name' => "Manager $companyName",
                    'password' => Hash::make('password'),
                    'account_type' => 'manager',
                    'company_id' => $company->id,
                    'email_verified_at' => now(),
                ]
            );
            $manager->assignRole('manager');
            $managers[] = $manager;
        }

        // Create 5 candidate users
        $candidates = [];
        for ($i = 1; $i <= 5; $i++) {
            $candidate = User::firstOrCreate(
                ['email' => "candidate{$i}@hireflow.com"],
                [
                    'name' => "Test Candidate $i",
                    'password' => Hash::make('password'),
                    'account_type' => 'candidate',
                    'email_verified_at' => now(),
                ]
            );
            $candidate->assignRole('candidate');

            CandidateProfile::firstOrCreate(
                ['user_id' => $candidate->id],
                [
                    'title' => 'Software Engineer',
                    'location' => 'New York, USA',
                    'experience_level' => 'mid',
                    'skills' => ['PHP', 'Laravel', 'Vue.js'],
                    'phone' => '+1234567890',
                ]
            );

            $candidates[] = $candidate;
        }

        // Create 3 published jobs with screening questions
        $jobsData = [
            [
                'company' => $companies[0],
                'title' => 'Senior Laravel Developer',
                'category' => 'Engineering',
                'type' => 'full_time',
                'experience_level' => 'senior',
            ],
            [
                'company' => $companies[0],
                'title' => 'Vue.js Frontend Engineer',
                'category' => 'Engineering',
                'type' => 'full_time',
                'experience_level' => 'mid',
            ],
            [
                'company' => $companies[1],
                'title' => 'Product Manager',
                'category' => 'Product',
                'type' => 'full_time',
                'experience_level' => 'senior',
            ],
        ];

        foreach ($jobsData as $jobData) {
            $company = $jobData['company'];

            $job = Job::withoutGlobalScopes()->firstOrCreate(
                ['title' => $jobData['title'], 'tenant_id' => $company->id],
                [
                    'tenant_id' => $company->id,
                    'title' => $jobData['title'],
                    'description' => "We are looking for a talented {$jobData['title']} to join our team.",
                    'location' => 'Remote',
                    'type' => $jobData['type'],
                    'experience_level' => $jobData['experience_level'],
                    'salary_min' => 60000,
                    'salary_max' => 120000,
                    'category' => $jobData['category'],
                    'required_skills' => ['PHP', 'Laravel', 'MySQL'],
                    'status' => 'published',
                    'deadline' => now()->addDays(30),
                    'published_at' => now(),
                ]
            );

            // Add screening questions
            $q1 = ScreeningQuestion::firstOrCreate(
                ['job_id' => $job->id, 'question' => 'How many years of experience do you have?'],
                [
                    'job_id' => $job->id,
                    'tenant_id' => $company->id,
                    'question' => 'How many years of experience do you have?',
                    'type' => 'multiple_choice',
                    'options' => ['0-1 years', '1-3 years', '3-5 years', '5+ years'],
                    'correct_answer' => '3-5 years',
                    'weight' => 30,
                ]
            );

            $q2 = ScreeningQuestion::firstOrCreate(
                ['job_id' => $job->id, 'question' => 'Are you available to start immediately?'],
                [
                    'job_id' => $job->id,
                    'tenant_id' => $company->id,
                    'question' => 'Are you available to start immediately?',
                    'type' => 'yes_no',
                    'correct_answer' => 'yes',
                    'weight' => 20,
                ]
            );

            ScreeningQuestion::firstOrCreate(
                ['job_id' => $job->id, 'question' => 'Why do you want this role?'],
                [
                    'job_id' => $job->id,
                    'tenant_id' => $company->id,
                    'question' => 'Why do you want this role?',
                    'type' => 'open_text',
                    'weight' => 0,
                ]
            );

            // Create sample applications
            foreach (array_slice($candidates, 0, 2) as $candidate) {
                $existing = Application::withoutGlobalScopes()
                    ->where('job_id', $job->id)
                    ->where('candidate_id', $candidate->id)
                    ->first();

                if (!$existing) {
                    $application = Application::create([
                        'job_id' => $job->id,
                        'candidate_id' => $candidate->id,
                        'tenant_id' => $company->id,
                        'status' => 'pending',
                        'match_score' => rand(50, 95),
                        'match_breakdown' => ['strong' => ['Experience'], 'weak' => ['Availability']],
                        'applied_at' => now(),
                    ]);

                    ApplicationAnswer::create([
                        'application_id' => $application->id,
                        'question_id' => $q1->id,
                        'answer' => '3-5 years',
                    ]);

                    ApplicationAnswer::create([
                        'application_id' => $application->id,
                        'question_id' => $q2->id,
                        'answer' => 'yes',
                    ]);
                }
            }
        }
    }
}
