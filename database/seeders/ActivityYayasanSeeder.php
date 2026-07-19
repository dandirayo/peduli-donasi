<?php

namespace Database\Seeders;

use App\Models\ActivityYayasan;
use App\Models\Yayasan;
use Illuminate\Database\Seeder;

class ActivityYayasanSeeder extends Seeder
{
    public function run()
    {
        ActivityYayasan::where('title', 'like', 'Activity % Yayasan %')->delete();

        $images = [
            'images/activity/FB0yrG9aA0ixISYLhLCa3SJ4CM8t4nUJv9i7g3S3.jpg',
            'images/activity/IDY1kSbQbmJWsRfZI1XKajWeuR37MXShNmPE1vHo.jpg',
            'images/activity/igp7myVbqeMN1wBPU7Dj8qx0DSxyEm0tKAguJ22g.jpg',
        ];

        Yayasan::orderBy('id')->get()->each(function (Yayasan $yayasan, int $index) use ($images) {
            $activities = [
                [
                    'title' => 'Distribusi Donasi ke Penerima Manfaat',
                    'description' => 'Tim ' . $yayasan->name . ' melakukan pendataan, pengecekan kondisi barang, dan distribusi donasi kepada penerima manfaat agar bantuan sampai dengan tepat sasaran.',
                    'image' => $images[$index % count($images)],
                ],
                [
                    'title' => 'Kegiatan Pendampingan Komunitas',
                    'description' => 'Kegiatan rutin ini mempertemukan relawan, pengurus yayasan, dan penerima manfaat untuk memastikan donasi barang benar-benar mendukung kebutuhan harian dan kegiatan sosial.',
                    'image' => $images[($index + 1) % count($images)],
                ],
            ];

            foreach ($activities as $activity) {
                ActivityYayasan::updateOrCreate(
                    [
                        'yayasan_id' => $yayasan->id,
                        'title' => $activity['title'],
                    ],
                    [
                        'description' => $activity['description'],
                        'image' => $activity['image'],
                    ]
                );
            }
        });
    }
}
