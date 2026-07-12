@extends('layouts.app')

@section('title', 'Artikel - Peduli Donasi')

@section('content')
    <section class="pd-page-hero">
        <div class="container">
            <span class="pd-eyebrow">Artikel</span>
            <h1>Inspirasi donasi barang dan cerita kebaikan.</h1>
            <p>Baca panduan dan cerita yang membantu donatur menyalurkan barang dengan lebih tepat.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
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
                                <p>{{ \Illuminate\Support\Str::limit($article->description, 140) }}</p>
                                <a href="{{ route('artikelDetail') }}?id={{ $article->id }}">Baca Artikel</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pd-empty-state">Artikel belum tersedia.</div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-end mt-4">
                {{ $articles->links() }}
            </div>
        </div>
    </section>
@endsection
