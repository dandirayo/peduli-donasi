<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_check_route_does_not_require_database_content(): void
    {
        $this->get('/health')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'app' => config('app.name'),
            ]);
    }

    public function test_homepage_can_render_in_demo_mode(): void
    {
        config(['app.demo_mode' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Yayasan Rahmatan Lil-Alamin')
            ->assertSee('Mode demo hanya untuk menampilkan UI awal')
            ->assertSee('Perlengkapan Harian');
    }
}
