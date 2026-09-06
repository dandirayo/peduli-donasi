<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriDonasiYayasanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $yayasan1 = DB::table('yayasan')->where('name', 'Yayasan Tradisi Gim Rakyat')->value('id');
        $yayasan2 = DB::table('yayasan')->where('name', 'Yayasan Rahmatan Lil-Alamin')->value('id');
        $makanan = DB::table('kategori_donasi')->where('name', 'Makanan')->value('id');
        $pakaian = DB::table('kategori_donasi')->where('name', 'Pakaian')->value('id');
        $alatTulis = DB::table('kategori_donasi')->where('name', 'Alat Tulis')->value('id');

        DB::table('kategori_donasi_yayasan')->insert([
           [
               'yayasan_id' => $yayasan1,
               'kategori_donasi_id' => $makanan
            ],
            [
                'yayasan_id' => $yayasan1,
                'kategori_donasi_id' => $pakaian
            ],
            [
                'yayasan_id' => $yayasan1,
                'kategori_donasi_id' => $alatTulis
            ],
            [
                'yayasan_id' => $yayasan2,
                'kategori_donasi_id' => $alatTulis
            ],
            [
                'yayasan_id' => $yayasan2,
                'kategori_donasi_id' => $makanan
            ],
            [
                'yayasan_id' => $yayasan2,
                'kategori_donasi_id' => $pakaian
            ],
        ]);
    }
}
