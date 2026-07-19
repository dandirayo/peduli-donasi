<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Faq;
use App\Models\KategoriDonasi;
use App\Models\Yayasan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Fluent;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if($request->user() !== null && $request->user()->role_id === 1 && !$request->boolean('preview')) return redirect()->route('adminHome');

        if (config('app.demo_mode')) {
            return view('home', $this->demoHomeData());
        }

        $yayasan = Yayasan::with([
            'kategoriDonasiYayasan' => function($q) {
                $q->orderBy('yayasan_id', 'ASC')
                    ->orderBy('kategori_donasi_id', 'ASC');
            },
            'kategoriDonasiYayasan.kategoriDonasi'
        ])->take(6)->get();

        return view('home', [
            'yayasan' => $yayasan,
            'articles' => Article::with('user')->latest()->take(3)->get(),
            'faqs' => Faq::take(5)->get(),
            'kategoriDonasi' => KategoriDonasi::take(8)->get(),
        ]);
    }

    private function demoHomeData(): array
    {
        $makanan = new Fluent([
            'name' => 'Makanan',
            'css_class_name_icon' => 'fa-bowl-food',
        ]);
        $pakaian = new Fluent([
            'name' => 'Pakaian',
            'css_class_name_icon' => 'fa-shirt',
        ]);
        $alatTulis = new Fluent([
            'name' => 'Alat Tulis',
            'css_class_name_icon' => 'fa-pencil',
        ]);
        $perlengkapan = new Fluent([
            'name' => 'Perlengkapan Harian',
            'css_class_name_icon' => 'fa-box-open',
        ]);

        $kategoriRelasi = function (...$kategoriList) {
            return collect($kategoriList)->map(function ($kategori) {
                return new Fluent(['kategoriDonasi' => $kategori]);
            });
        };

        return [
            'yayasan' => collect([
                new Fluent([
                    'id' => 1,
                    'name' => 'Yayasan Rahmatan Lil-Alamin',
                    'city' => 'Jakarta Timur',
                    'description' => 'Mendampingi anak yatim dan keluarga rentan melalui dukungan pendidikan, pakaian, dan kebutuhan harian.',
                    'logo' => 'logo/2 Yayasan Rahmatan.png',
                    'kategoriDonasiYayasan' => $kategoriRelasi($makanan, $pakaian, $alatTulis),
                ]),
                new Fluent([
                    'id' => 2,
                    'name' => 'Yayasan Tradisi Gim Rakyat',
                    'city' => 'Bandung',
                    'description' => 'Mengelola kelas kreatif anak dan ruang belajar komunitas berbasis budaya serta permainan tradisional.',
                    'logo' => 'logo/1 Yayasan Tradisi Gim Rakyat.PNG',
                    'kategoriDonasiYayasan' => $kategoriRelasi($alatTulis, $perlengkapan),
                ]),
                new Fluent([
                    'id' => 3,
                    'name' => 'Yayasan Karya Anak Bangsa',
                    'city' => 'Tangerang',
                    'description' => 'Membantu pengembangan kapasitas anak melalui buku, seragam, tas sekolah, dan perlengkapan belajar.',
                    'logo' => 'logo/3 Yayasan Karya Anak Bangsa.png',
                    'kategoriDonasiYayasan' => $kategoriRelasi($pakaian, $alatTulis),
                ]),
            ]),
            'articles' => collect([
                new Fluent([
                    'id' => 1,
                    'title' => 'Cara Memilah Barang Layak Donasi',
                    'description' => 'Panduan singkat memilih pakaian, buku, dan perlengkapan rumah yang masih pantas diterima penerima manfaat.',
                    'image' => 'images/article/Barang Bekas 3.jpeg',
                    'created_at' => Carbon::now()->subDays(3),
                ]),
                new Fluent([
                    'id' => 2,
                    'title' => 'Donasi Buku untuk Ruang Belajar Anak',
                    'description' => 'Buku cerita, alat tulis, dan tas sekolah dapat membantu yayasan menjalankan kelas bimbingan komunitas.',
                    'image' => 'images/article/Alat Tulis.jpg',
                    'created_at' => Carbon::now()->subDays(8),
                ]),
                new Fluent([
                    'id' => 3,
                    'title' => 'Mengemas Donasi agar Aman Dikirim',
                    'description' => 'Pisahkan barang berdasarkan kategori, gunakan kardus kering, dan beri label agar proses sortir lebih cepat.',
                    'image' => 'images/article/Barang Bekas 2.jpg',
                    'created_at' => Carbon::now()->subDays(12),
                ]),
            ]),
            'faqs' => collect([
                new Fluent([
                    'id' => 1,
                    'title' => 'Apakah mode demo menerima donasi sungguhan?',
                    'description' => 'Belum. Mode demo hanya untuk menampilkan UI awal sampai database production selesai disiapkan.',
                ]),
                new Fluent([
                    'id' => 2,
                    'title' => 'Barang apa saja yang bisa didonasikan?',
                    'description' => 'Pakaian, makanan tahan lama, alat tulis, buku, perlengkapan sekolah, dan barang layak pakai lainnya.',
                ]),
                new Fluent([
                    'id' => 3,
                    'title' => 'Kapan fitur penuh bisa dipakai online?',
                    'description' => 'Setelah database, storage, akun admin, queue, scheduler, dan Kurir Simulator production dikonfigurasi.',
                ]),
            ]),
            'kategoriDonasi' => collect([$makanan, $pakaian, $alatTulis, $perlengkapan]),
        ];
    }
}
