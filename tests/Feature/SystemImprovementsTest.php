<?php

namespace Tests\Feature;

use App\Models\ApprovalYayasan;
use App\Models\Article;
use App\Models\Donation;
use App\Models\KategoriDonasi;
use App\Models\KategoriDonasiYayasan;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemImprovementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_disapprove_yayasan_with_reason_and_user_is_notified(): void
    {
        $admin = $this->makeUser(1);
        $yayasanUser = $this->makeUser(3);

        $approval = ApprovalYayasan::create([
            'user_id' => $yayasanUser->id,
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

        $this->actingAs($admin)
            ->post(route('disapproveYayasan'), [
                'id' => $approval->id,
                'comment' => 'Dokumen akta pendirian tidak terbaca dengan jelas.',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => PeduliDonasiConstants::APPROVAL_YAYASAN_TOLAK_BERHASIL,
            ]);

        $this->assertDatabaseHas('approval_yayasan', [
            'id' => $approval->id,
            'status' => 'disapproved',
            'comment' => 'Dokumen akta pendirian tidak terbaca dengan jelas.',
        ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $yayasanUser->id,
            'title' => 'Pengajuan Yayasan Ditolak',
        ]);

        // Yayasan user can visit daftarYayasan page and see the rejection note
        $response = $this->actingAs($yayasanUser)->get(route('daftarYayasan'));
        $response->assertOk();
        $response->assertSee('Pengajuan Sebelumnya Ditolak');
        $response->assertSee('Dokumen akta pendirian tidak terbaca dengan jelas.');
    }

    public function test_yayasan_list_filters_by_category_and_search(): void
    {
        $this->seedDonationCategories();

        $user1 = $this->makeUser(3);
        $user2 = $this->makeUser(3);

        $yayasanFood = $this->makeYayasan($user1, 'Yayasan Pangan Nusantara');
        $yayasanClothes = $this->makeYayasan($user2, 'Yayasan Sandang Sejahtera');

        KategoriDonasiYayasan::create([
            'yayasan_id' => $yayasanFood->id,
            'kategori_donasi_id' => 1, // Makanan
        ]);

        KategoriDonasiYayasan::create([
            'yayasan_id' => $yayasanClothes->id,
            'kategori_donasi_id' => 2, // Pakaian
        ]);

        // Filter by Makanan category
        $response = $this->get(route('yayasanList', ['category' => 'Makanan']));
        $response->assertOk();
        $response->assertSee('Yayasan Pangan Nusantara');
        $response->assertDontSee('Yayasan Sandang Sejahtera');

        // Filter by search name
        $responseSearch = $this->get(route('yayasanList', ['search' => 'Sandang']));
        $responseSearch->assertOk();
        $responseSearch->assertSee('Yayasan Sandang Sejahtera');
        $responseSearch->assertDontSee('Yayasan Pangan Nusantara');
    }

    public function test_navbar_displays_unread_notifications_for_authenticated_user(): void
    {
        $donatur = $this->makeUser(2);

        Notification::create([
            'user_id' => $donatur->id,
            'title' => 'Donasi Telah Diterima',
            'detail' => 'Barang donasi pakaian telah diterima oleh yayasan.',
        ]);

        $response = $this->actingAs($donatur)->get(route('welcome'));
        $response->assertOk();
        $response->assertSee('Donasi Telah Diterima');
        $response->assertSee('Barang donasi pakaian telah diterima oleh yayasan.');
    }

    public function test_yayasan_can_confirm_incoming_donation_received(): void
    {
        $yayasanUser = $this->makeUser(3);
        $yayasan = $this->makeYayasan($yayasanUser, 'Yayasan Bahagia');
        $donatur = $this->makeUser(2);

        $donation = Donation::create([
            'user_id' => $donatur->id,
            'yayasan_id' => $yayasan->id,
            'nama_pengirim' => 'Donatur Dermawan',
            'alamat_pengirim' => 'Jl. Kebaikan No. 1',
            'no_tlp_pengirim' => '0812999999',
            'tujuan_donasi' => 'Bantuan Sosial',
            'kondisi_barang' => 'Baru',
            'jumlah_barang' => 5,
            'deskripsi_barang' => 'Seragam sekolah baru',
            'image1' => 'images/test.jpg',
            'nama_kurir' => 'Kurir Simulator',
            'resi_kurir' => 'SIMULATOR-12345',
            'status' => PeduliDonasiConstants::STATUS_PENGIRIMAN_SELESAI,
        ]);

        // AJAX indexDonatur provides detailed data
        $ajaxResponse = $this->actingAs($yayasanUser)
            ->getJson(route('indexDonatur', ['yayasanId' => $yayasan->id]));
        $ajaxResponse->assertOk();
        $ajaxResponse->assertJsonFragment([
            'nama_pengirim' => 'Donatur Dermawan',
            'resi' => 'SIMULATOR-12345',
        ]);

        // Confirm donation received
        $confirmResponse = $this->actingAs($yayasanUser)
            ->postJson(route('confirmDonationReceived'), [
                'donation_id' => $donation->id,
            ]);

        $confirmResponse->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Donasi berhasil dikonfirmasi selesai.',
            ]);

        $this->assertSame(PeduliDonasiConstants::DONASI_STATUS_SELESAI, $donation->fresh()->status);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $donatur->id,
            'title' => 'Donasi Barang Telah Diterima',
        ]);
    }

    public function test_article_show_aborts_404_when_article_not_found(): void
    {
        $response = $this->get(route('artikelDetail', ['id' => 999999]));
        $response->assertNotFound();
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

    private function makeYayasan(User $user, string $name = 'Yayasan Test'): Yayasan
    {
        return Yayasan::create([
            'user_id' => $user->id,
            'name' => $name,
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