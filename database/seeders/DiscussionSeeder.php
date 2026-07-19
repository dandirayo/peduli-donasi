<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiscussionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');

        foreach ([
            [
                'id' => 1,
                'user_id' => 14,
                'title' => 'Apakah pakaian anak masih dibutuhkan minggu ini?',
                'theme' => 'question',
                'discussion_text' => 'Saya memiliki pakaian anak usia 6 sampai 10 tahun yang masih layak pakai. Mohon info yayasan mana yang sedang membutuhkan dan apakah ada ketentuan khusus sebelum barang dikirim.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'user_id' => 2,
                'title' => 'Kebutuhan alat tulis untuk kelas bimbingan sore',
                'theme' => 'item-needs',
                'discussion_text' => 'Yayasan kami sedang membuka kelas bimbingan sore untuk anak binaan. Barang yang paling dibutuhkan saat ini adalah buku tulis, pensil, penghapus, tas sekolah, dan alat gambar.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'user_id' => 3,
                'title' => 'Tips mengemas donasi barang agar aman diterima',
                'theme' => 'donation-tips',
                'discussion_text' => 'Untuk pakaian, mohon dicuci dan dipisahkan berdasarkan ukuran. Untuk buku atau alat tulis, gunakan kardus kering dan beri label kategori agar tim yayasan lebih cepat melakukan sortir.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'user_id' => 14,
                'title' => 'Cerita donasi buku yang sudah sampai ke anak binaan',
                'theme' => 'impact-story',
                'discussion_text' => 'Terima kasih untuk update dari yayasan. Senang sekali melihat buku cerita dan buku pelajaran yang dikirim sudah dipakai untuk kegiatan membaca bersama.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ] as $discussion) {
            DB::table('discussions')->updateOrInsert(
                ['id' => $discussion['id']],
                $discussion
            );
        }
    }
}
