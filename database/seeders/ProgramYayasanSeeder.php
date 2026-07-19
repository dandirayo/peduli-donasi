<?php

namespace Database\Seeders;

use App\Models\ProgramYayasan;
use App\Models\Yayasan;
use Illuminate\Database\Seeder;

class ProgramYayasanSeeder extends Seeder
{
    public function run()
    {
        ProgramYayasan::whereIn('title', [
            'Yayasan Tradisi Gim Rakyat',
            'Program Yayasan Rahmatan Lil-Alamin',
            'Yayasan Karya Anak Bangsa ',
        ])->delete();

        $images = [
            'images/program/Baju Bekas 3.jpg',
            'images/program/Barang Bekas 3.jpeg',
            'images/program/Barang Bekas 4.jpeg',
        ];

        Yayasan::orderBy('id')->get()->each(function (Yayasan $yayasan, int $index) use ($images) {
            $programs = [
                [
                    'title' => 'Paket Barang Layak Pakai untuk Penerima Manfaat',
                    'description' => 'Program ini mengumpulkan pakaian, alat tulis, perlengkapan ibadah, dan barang rumah tangga layak pakai untuk disalurkan kepada penerima manfaat binaan ' . $yayasan->name . '.',
                    'image' => $images[$index % count($images)],
                ],
                [
                    'title' => 'Dukungan Pendidikan dan Kebutuhan Harian',
                    'description' => $yayasan->name . ' menjalankan program dukungan pendidikan dan kebutuhan harian melalui donasi buku, seragam, tas sekolah, makanan kering, dan perlengkapan dasar lainnya.',
                    'image' => $images[($index + 1) % count($images)],
                ],
            ];

            foreach ($programs as $program) {
                ProgramYayasan::updateOrCreate(
                    [
                        'yayasan_id' => $yayasan->id,
                        'title' => $program['title'],
                    ],
                    [
                        'description' => $program['description'],
                        'image' => $program['image'],
                    ]
                );
            }
        });
    }
}
