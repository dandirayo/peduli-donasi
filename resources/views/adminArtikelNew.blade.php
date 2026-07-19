@extends('layouts.app')

@section('title', 'Admin - Tambah Artikel')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Artikel</span>
            <h1>Tambah Artikel</h1>
            <p>Buat konten edukasi donasi barang untuk halaman publik.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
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
                        <h2>Detail Artikel</h2>
                    </div>
                    <a href="{{ route('adminArticleHome') }}" class="btn pd-btn-secondary">Kembali</a>
                </div>

                <form id="formInputArticle" method="post" action="{{ route('adminStoreArikel') }}" enctype="multipart/form-data" class="pd-admin-form">
                    @csrf

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold" for="image">Gambar Artikel</label>
                            <div class="pd-upload-preview">
                                <img id="article-image-preview" src="{{ asset('/storage/images/noimage.png') }}" alt="Preview gambar artikel">
                            </div>
                            <input class="form-control @error('image') is-invalid @enderror" name="image" id="image" type="file" accept="image/png,image/jpeg,image/webp" required>
                            @error('image')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="title">Judul Artikel</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" id="title" placeholder="Contoh: Cara Memilih Barang Donasi" value="{{ old('title') }}" required>
                                @error('title')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div>
                                <label class="form-label fw-semibold" for="description">Isi Artikel</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" placeholder="Tulis artikel edukasi donasi barang..." rows="12" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="pd-action-row mt-4">
                        <button type="submit" class="btn button1">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Artikel
                        </button>
                        <a href="{{ route('adminArticleHome') }}" class="btn pd-btn-secondary">Batal</a>
                    </div>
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
