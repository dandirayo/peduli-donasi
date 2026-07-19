<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Faq;
use App\Models\KategoriDonasi;
use App\Models\KategoriDonasiYayasan;
use App\Models\Role;
use App\Models\User;
use App\Models\Yayasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_and_delete_article(): void
    {
        Storage::fake('public');

        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->get(route('adminArticleNew'))
            ->assertOk()
            ->assertSee('Tambah Artikel');

        $this->actingAs($admin)
            ->post(route('adminStoreArikel'), [
                'title' => 'Artikel Awal',
                'description' => 'Isi artikel awal yang membahas donasi barang.',
                'image' => UploadedFile::fake()->create('artikel.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('adminArticleHome'));

        $article = Article::firstOrFail();

        $this->actingAs($admin)
            ->get(route('adminArticleDetail', ['id' => $article->id]))
            ->assertOk()
            ->assertSee('Edit Artikel')
            ->assertSee('Artikel Awal');

        $this->actingAs($admin)
            ->post(route('adminUpdateArticle'), [
                'id' => $article->id,
                'title' => 'Artikel Setelah Edit',
                'description' => 'Isi artikel sudah diperbarui dari dashboard admin.',
                'image' => UploadedFile::fake()->create('artikel-baru.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('adminArticleDetail', ['id' => $article->id]));

        $article->refresh();
        $this->assertSame('Artikel Setelah Edit', $article->title);
        $this->assertSame('Isi artikel sudah diperbarui dari dashboard admin.', $article->description);

        $this->actingAs($admin)
            ->post(route('adminDeleteArticle'), [
                'id' => $article->id,
            ])
            ->assertRedirect(route('adminArticleHome'));

        $this->assertDatabaseMissing('articles', [
            'id' => $article->id,
        ]);
    }

    public function test_admin_can_manage_faq(): void
    {
        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->get(route('adminFaqHome'))
            ->assertOk()
            ->assertSee('Manajemen FAQ');

        $this->actingAs($admin)
            ->post(route('adminStoreFaq'), [
                'title' => 'Bagaimana cara berdonasi?',
                'description' => 'Pilih yayasan, isi detail barang, lalu konfirmasi donasi.',
            ])
            ->assertRedirect(route('adminFaqHome'));

        $faq = Faq::firstOrFail();

        $this->actingAs($admin)
            ->post(route('adminUpdateFaq'), [
                'id' => $faq->id,
                'title' => 'Bagaimana alur donasi?',
                'description' => 'Pilih yayasan, isi detail barang, unggah foto, dan pantau status.',
            ])
            ->assertRedirect(route('adminFaqHome'));

        $this->assertDatabaseHas('faq', [
            'id' => $faq->id,
            'title' => 'Bagaimana alur donasi?',
        ]);

        $this->actingAs($admin)
            ->post(route('adminDeleteFaq'), [
                'id' => $faq->id,
            ])
            ->assertRedirect(route('adminFaqHome'));

        $this->assertDatabaseMissing('faq', [
            'id' => $faq->id,
        ]);
    }

    public function test_admin_can_manage_unused_donation_category_and_cannot_delete_used_category(): void
    {
        $admin = $this->makeUser(1);

        $this->actingAs($admin)
            ->get(route('adminKategoriDonasiHome'))
            ->assertOk()
            ->assertSee('Kategori Donasi');

        $this->actingAs($admin)
            ->post(route('adminStoreKategoriDonasi'), [
                'name' => 'Perlengkapan Bayi',
                'css_class_name_icon' => 'fa-baby',
                'css_class_name_color' => 'bg-info',
            ])
            ->assertRedirect(route('adminKategoriDonasiHome'));

        $kategori = KategoriDonasi::where('name', 'Perlengkapan Bayi')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('adminUpdateKategoriDonasi'), [
                'id' => $kategori->id,
                'name' => 'Perlengkapan Anak',
                'css_class_name_icon' => 'fa-child',
                'css_class_name_color' => 'bg-warning',
            ])
            ->assertRedirect(route('adminKategoriDonasiHome'));

        $this->assertDatabaseHas('kategori_donasi', [
            'id' => $kategori->id,
            'name' => 'Perlengkapan Anak',
            'css_class_name_icon' => 'fa-child',
        ]);

        $this->actingAs($admin)
            ->post(route('adminDeleteKategoriDonasi'), [
                'id' => $kategori->id,
            ])
            ->assertRedirect(route('adminKategoriDonasiHome'));

        $this->assertDatabaseMissing('kategori_donasi', [
            'id' => $kategori->id,
        ]);

        $usedKategori = KategoriDonasi::create([
            'name' => 'Makanan',
            'css_class_name_icon' => 'fa-bowl-food',
            'css_class_name_color' => 'bg-success',
        ]);
        $yayasan = $this->makeYayasan($this->makeUser(3));
        KategoriDonasiYayasan::create([
            'yayasan_id' => $yayasan->id,
            'kategori_donasi_id' => $usedKategori->id,
        ]);

        $this->actingAs($admin)
            ->post(route('adminDeleteKategoriDonasi'), [
                'id' => $usedKategori->id,
            ])
            ->assertRedirect(route('adminKategoriDonasiHome'))
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('kategori_donasi', [
            'id' => $usedKategori->id,
        ]);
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
