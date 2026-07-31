<?php

namespace Tests\Feature;

use App\Models\ApprovalYayasan;
use App\Models\Article;
use App\Models\Donation;
use App\Models\Faq;
use App\Models\KategoriDonasi;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuperAdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_dashboard_shows_stats_and_shortcuts(): void
    {
        $admin = $this->makeUser(1);
        $yayasanUser = $this->makeUser(3);
        $donatur = $this->makeUser(2);
        $yayasan = $this->makeYayasan($yayasanUser, 'Yayasan Dashboard Peduli');

        ApprovalYayasan::create([
            'user_id' => $yayasanUser->id,
            'name' => 'Yayasan Baru',
            'city' => 'Jakarta',
            'address' => 'Jalan Baru',
            'contact' => '081111111111',
            'bank_name' => 'Bank Peduli',
            'bank_number' => '123456789',
            'bank_owner' => 'Yayasan Baru',
            'description' => 'Pengajuan yayasan baru.',
            'donation_purposes' => 'Menerima donasi barang.',
            'status' => 'new',
        ]);

        Donation::create([
            'yayasan_id' => $yayasan->id,
            'user_id' => $donatur->id,
            'nama_pengirim' => 'Donatur Baik',
            'alamat_pengirim' => 'Jalan Donatur',
            'no_tlp_pengirim' => '081222222222',
            'tujuan_donasi' => 'Bantuan pendidikan',
            'kondisi_barang' => 'Layak pakai',
            'jumlah_barang' => 3,
            'deskripsi_barang' => 'Buku dan alat tulis.',
            'status' => 'Menunggu Pickup',
        ]);

        Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Dashboard',
            'description' => 'Konten dashboard admin.',
            'image' => 'images/noimage.png',
        ]);

        Faq::create([
            'title' => 'Apa itu Peduli Donasi?',
            'description' => 'Platform donasi barang.',
        ]);

        KategoriDonasi::create([
            'name' => 'Buku',
            'css_class_name_color' => 'bg-success',
            'css_class_name_icon' => 'fa-book',
        ]);

        $this->actingAs($admin)
            ->get(route('adminHome'))
            ->assertOk()
            ->assertSee('Dashboard Super Admin')
            ->assertSee('Pengajuan Baru')
            ->assertSee('Yayasan Aktif')
            ->assertSee('Donasi Barang')
            ->assertSee('Pengaturan Website')
            ->assertSee('Approval Yayasan')
            ->assertSee(route('adminHome') . '#approval-yayasan', false)
            ->assertSee(route('adminYayasanAccounts'), false)
            ->assertSee(route('adminDonationHome'), false)
            ->assertSee(route('adminArticleHome'), false)
            ->assertSee(route('adminFaqHome'), false)
            ->assertSee(route('adminKategoriDonasiHome'), false);
    }

    public function test_super_admin_can_open_donation_management_page(): void
    {
        $admin = $this->makeUser(1);
        $yayasanUser = $this->makeUser(3);
        $donatur = $this->makeUser(2);
        $yayasan = $this->makeYayasan($yayasanUser, 'Yayasan Tujuan Donasi');

        Donation::create([
            'yayasan_id' => $yayasan->id,
            'user_id' => $donatur->id,
            'nama_pengirim' => 'Dina Donatur',
            'alamat_pengirim' => 'Jalan Donatur',
            'no_tlp_pengirim' => '081222222222',
            'tujuan_donasi' => 'Bantuan kelas belajar',
            'kondisi_barang' => 'Layak pakai',
            'jumlah_barang' => 5,
            'deskripsi_barang' => 'Buku cerita dan alat tulis.',
            'status' => 'Menunggu Pickup',
        ]);

        $this->actingAs($admin)
            ->get(route('adminDonationHome'))
            ->assertOk()
            ->assertSee('Riwayat Donasi Barang')
            ->assertSee('Dina Donatur')
            ->assertSee('Yayasan Tujuan Donasi')
            ->assertSee('Menunggu Pickup');
    }

    public function test_super_admin_can_update_website_settings(): void
    {
        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->get(route('adminWebsiteSettings'))
            ->assertOk()
            ->assertSee('Pengaturan Website');

        $this->actingAs($admin)
            ->post(route('updateWebsiteSettings'), [
                'settings' => [
                    'hero_title' => 'Judul beranda dari dashboard',
                    'footer_text' => 'Footer bisa diganti dari dashboard.',
                ],
            ])
            ->assertRedirect(route('adminWebsiteSettings'));

        $this->assertDatabaseHas('site_settings', [
            'key' => 'hero_title',
            'value' => 'Judul beranda dari dashboard',
        ]);

        $this->actingAs($admin)
            ->get(route('welcome', ['preview' => 1]))
            ->assertOk()
            ->assertSee('Judul beranda dari dashboard');
    }

    public function test_super_admin_can_upload_website_media(): void
    {
        Storage::fake('public');

        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->get(route('adminWebsiteSettings'))
            ->assertOk()
            ->assertSee('Logo Website')
            ->assertSee('Gambar Hero Beranda');

        $this->actingAs($admin)
            ->post(route('updateWebsiteSettings'), [
                'settings' => [
                    'site_name' => 'Peduli Donasi Media',
                ],
                'media' => [
                    'logo_image' => $this->makePngUpload('logo.png'),
                    'hero_image' => $this->makePngUpload('hero.png'),
                ],
            ])
            ->assertRedirect(route('adminWebsiteSettings'));

        $logoPath = SiteSetting::where('key', 'logo_image')->value('value');
        $heroPath = SiteSetting::where('key', 'hero_image')->value('value');

        $this->assertStringStartsWith('images/site/', $logoPath);
        $this->assertStringStartsWith('images/site/', $heroPath);
        Storage::disk('public')->assertExists($logoPath);
        Storage::disk('public')->assertExists($heroPath);

        $this->actingAs($admin)
            ->get(route('welcome', ['preview' => 1]))
            ->assertOk()
            ->assertSee('Peduli Donasi Media');
    }

    public function test_super_admin_can_sync_and_update_yayasan_accounts(): void
    {
        $admin = $this->makeUser(1);
        $yayasanUser = $this->makeUser(3, [
            'name' => 'Yayasan 1',
            'email' => 'yayasan-lama@pedulidonasi.com',
        ]);
        $yayasan = $this->makeYayasan($yayasanUser, 'Yayasan Amanah Mandiri');

        $this->actingAs($admin)
            ->get(route('adminYayasanAccounts'))
            ->assertOk()
            ->assertSee('Akun Yayasan')
            ->assertSee('yayasan-lama@pedulidonasi.com');

        $this->actingAs($admin)
            ->post(route('syncYayasanAccounts'))
            ->assertRedirect(route('adminYayasanAccounts'));

        $this->assertSame('Yayasan Amanah Mandiri', $yayasanUser->fresh()->name);

        $this->actingAs($admin)
            ->post(route('updateYayasanAccount'), [
                'yayasan_id' => $yayasan->id,
                'user_id' => $yayasanUser->id,
                'name' => 'Admin Yayasan Amanah',
                'email' => 'amanah@pedulidonasi.com',
                'password' => 'rahasia',
                'password_confirmation' => 'rahasia',
            ])
            ->assertRedirect(route('adminYayasanAccounts'));

        $yayasanUser->refresh();

        $this->assertSame('Admin Yayasan Amanah', $yayasanUser->name);
        $this->assertSame('amanah@pedulidonasi.com', $yayasanUser->email);
        $this->assertTrue(Hash::check('rahasia', $yayasanUser->password));
    }

    private function makePngUpload(string $name): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'pd-upload-');
        file_put_contents(
            $path,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=')
        );

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function makeUser(int $roleId, array $overrides = []): User
    {
        Role::firstOrCreate(['id' => 1], ['name' => 'Administrator']);
        Role::firstOrCreate(['id' => 2], ['name' => 'User']);
        Role::firstOrCreate(['id' => 3], ['name' => 'Staff Yayasan']);

        return User::factory()->create(array_merge([
            'role_id' => $roleId,
        ], $overrides));
    }

    private function makeYayasan(User $user, string $name): Yayasan
    {
        return Yayasan::create([
            'user_id' => $user->id,
            'name' => $name,
            'city' => 'Jakarta',
            'address' => 'Jalan Yayasan',
            'contact' => '0811111111',
            'bank_name' => 'Bank Peduli',
            'bank_number' => '1234567890',
            'bank_owner' => $name,
            'description' => 'Deskripsi yayasan',
            'donation_purposes' => 'Membantu penerima manfaat',
        ]);
    }
}
