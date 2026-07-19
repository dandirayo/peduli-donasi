@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\SiteSetting::defaultValues();
    $siteName = $settings['site_name'] ?? 'Peduli Donasi';
    $heroImagePath = $settings['hero_image'] ?? 'DonationWallpaper.jpg';
    $heroImageUrl = \Illuminate\Support\Facades\Storage::url($heroImagePath);
@endphp

@section('title', $siteName . ' - Donasi Barang untuk Dampak Nyata')

@section('content')
    <section class="pd-hero" style="background-image: linear-gradient(90deg, rgba(12, 95, 62, 0.88), rgba(22, 140, 91, 0.58)), url('{{ $heroImageUrl }}');">
        <div class="container pd-hero__inner">
            <div class="pd-hero__content">
                <span class="pd-eyebrow">{{ $settings['hero_eyebrow'] ?? 'Donasi barang, dampak nyata' }}</span>
                <h1>{{ $settings['hero_title'] ?? 'Salurkan barang layak pakai ke yayasan tepercaya.' }}</h1>
                <p>
                    {{ $settings['hero_description'] ?? 'Peduli Donasi membantu donatur menemukan yayasan yang membutuhkan pakaian, buku, perlengkapan sekolah, dan barang bermanfaat lain secara aman dan mudah.' }}
                </p>
                <div class="pd-hero__actions">
                    <a href="{{ route('yayasanList') }}" class="btn button1">{{ $settings['hero_primary_cta'] ?? 'Mulai Donasi' }}</a>
                    <a href="#cara-kerja" class="btn pd-btn-secondary">{{ $settings['hero_secondary_cta'] ?? 'Lihat Cara Kerja' }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="pd-impact-strip">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="pd-stat">
                        <strong>{{ $yayasan->count() }}+</strong>
                        <span>{{ $settings['impact_foundation_label'] ?? 'Yayasan tampil' }}</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="pd-stat">
                        <strong>{{ $settings['impact_category_value'] ?? '4' }}</strong>
                        <span>{{ $settings['impact_category_label'] ?? 'Kategori utama' }}</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="pd-stat">
                        <strong>{{ $settings['impact_access_value'] ?? '24/7' }}</strong>
                        <span>{{ $settings['impact_access_label'] ?? 'Akses donatur' }}</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="pd-stat">
                        <strong>{{ $settings['impact_trust_value'] ?? 'Aman' }}</strong>
                        <span>{{ $settings['impact_trust_label'] ?? 'Alur terverifikasi' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="pd-section">
        <div class="container">
            <div class="pd-section-heading">
                <span class="pd-eyebrow">Cara kerja</span>
                <h2>Donasi barang selesai dalam beberapa langkah.</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="pd-card pd-step-card">
                        <span>1</span>
                        <h3>Pilih yayasan</h3>
                        <p>Cari yayasan berdasarkan kebutuhan dan profil lembaga.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pd-card pd-step-card">
                        <span>2</span>
                        <h3>Isi detail barang</h3>
                        <p>Lengkapi kategori, kondisi, jumlah, foto, dan alamat pengiriman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pd-card pd-step-card">
                        <span>3</span>
                        <h3>Pantau status</h3>
                        <p>Nomor resi dan timeline membantu donatur mengikuti proses donasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pd-section pd-section-soft">
        <div class="container">
            <div class="pd-section-heading pd-section-heading-row">
                <div>
                    <span class="pd-eyebrow">Kebutuhan mendesak</span>
                    <h2>Yayasan yang siap menerima bantuan.</h2>
                </div>
                <a href="{{ route('yayasanList') }}" class="btn pd-btn-secondary">Lihat Semua</a>
            </div>
            <div class="row g-4">
                @forelse($yayasan as $y)
                    <div class="col-md-6 col-xl-4">
                        <article class="pd-card pd-foundation-card">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($y->logo ?: 'images/noimage.png') }}"
                                 onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'"
                                 alt="Logo {{ $y->name }}">
                            <div class="pd-foundation-card__body">
                                <span>{{ $y->city }}</span>
                                <h3>{{ $y->name }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($y->description, 120) }}</p>
                                <div class="pd-category-row" aria-label="Kategori barang yang dibutuhkan">
                                    @foreach($y->kategoriDonasiYayasan as $kdy)
                                        @if($kdy && $kdy->kategoriDonasi)
                                            <i class="fa-solid {{ $kdy->kategoriDonasi->css_class_name_icon }}" title="{{ $kdy->kategoriDonasi->name }}"></i>
                                        @endif
                                    @endforeach
                                </div>
                                <a href="{{ route('yayasanDetail') }}?id={{ $y->id }}" class="btn button1 w-100">Donasi ke Yayasan</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pd-empty-state">Belum ada yayasan yang tersedia.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            <div class="pd-section-heading">
                <span class="pd-eyebrow">Kategori barang</span>
                <h2>Pilih barang yang paling dibutuhkan penerima manfaat.</h2>
            </div>
            <div class="pd-category-grid">
                @forelse($kategoriDonasi as $kategori)
                    <div class="pd-category-card">
                        <i class="fa-solid {{ $kategori->css_class_name_icon }}"></i>
                        <span>{{ $kategori->name }}</span>
                    </div>
                @empty
                    <div class="pd-empty-state">Kategori donasi belum tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pd-story-band">
        <div class="container">
            <div class="pd-story-band__content">
                <span class="pd-eyebrow">Cerita dampak</span>
                <h2>{{ $settings['story_title'] ?? 'Satu barang yang tersimpan di rumah bisa menjadi awal yang berarti bagi orang lain.' }}</h2>
                <p>
                    {{ $settings['story_description'] ?? 'Setiap donasi barang membantu yayasan memenuhi kebutuhan harian penerima manfaat, mulai dari pendidikan, pakaian, hingga dukungan kegiatan sosial.' }}
                </p>
                <a href="{{ route('forum') }}" class="btn pd-btn-light">Buka Forum</a>
            </div>
        </div>
    </section>

    <section class="pd-section pd-section-soft">
        <div class="container">
            <div class="pd-section-heading pd-section-heading-row">
                <div>
                    <span class="pd-eyebrow">Artikel</span>
                    <h2>Inspirasi dan edukasi donasi barang.</h2>
                </div>
                <a href="{{ route('artikelList') }}" class="btn pd-btn-secondary">Lihat Artikel</a>
            </div>
            <div class="row g-4">
                @forelse($articles as $article)
                    <div class="col-md-6 col-xl-4">
                        <article class="pd-card pd-article-card">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($article->image ?: 'images/noimage.png') }}"
                                 onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'"
                                 alt="{{ $article->title }}">
                            <div>
                                <span>{{ optional($article->created_at)->format('d M Y') }}</span>
                                <h3>{{ $article->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($article->description, 120) }}</p>
                                <a href="{{ route('artikelDetail') }}?id={{ $article->id }}">Baca selengkapnya</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pd-empty-state">Belum ada artikel yang tersedia.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            <div class="pd-section-heading">
                <span class="pd-eyebrow">FAQ</span>
                <h2>Pertanyaan yang sering ditanyakan.</h2>
            </div>
            <div class="accordion pd-faq" id="homeFaqAccordion">
                @forelse($faqs as $faq)
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="faqHeading{{ $faq->id }}">
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $faq->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $faq->id }}">
                                {{ $faq->title }}
                            </button>
                        </h3>
                        <div id="faqCollapse{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="faqHeading{{ $faq->id }}" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body">
                                {{ $faq->description }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="pd-empty-state">FAQ belum tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pd-final-cta">
        <div class="container">
            <h2>{{ $settings['final_cta_title'] ?? 'Siap menyalurkan barang bermanfaat hari ini?' }}</h2>
            <p>{{ $settings['final_cta_description'] ?? 'Pilih yayasan, lengkapi detail barang, dan mulai dampak baik dari rumah.' }}</p>
            <a href="{{ route('yayasanList') }}" class="btn pd-btn-light">{{ $settings['final_cta_button'] ?? 'Mulai Donasi' }}</a>
        </div>
    </section>
@endsection
