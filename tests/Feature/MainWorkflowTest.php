<?php

namespace Tests\Feature;

use App\Models\ApprovalYayasan;
use App\Models\Article;
use App\Models\Donation;
use App\Models\KategoriDonasi;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MainWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_yayasan_user_can_submit_registration_request(): void
    {
        Storage::fake('public');

        $yayasanUser = $this->makeUser(3);

        $this->actingAs($yayasanUser)
            ->post(route('storeDaftarYayasan'), [
                'name' => 'Yayasan Harapan Baru',
                'city' => 'Jakarta',
                'address' => 'Jalan Harapan 1',
                'contact' => '081234567890',
                'bank_name' => 'Bank Peduli',
                'bank_number' => '1234567890',
                'bank_owner' => 'Yayasan Harapan Baru',
                'description' => 'Yayasan yang membantu kebutuhan pendidikan dan harian.',
                'donation_purposes' => 'Mengumpulkan barang layak pakai untuk penerima manfaat.',
                'category_food' => 1,
                'logo' => UploadedFile::fake()->create('logo.jpg', 100, 'image/jpeg'),
                'yayasan_documents' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('daftarYayasan'));

        $this->assertDatabaseHas('approval_yayasan', [
            'user_id' => $yayasanUser->id,
            'name' => 'Yayasan Harapan Baru',
            'status' => 'new',
            'category_food' => 1,
        ]);
    }

    public function test_admin_can_approve_yayasan_registration(): void
    {
        $this->seedDonationCategories();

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
            'category_food' => 1,
            'category_stationary' => 1,
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->post(route('approveYayasan'), [
                'id' => $approval->id,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => PeduliDonasiConstants::APPROVAL_YAYASAN_BERHASIL,
            ]);

        $this->assertDatabaseHas('approval_yayasan', [
            'id' => $approval->id,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('yayasan', [
            'user_id' => $yayasanUser->id,
            'name' => 'Yayasan Harapan Baru',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $yayasanUser->id,
            'title' => 'Registrasi Yayasan Anda Telah Disetujui',
        ]);
    }

    public function test_admin_can_create_article(): void
    {
        Storage::fake('public');

        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->post(route('adminStoreArikel'), [
                'title' => 'Cara Memilih Barang Donasi',
                'description' => 'Panduan singkat memilih barang donasi yang masih layak dan bermanfaat.',
                'image' => UploadedFile::fake()->create('artikel.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('adminArticleHome'));

        $this->assertDatabaseHas('articles', [
            'user_id' => $admin->id,
            'title' => 'Cara Memilih Barang Donasi',
        ]);
        $this->assertSame(1, Article::count());
    }

    public function test_donation_flow_creates_resi_and_updates_status(): void
    {
        Storage::fake('public');
        Http::fake([
            '*' => Http::response([
                'data' => [
                    'resi' => 'RS123456',
                    'status' => PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_PICKUP,
                ],
            ], 200),
        ]);

        $donatur = $this->makeUser(2);
        $yayasanUser = $this->makeUser(3);
        $yayasan = $this->makeYayasan($yayasanUser);

        $this->actingAs($donatur)
            ->post(route('donateYayasan'), [
                'yayasan_id' => $yayasan->id,
                'nama_pengirim' => 'Budi',
                'alamat_pengirim' => 'Jalan Donatur',
                'no_tlp_pengirim' => '08123456789',
                'tujuan_donasi' => 'Pendidikan',
                'kondisi_barang' => 'Baik',
                'jumlah_barang' => 2,
                'deskripsi_barang' => 'Buku bacaan dan alat tulis',
                'image1' => UploadedFile::fake()->create('barang.jpg', 100, 'image/jpeg'),
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => PeduliDonasiConstants::DONASI_BERHASIL,
            ]);

        $donation = Donation::firstOrFail();
        $this->assertSame('RS123456', $donation->resi_kurir);
        $this->assertSame(PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_PICKUP, $donation->status);

        $this->actingAs($donatur)
            ->post(route('donasiUpdateStatus'), [
                'donation_id' => $donation->id,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => PeduliDonasiConstants::DONASI_STATUS_UPDATE_BERHASIL,
            ]);

        $this->assertSame(
            PeduliDonasiConstants::DONASI_STATUS_SEDANG_DALAM_PENGIRIMAN,
            $donation->fresh()->status
        );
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

    private function seedDonationCategories(): void
    {
        KategoriDonasi::firstOrCreate(['id' => 1], [
            'name' => 'Makanan',
            'css_class_name_icon' => 'fa-bowl-food',
        ]);
        KategoriDonasi::firstOrCreate(['id' => 2], [
            'name' => 'Pakaian',
            'css_class_name_icon' => 'fa-shirt',
        ]);
        KategoriDonasi::firstOrCreate(['id' => 3], [
            'name' => 'Alat Tulis',
            'css_class_name_icon' => 'fa-pencil',
        ]);
    }
}
