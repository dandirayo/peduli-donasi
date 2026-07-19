<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiscussionDetailSeeder extends Seeder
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
                'discussion_id' => 1,
                'user_id' => 2,
                'discussion_text' => 'Masih dibutuhkan, terutama ukuran anak sekolah dasar. Jika memungkinkan, pisahkan pakaian berdasarkan ukuran dan pastikan kondisinya bersih.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'discussion_id' => 1,
                'user_id' => 14,
                'discussion_text' => 'Baik, nanti saya foto dulu barangnya dan isi data donasi lewat halaman yayasan agar bisa diproses.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'discussion_id' => 1,
                'user_id' => 3,
                'discussion_text' => 'Kami juga menerima pakaian anak, tetapi untuk minggu ini prioritas kami adalah seragam sekolah dan jaket.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'discussion_id' => 2,
                'user_id' => 3,
                'discussion_text' => 'Kami punya stok buku tulis baru dari kegiatan donasi sebelumnya. Bisa bantu sebagian kebutuhan kelas bimbingan sore.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'discussion_id' => 2,
                'user_id' => 14,
                'discussion_text' => 'Saya bisa menambahkan pensil warna dan tas sekolah bekas yang kondisinya masih bagus.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'discussion_id' => 2,
                'user_id' => 2,
                'discussion_text' => 'Terima kasih. Barang bisa dikirim langsung ke alamat yayasan atau dijadwalkan penjemputan melalui fitur donasi.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 7,
                'discussion_id' => 3,
                'user_id' => 14,
                'discussion_text' => 'Tipsnya membantu. Saya biasanya lupa memberi label ukuran pakaian, jadi proses sortir pasti lebih lama.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ] as $discussionDetail) {
            DB::table('discussion_details')->updateOrInsert(
                ['id' => $discussionDetail['id']],
                $discussionDetail
            );
        }
    }
}
