<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteArticleRequest;
use App\Http\Requests\DeleteFaqRequest;
use App\Http\Requests\DeleteKategoriDonasiRequest;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\StoreFaqRequest;
use App\Http\Requests\StoreKategoriDonasiRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Http\Requests\UpdateKategoriDonasiRequest;
use App\Http\Requests\UpdateSiteSettingsRequest;
use App\Http\Requests\UpdateYayasanAccountRequest;
use App\Models\ApprovalYayasan;
use App\Models\Article;
use App\Models\Donation;
use App\Models\Faq;
use App\Models\KategoriDonasi;
use App\Models\SiteSetting;
use App\Models\Yayasan;
use App\Services\YayasanAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function adminHome(Request $request)
    {
        return view('adminHome', [
            'dashboardStats' => [
                [
                    'label' => 'Pengajuan Baru',
                    'value' => ApprovalYayasan::where('status', 'new')->count(),
                    'hint' => 'Menunggu review admin',
                    'icon' => 'fa-building-circle-check',
                    'url' => route('adminHome') . '#approval-yayasan',
                ],
                [
                    'label' => 'Yayasan Aktif',
                    'value' => Yayasan::count(),
                    'hint' => 'Sudah dapat menerima donasi',
                    'icon' => 'fa-hand-holding-heart',
                    'url' => route('adminYayasanAccounts'),
                ],
                [
                    'label' => 'Donasi Barang',
                    'value' => Donation::count(),
                    'hint' => 'Total transaksi donasi',
                    'icon' => 'fa-box-open',
                    'url' => route('adminDonationHome'),
                ],
                [
                    'label' => 'Artikel',
                    'value' => Article::count(),
                    'hint' => 'Konten edukasi publik',
                    'icon' => 'fa-newspaper',
                    'url' => route('adminArticleHome'),
                ],
                [
                    'label' => 'FAQ',
                    'value' => Faq::count(),
                    'hint' => 'Bantuan untuk pengguna',
                    'icon' => 'fa-circle-question',
                    'url' => route('adminFaqHome'),
                ],
                [
                    'label' => 'Kategori',
                    'value' => KategoriDonasi::count(),
                    'hint' => 'Jenis barang donasi',
                    'icon' => 'fa-tags',
                    'url' => route('adminKategoriDonasiHome'),
                ],
            ],
            'quickActions' => [
                [
                    'label' => 'Pengaturan Website',
                    'description' => 'Ubah identitas, hero, footer, dan media.',
                    'url' => route('adminWebsiteSettings'),
                    'icon' => 'fa-sliders',
                ],
                [
                    'label' => 'Akun Yayasan',
                    'description' => 'Sinkronkan dan kelola akses tiap yayasan.',
                    'url' => route('adminYayasanAccounts'),
                    'icon' => 'fa-users-gear',
                ],
                [
                    'label' => 'Artikel',
                    'description' => 'Kelola artikel edukasi dan berita donasi.',
                    'url' => route('adminArticleHome'),
                    'icon' => 'fa-newspaper',
                ],
                [
                    'label' => 'FAQ',
                    'description' => 'Rapikan pertanyaan yang sering diajukan.',
                    'url' => route('adminFaqHome'),
                    'icon' => 'fa-circle-question',
                ],
                [
                    'label' => 'Kategori Donasi',
                    'description' => 'Atur kategori barang dan ikon donasi.',
                    'url' => route('adminKategoriDonasiHome'),
                    'icon' => 'fa-tags',
                ],
            ],
        ]);
    }

    public function adminArticleHome(Request $request)
    {
        return view('adminArtikelList');
    }

    public function adminFaqHome(Request $request)
    {
        return view('adminFaqList', [
            'faqs' => Faq::latest()->get(),
        ]);
    }

    public function adminDonationHome(Request $request)
    {
        return view('adminDonationList', [
            'donations' => Donation::with(['yayasan', 'user'])->latest()->paginate(12),
        ]);
    }

    public function adminKategoriDonasiHome(Request $request)
    {
        return view('adminKategoriDonasiList', [
            'kategoriDonasi' => KategoriDonasi::withCount('kategoriDonasiYayasan')->orderBy('name')->get(),
            'colorOptions' => [
                'bg-success' => 'Hijau',
                'bg-primary' => 'Biru',
                'bg-secondary' => 'Abu-abu',
                'bg-warning' => 'Kuning',
                'bg-danger' => 'Merah',
                'bg-info' => 'Cyan',
                'bg-dark' => 'Gelap',
            ],
        ]);
    }

    public function adminWebsiteSettings(Request $request)
    {
        SiteSetting::ensureDefaults();

        return view('adminWebsiteSettings', [
            'settings' => SiteSetting::orderBy('group')->orderBy('id')->get()->groupBy('group'),
        ]);
    }

    public function updateWebsiteSettings(UpdateSiteSettingsRequest $request)
    {
        SiteSetting::ensureDefaults();
        $validatedData = $request->validated();

        foreach ($validatedData['settings'] ?? [] as $key => $value) {
            SiteSetting::where('key', $key)->update([
                'value' => $value,
            ]);
        }

        foreach (SiteSetting::defaults() as $key => $setting) {
            if (($setting['type'] ?? 'text') !== 'image' || !$request->hasFile('media.' . $key)) {
                continue;
            }

            $siteSetting = SiteSetting::where('key', $key)->first();
            $oldPath = optional($siteSetting)->value;
            $newPath = $request->file('media.' . $key)->store('images/site', 'public');

            if ($oldPath && Str::startsWith($oldPath, 'images/site/') && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            SiteSetting::where('key', $key)->update([
                'value' => $newPath,
            ]);
        }

        return redirect()->route('adminWebsiteSettings')->with('status', 'Pengaturan website berhasil disimpan.');
    }

    public function adminYayasanAccounts(Request $request)
    {
        return view('adminYayasanAccounts', [
            'yayasanList' => Yayasan::with('user')->orderBy('name')->get(),
        ]);
    }

    public function syncYayasanAccounts(YayasanAccountService $yayasanAccountService)
    {
        $count = $yayasanAccountService->syncAll();

        return redirect()->route('adminYayasanAccounts')->with('status', $count . ' akun yayasan berhasil disinkronkan.');
    }

    public function updateYayasanAccount(UpdateYayasanAccountRequest $request, YayasanAccountService $yayasanAccountService)
    {
        $validatedData = $request->validated();
        $yayasan = Yayasan::with('user')->findOrFail($validatedData['yayasan_id']);
        $user = $yayasan->user ?: $yayasanAccountService->sync($yayasan);

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];

        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        $user->save();

        return redirect()->route('adminYayasanAccounts')->with('status', 'Akun ' . $yayasan->name . ' berhasil diperbarui.');
    }

    public function adminArticleNew(Request $request)
    {
        return view('adminArtikelNew');
    }

    public function adminArticleDetail(Request $request)
    {
        $id = $request->id;
        $article = Article::find($id);
        if($article === null) abort(404);

        return view('adminArtikelDetail', [
            'article' => $article
        ]);
    }

    public function updateArticle(UpdateArticleRequest $request)
    {
        $validatedData = $request->validated();
        $article = Article::findOrFail($validatedData['id']);

        $article->title = $validatedData['title'];
        $article->description = $validatedData['description'];

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }

            $article->image = $request->file('image')->store('images/article', 'public');
        }

        $article->save();

        return redirect()->route('adminArticleDetail', ['id' => $article->id])->with('status', 'Artikel berhasil diperbarui.');
    }

    public function deleteArticle(DeleteArticleRequest $request)
    {
        $article = Article::findOrFail($request->validated()['id']);

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('adminArticleHome')->with('status', 'Artikel berhasil dihapus.');
    }

    public function indexYayasan(Request $request)
    {
        if($request->ajax()) {
            $approvalYayasan = ApprovalYayasan::with(['user'])->filter($request->only(['status']))->get();
            $data = [];
            foreach($approvalYayasan as $obj) {
                array_push($data, array(
                    'id' => $obj->id,
                    'user_name' => $obj->user->name,
                    'yayasan_name' => $obj->name,
                    'kota' => $obj->city,
                    'alamat' => $obj->address
                ));
            }

            return response()->json([
                'data' => $data
            ]);
        }

        return abort(404);
    }

    public function indexArticle(Request $request)
    {
        if($request->ajax()) {
            $article = Article::latest()->get();
            $data = [];
            foreach($article as $obj) {
                array_push($data, array(
                    'id' => $obj->id,
                    'title' => $obj->title,
                    'description' => $obj->description,
                    'created_at' => optional($obj->created_at)->format('d M Y')
                ));
            }

            return response()->json([
                'data' => $data
            ]);
        }

        return abort(404);
    }

    public function storeArikel(StoreArticleRequest $request)
    {
        $validatedData = $request->validated();

        $validatedData['user_id'] = $request->user()->id;
        $validatedData['image'] = $request->file('image')->store('images/article', 'public');

        Article::create($validatedData);
        return redirect()->route('adminArticleHome')->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function storeFaq(StoreFaqRequest $request)
    {
        Faq::create($request->validated());

        return redirect()->route('adminFaqHome')->with('status', 'FAQ berhasil ditambahkan.');
    }

    public function updateFaq(UpdateFaqRequest $request)
    {
        $validatedData = $request->validated();
        $faq = Faq::findOrFail($validatedData['id']);
        $faq->update($validatedData);

        return redirect()->route('adminFaqHome')->with('status', 'FAQ berhasil diperbarui.');
    }

    public function deleteFaq(DeleteFaqRequest $request)
    {
        Faq::findOrFail($request->validated()['id'])->delete();

        return redirect()->route('adminFaqHome')->with('status', 'FAQ berhasil dihapus.');
    }

    public function storeKategoriDonasi(StoreKategoriDonasiRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['icon'] = $validatedData['css_class_name_icon'];
        $validatedData['css_class_name_color'] = $validatedData['css_class_name_color'] ?? 'bg-success';

        KategoriDonasi::create($validatedData);

        return redirect()->route('adminKategoriDonasiHome')->with('status', 'Kategori donasi berhasil ditambahkan.');
    }

    public function updateKategoriDonasi(UpdateKategoriDonasiRequest $request)
    {
        $validatedData = $request->validated();
        $kategoriDonasi = KategoriDonasi::findOrFail($validatedData['id']);
        $validatedData['icon'] = $validatedData['css_class_name_icon'];
        $validatedData['css_class_name_color'] = $validatedData['css_class_name_color'] ?? 'bg-success';

        $kategoriDonasi->update($validatedData);

        return redirect()->route('adminKategoriDonasiHome')->with('status', 'Kategori donasi berhasil diperbarui.');
    }

    public function deleteKategoriDonasi(DeleteKategoriDonasiRequest $request)
    {
        $kategoriDonasi = KategoriDonasi::findOrFail($request->validated()['id']);

        if ($kategoriDonasi->kategoriDonasiYayasan()->exists()) {
            return redirect()
                ->route('adminKategoriDonasiHome')
                ->withErrors('Kategori masih dipakai oleh yayasan, jadi belum bisa dihapus.');
        }

        $kategoriDonasi->delete();

        return redirect()->route('adminKategoriDonasiHome')->with('status', 'Kategori donasi berhasil dihapus.');
    }
}
