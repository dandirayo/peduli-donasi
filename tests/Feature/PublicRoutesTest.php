<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @dataProvider publicRoutes
     */
    public function test_public_routes_can_be_opened_by_guests(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public function publicRoutes(): array
    {
        return [
            'beranda' => ['/'],
            'faq' => ['/faq'],
            'daftar yayasan' => ['/yayasan'],
            'artikel' => ['/artikel'],
            'forum' => ['/forum'],
            'login' => ['/login'],
            'register' => ['/register'],
        ];
    }
}
