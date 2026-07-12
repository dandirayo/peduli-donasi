<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_area(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_donatur_cannot_access_admin_area(): void
    {
        $donatur = $this->makeUser(2);

        $this->actingAs($donatur)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_cannot_access_public_not_admin_area(): void
    {
        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->get('/yayasan')
            ->assertForbidden();
    }

    public function test_yayasan_cannot_access_donatur_profile(): void
    {
        $yayasan = $this->makeUser(3);

        $this->actingAs($yayasan)
            ->get('/profile')
            ->assertForbidden();
    }

    private function makeUser(int $roleId): User
    {
        Role::firstOrCreate(['id' => 1], ['name' => 'Administrator']);
        Role::firstOrCreate(['id' => 2], ['name' => 'User']);
        Role::firstOrCreate(['id' => 3], ['name' => 'Staff Yayasan']);

        return User::factory()->create([
            'role_id' => $roleId,
        ]);
    }
}
