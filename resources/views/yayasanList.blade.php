@extends('layouts.app')

@section('title', 'Daftar Yayasan - Peduli Donasi')

@section('content')
    <section class="pd-page-hero">
        <div class="container">
            <span class="pd-eyebrow">Yayasan terverifikasi</span>
            <h1>Temukan yayasan yang membutuhkan donasi barang.</h1>
            <p>Pilih lembaga tujuan, cek kebutuhan barang, lalu mulai donasi dari halaman detail yayasan.</p>
            <div class="pd-search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchText" class="form-control" placeholder="Cari nama yayasan" aria-label="Cari nama yayasan" autocomplete="off">
            </div>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(isset($kategoriList) && $kategoriList->count())
                <div class="pd-forum-filter mb-4">
                    <a href="{{ route('yayasanList', array_filter(['search' => $search ?? null])) }}"
                       class="pd-forum-filter__item {{ empty($selectedCategory) ? 'active' : '' }}">
                        Semua Kategori
                    </a>
                    @foreach($kategoriList as $kat)
                        <a href="{{ route('yayasanList', array_filter(['category' => $kat->name, 'search' => $search ?? null])) }}"
                           class="pd-forum-filter__item {{ $selectedCategory === $kat->name ? 'active' : '' }}">
                            <i class="fa-solid {{ $kat->css_class_name_icon }}"></i>{{ $kat->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="row g-4">
                @forelse($yayasan as $y)
                    <div class="col-md-6 col-xl-4">
                        <article class="pd-card pd-foundation-card">
                            <img src="{{ \App\Support\MediaUrl::storage($y->logo) }}"
                                 onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'"
                                 alt="Logo {{ $y->name }}">
                            <div class="pd-foundation-card__body">
                                <span>{{ $y->city }}</span>
                                <h3>{{ $y->name }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($y->description, 130) }}</p>
                                <div class="pd-category-row" aria-label="Kategori barang yang dibutuhkan">
                                    @if($y->kategoriDonasiYayasan !== null)
                                        @foreach($y->kategoriDonasiYayasan as $kdy)
                                            @if($kdy !== null && $kdy->kategoriDonasi !== null)
                                                <i class="fa-solid {{ $kdy->kategoriDonasi->css_class_name_icon }}" title="{{ $kdy->kategoriDonasi->name }}"></i>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                                <a href="{{ route('yayasanDetail') }}?id={{ $y->id }}" class="btn button1 w-100">Lihat Detail Donasi</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pd-empty-state">Yayasan tidak ditemukan.</div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-end mt-4">
                {{ $yayasan->links() }}
            </div>
        </div>
    </section>

    <script src="{{ asset('js/donasiList.js') }}" defer></script>
@endsection
