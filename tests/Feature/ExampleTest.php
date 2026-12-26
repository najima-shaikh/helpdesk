<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_https_proxy_requests_generate_https_page_and_asset_urls(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
        ])->get('/');

        $response->assertOk()
            ->assertSee('href="https://localhost:8000/css/app.css"', false)
            ->assertSee('href="https://localhost:8000/services"', false);
    }
}
