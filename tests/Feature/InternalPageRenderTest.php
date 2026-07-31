<?php

namespace Tests\Feature;

use App\Models\ActivityYayasan;
use App\Models\ApprovalYayasan;
use App\Models\ProgramYayasan;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternalPageRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_donatur_profile_page_renders(): void
    {
        $donatur = $this->makeUser(2);

        $this->actingAs($donatur)
            ->get(route('profileDonatur'))
            ->assertOk()
            ->assertSee('Histori Donasi');
    }

    public function test_yayasan_profile_page_renders(): void
    {
        $yayasanUser = $this->makeUser(3);
        $yayasan = $this->makeYayasan($yayasanUser);

        ProgramYayasan::create([
            'yayasan_id' => $yayasan->id,
            'title' => 'Program Bantuan Pendidikan',
            'description' => 'Dukungan buku dan alat tulis.',
            'image' => 'images/program/Baju Bekas 3.jpg',
        ]);
        ActivityYayasan::create([
            'yayasan_id' => $yayasan->id,
            'title' => 'Distribusi Donasi',
            'description' => 'Kegiatan distribusi donasi barang.',
            'image' => 'images/activity/FB0yrG9aA0ixISYLhLCa3SJ4CM8t4nUJv9i7g3S3.jpg',
        ]);

        $this->actingAs($yayasanUser)
            ->get(route('profileYayasan'))
            ->assertOk()
            ->assertSee('Dashboard Yayasan')
            ->assertSee('Lihat Halaman Publik')
            ->assertSee('Program Yayasan')
            ->assertSee('Donasi Masuk');

        $this->get(route('yayasanDetail', ['id' => $yayasan->id]))
            ->assertOk()
            ->assertSee('Yayasan Terverifikasi')
            ->assertSee('Program Bantuan Pendidikan')
            ->assertSee('Tujuan Donasi');

        $donatur = $this->makeUser(2);
        $this->actingAs($donatur)
            ->get(route('yayasanDetail', ['id' => $yayasan->id]))
            ->assertOk()
            ->assertSee('data-bs-target="#exampleModalCenter"', false)
            ->assertSee('id="submitDonationButton"', false);
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->makeUser(1);
        $yayasanUser = $this->makeUser(3);

        $approval = ApprovalYayasan::create([
            'user_id' => $yayasanUser->id,
            'name' => 'Yayasan Harapan Baru',
            'city' => 'Jakarta',
            'address' => 'Jalan Harapan 1',
            'contact' => '081234567890',
            'bank_name' => 'Bank Peduli',
            'bank_number' => '1234567890',
            'bank_owner' => 'Yayasan Harapan Baru',
            'description' => 'Yayasan yang membantu kebutuhan pendidikan dan harian.',
            'donation_purposes' => 'Mengumpulkan barang layak pakai untuk penerima manfaat.',
            'logo' => 'logo/yayasan.jpg',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->get(route('adminHome'))
            ->assertOk()
            ->assertSee('Approval Yayasan')
            ->assertSee(route('adminDonationHome'), false);

        $this->actingAs($admin)
            ->get(route('adminArticleHome'))
            ->assertOk()
            ->assertSee('Manajemen Artikel');

        $this->actingAs($admin)
            ->get(route('adminViewYayasan', ['id' => $approval->id]))
            ->assertOk()
            ->assertSee('Detail Approval Yayasan')
            ->assertSee('Yayasan Harapan Baru');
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

    private function makeYayasan(User $user): Yayasan
    {
        return Yayasan::create([
            'user_id' => $user->id,
            'name' => 'Yayasan ' . $user->id,
            'city' => 'Jakarta',
            'address' => 'Jalan Yayasan',
            'contact' => '0811111111',
            'bank_name' => 'Bank Peduli',
            'bank_number' => '1234567890',
            'bank_owner' => 'Yayasan Peduli',
            'description' => 'Deskripsi yayasan',
            'donation_purposes' => 'Membantu penerima manfaat',
        ]);
    }
}
