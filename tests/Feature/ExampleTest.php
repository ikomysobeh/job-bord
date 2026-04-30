<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_jobs_endpoint_returns_successful_response(): void
    {
        $response = $this->getJson('/api/jobs');
        $response->assertOk();
    }
}
