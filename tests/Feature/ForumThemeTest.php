<?php

namespace Tests\Feature;

use App\Models\Discussion;
use App\Models\DiscussionDetail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ForumThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_forum_shows_theme_filter_and_sender_roles(): void
    {
        $yayasan = $this->makeUser(3, ['name' => 'Yayasan Sumber Baik']);
        $donatur = $this->makeUser(2, ['name' => 'Rani Donatur']);

        $question = Discussion::create([
            'user_id' => $yayasan->id,
            'title' => 'Apakah pakaian anak masih dibutuhkan?',
            'theme' => 'question',
            'discussion_text' => 'Kami ingin memastikan kebutuhan penerima manfaat bulan ini.',
        ]);

        Discussion::create([
            'user_id' => $donatur->id,
            'title' => 'Cerita dampak donasi buku',
            'theme' => 'impact-story',
            'discussion_text' => 'Donasi buku minggu lalu sudah diterima anak binaan.',
        ]);

        DiscussionDetail::create([
            'discussion_id' => $question->id,
            'user_id' => $donatur->id,
            'discussion_text' => 'Saya bisa bantu kirim pakaian layak pakai.',
        ]);

        $this->get('/forum')
            ->assertOk()
            ->assertSee('Pertanyaan')
            ->assertSee('Cerita Dampak')
            ->assertSee('Yayasan')
            ->assertSee('Donatur');

        $this->get('/forum?theme=question')
            ->assertOk()
            ->assertSee('Apakah pakaian anak masih dibutuhkan?')
            ->assertDontSee('Cerita dampak donasi buku');

        $this->get('/forum/detail?id=' . $question->id)
            ->assertOk()
            ->assertSee('Pertanyaan')
            ->assertSee('Yayasan Sumber Baik')
            ->assertSee('Rani Donatur')
            ->assertSee('Donatur')
            ->assertSee('Saya bisa bantu kirim pakaian layak pakai.');
    }

    public function test_authenticated_user_can_create_discussion_with_theme(): void
    {
        $donatur = $this->makeUser(2);

        $this->actingAs($donatur)
            ->post('/forum/new', [
                'title' => 'Boleh donasi tas sekolah?',
                'theme' => 'item-needs',
                'discussion_text' => 'Saya punya beberapa tas sekolah yang masih bagus.',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('discussions', [
            'user_id' => $donatur->id,
            'title' => 'Boleh donasi tas sekolah?',
            'theme' => 'item-needs',
        ]);
    }

    private function makeUser(int $roleId, array $attributes = []): User
    {
        Role::firstOrCreate(['id' => 1], ['name' => 'Administrator']);
        Role::firstOrCreate(['id' => 2], ['name' => 'User']);
        Role::firstOrCreate(['id' => 3], ['name' => 'Staff Yayasan']);

        return User::factory()->create(array_merge([
            'role_id' => $roleId,
        ], $attributes));
    }
}
