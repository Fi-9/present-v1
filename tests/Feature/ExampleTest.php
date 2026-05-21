<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_redirects_to_the_mobile_gateway(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/app');
    }

    public function test_the_mobile_gateway_returns_a_successful_response(): void
    {
        $response = $this->get('/app');

        $response->assertStatus(200);
    }

    public function test_the_student_dashboard_returns_a_successful_response(): void
    {
        $response = $this->get('/app/student');

        $response->assertStatus(200);
    }

    public function test_the_admin_dashboard_returns_a_successful_response(): void
    {
        $response = $this->get('/admin');

        $response->assertStatus(200);
    }
}
