<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_cannot_access_manager_dashboard(): void
    {
        $response = $this->getJson('/api/manager/dashboard');
        $response->assertUnauthorized();
    }

    public function test_public_jobs_listing_is_accessible(): void
    {
        $response = $this->getJson('/api/jobs');
        $response->assertOk();
    }
}
