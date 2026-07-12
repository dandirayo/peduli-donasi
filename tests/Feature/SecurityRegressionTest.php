<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\ProgramYayasan;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use App\Utils\PeduliDonasiConstants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_change_password_requires_current_password(): void
    {
        $donatur = $this->makeUser(2, [
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($donatur)
            ->post(route('changePassword'), [
                'password' => 'password-salah',
                'new_password' => 'password-baru',
                'new_password_confirmation' => 'password-baru',
            ])
            ->assertOk()
            ->assertJson([
                'success' => false,
                'message' => PeduliDonasiConstants::PASSWORD_LAMA_SALAH,
            ]);

        $this->assertTrue(Hash::check('password-lama', $donatur->fresh()->password));

        $this->actingAs($donatur)
            ->post(route('changePassword'), [
                'password' => 'password-lama',
                'new_password' => 'password-baru',
                'new_password_confirmation' => 'password-baru',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => PeduliDonasiConstants::PASSWORD_BERHASIL_DIUBAH,
            ]);

        $this->assertTrue(Hash::check('password-baru', $donatur->fresh()->password));
    }

    public function test_yayasan_cannot_update_program_owned_by_another_yayasan(): void
    {
        $owner = $this->makeUser(3);
        $attacker = $this->makeUser(3);
        $ownedYayasan = $this->makeYayasan($owner);
        $attackerYayasan = $this->makeYayasan($attacker);

        $program = ProgramYayasan::create([
            'yayasan_id' => $ownedYayasan->id,
            'title' => 'Program Asli',
            'description' => 'Deskripsi asli',
            'image' => 'images/program/asli.jpg',
        ]);

        $this->actingAs($attacker)
            ->post(route('updateProgramYayasan'), [
                'id' => $program->id,
                'yayasan_id' => $ownedYayasan->id,
                'title' => 'Program Diubah',
                'description' => 'Deskripsi diubah',
            ])
            ->assertOk()
            ->assertJson([
                'success' => false,
            ]);

        $this->assertSame('Program Asli', $program->fresh()->title);
        $this->assertSame($attacker->id, $attackerYayasan->user_id);
    }

    public function test_donation_status_update_is_saved(): void
    {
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
            'deskripsi_barang' => 'Baju layak pakai',
            'status' => PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_PICKUP,
        ]);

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

    public function test_donation_is_recorded_with_courier_pending_when_courier_api_fails(): void
    {
        Storage::fake('public');
        Http::fake(function () {
            throw new ConnectionException('simulator down');
        });

        $donatur = $this->makeUser(2);
        $yayasanUser = $this->makeUser(3);
        $yayasan = $this->makeYayasan($yayasanUser);

        $this->actingAs($donatur)
            ->post(route('donateYayasan'), [
                'yayasan_id' => $yayasan->id,
                'nama_pengirim' => 'Budi',
                'alamat_pengirim' => 'Jalan Donatur',
                'no_tlp_pengirim' => '08123456789',
                'tujuan_donasi' => 'Bantuan',
                'kondisi_barang' => 'Baik',
                'jumlah_barang' => 1,
                'deskripsi_barang' => 'Baju layak pakai',
                'image1' => UploadedFile::fake()->create('barang.jpg', 100, 'image/jpeg'),
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => PeduliDonasiConstants::DONASI_BERHASIL_KURIR_PENDING,
            ]);

        $this->assertDatabaseHas('donations', [
            'user_id' => $donatur->id,
            'yayasan_id' => $yayasan->id,
            'status' => PeduliDonasiConstants::DONASI_STATUS_KURIR_PENDING,
        ]);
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
