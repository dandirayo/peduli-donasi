@extends('layouts.app')

@section('title', 'Admin - Edit Artikel')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Artikel</span>
            <h1>Edit Artikel</h1>
            <p>Perbarui judul, gambar, dan isi artikel yang tampil di halaman publik.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali artikel.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="pd-panel">
                <div class="pd-panel-header">
                    <div>
                        <span class="pd-eyebrow">Konten</span>
                        <h2>{{ $article->title }}</h2>
                    </div>
                    <a href="{{ route('adminArticleHome') }}" class="btn pd-btn-secondary">Kembali</a>
                </div>

                <form method="post" action="{{ route('adminUpdateArticle') }}" enctype="multipart/form-data" class="pd-admin-form">
                    @csrf
                    <input type="hidden" name="id" value="{{ $article->id }}">

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold" for="image">Gambar Artikel</label>
                            <div class="pd-upload-preview">
                                <img id="article-image-preview" src="{{ \Illuminate\Support\Facades\Storage::url($article->image ?: 'images/noimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $article->title }}">
                            </div>
                            <input class="form-control @error('image') is-invalid @enderror" name="image" id="image" type="file" accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted">Kosongkan jika gambar tidak ingin diubah.</small>
                            @error('image')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="title">Judul Artikel</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" value="{{ old('title', $article->title) }}" required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="description">Isi Artikel</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="12" required>{{ old('description', $article->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="pd-action-row mt-4">
                        <button type="submit" class="btn button1">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('artikelDetail') }}?id={{ $article->id }}" class="btn pd-btn-secondary">Lihat Publik</a>
                    </div>
                </form>

                <form method="post" action="{{ route('adminDeleteArticle') }}" class="pd-danger-zone mt-4" onsubmit="return confirm('Hapus artikel ini? Tindakan ini tidak bisa dibatalkan.');">
                    @csrf
                    <input type="hidden" name="id" value="{{ $article->id }}">
                    <div>
                        <strong>Hapus Artikel</strong>
                        <p>Artikel akan hilang dari halaman publik.</p>
                    </div>
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fa-solid fa-trash me-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        document.getElementById('image').addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            document.getElementById('article-image-preview').src = URL.createObjectURL(file);
        });
    </script>
@endsection
