<?php

namespace Tests\Feature;

use App\Models\ApprovalYayasan;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FixVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_authorization()
    {
        \ = User::factory()->create(['role_id' => 2]);
        \ = User::factory()->create(['role_id' => 2]);

        \ = Notification::create([
            'user_id' => \->id,
            'title' => 'Test',
            'detail' => 'Test Detail'
        ]);

        \->actingAs(\)
            ->post(route('notifications.read', ['id' => \->id]))
            ->assertStatus(403);
            
        \->actingAs(\)
            ->post(route('notifications.read', ['id' => \->id]))
            ->assertRedirect();
    }
    
    public function test_approval_double_submit_fails()
    {
        Role::firstOrCreate(['id' => 1], ['name' => 'Administrator']);
        Role::firstOrCreate(['id' => 3], ['name' => 'Staff Yayasan']);
        
        \ = User::factory()->create(['role_id' => 1]);
        \ = User::factory()->create(['role_id' => 3]);
        
        \ = ApprovalYayasan::create([
            'user_id' => \->id,
            'name' => 'Yayasan Peduli Anak',
            'city' => 'Surabaya',
            'address' => 'Jl. Pahlawan No. 10',
            'contact' => '081234567899',
            'bank_name' => 'BCA',
            'bank_number' => '987654321',
            'bank_owner' => 'Yayasan Peduli Anak',
            'description' => 'Membantu anak-anak jalanan',
            'donation_purposes' => 'Pemberdayaan anak',
            'status' => 'new',
        ]);
        
        // Create a fake yayasan existing
        Yayasan::create([
            'user_id' => \->id,
            'name' => 'Yayasan Peduli Anak',
            'city' => 'Surabaya',
            'address' => 'Jl. Pahlawan No. 10',
            'contact' => '081234567899',
            'bank_name' => 'BCA',
            'bank_number' => '987654321',
            'bank_owner' => 'Yayasan Peduli Anak',
            'description' => 'Membantu anak-anak jalanan',
            'donation_purposes' => 'Pemberdayaan anak',
        ]);
        
        \->actingAs(\)
            ->post(route('approveYayasan'), ['id' => \->id])
            ->assertJson(['success' => false, 'message' => \App\Utils\PeduliDonasiConstants::YAYASAN_DAFTAR_GAGAL_EXIST]);
    }
}
