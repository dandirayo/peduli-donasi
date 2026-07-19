<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Faq;
use App\Models\KategoriDonasi;
use App\Models\Yayasan;
use Illuminate\Http\Request;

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
}
