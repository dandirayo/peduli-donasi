<?php

namespace Tests\Feature;

use App\Jobs\SyncDonationShipmentStatus;
use App\Models\Donation;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DonationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_modern_public_sections(): void
    {
        $yayasanUser = $this->makeUser(3);
        $this->makeYayasan($yayasanUser);

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Donasi barang, dampak nyata')
            ->assertSee('Cara kerja')
            ->assertSee('Kebutuhan mendesak')
            ->assertSee('Kategori barang')
            ->assertSee('FAQ');
    }

    public function test_sync_shipments_command_dispatches_queue_jobs(): void
    {
        Queue::fake();

        $donatur = $this->makeUser(2);
        $yayasanUser = $this->makeUser(3);
        $yayasan = $this->makeYayasan($yayasanUser);

        Donation::create([
            'yayasan_id' => $yayasan->id,
            'user_id' => $donatur->id,
            'nama_pengirim' => 'Budi',
            'alamat_pengirim' => 'Jalan Donatur',
            'no_tlp_pengirim' => '08123456789',
            'tujuan_donasi' => 'Bantuan',
            'kondisi_barang' => 'Baik',
            'jumlah_barang' => 1,
            'deskripsi_barang' => 'Buku bacaan',
            'nama_kurir' => 'Kurir Simulator',
            'resi_kurir' => 'RS123',
            'status' => PeduliDonasiConstants::DONASI_STATUS_SEDANG_DALAM_PENGIRIMAN,
        ]);

        $this->artisan('donations:sync-shipments')->assertExitCode(0);

        Queue::assertPushed(SyncDonationShipmentStatus::class);
    }

    public function test_donatur_profile_syncs_completed_courier_status(): void
    {
        Http::fake([
            '*' => Http::response([
                'data' => [
                    'status' => PeduliDonasiConstants::STATUS_PENGIRIMAN_SELESAI,
                ],
            ], 200),
        ]);

        $donatur = $this->makeUser(2);
        $yayasanUser = $this->makeUser(3);
        $yayasan = $this->makeYayasan($yayasanUser);

        $donation = Donation::create([
            'yayasan_id' => $yayasan->id,
            'user_id' => $donatur->id,
            'nama_pengirim' => 'Budi',
            'alamat_pengirim' => 'Jalan Donatur',
            'no_tlp_pengirim' => '08123456789',
            'tujuan_donasi' => 'Bantuan',
            'kondisi_barang' => 'Baik',
            'jumlah_barang' => 1,
            'deskripsi_barang' => 'Buku bacaan',
            'nama_kurir' => 'Kurir Simulator',
            'resi_kurir' => 'RS123',
            'status' => PeduliDonasiConstants::DONASI_STATUS_SEDANG_DALAM_PENGIRIMAN,
        ]);

        $this->actingAs($donatur)
            ->get(route('profileDonatur'))
            ->assertOk();

        $this->assertSame(
            PeduliDonasiConstants::DONASI_STATUS_SELESAI,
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
}
