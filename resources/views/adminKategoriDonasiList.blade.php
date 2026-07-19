@extends('layouts.app')

@section('title', 'Admin - Kategori Donasi')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Konten</span>
            <h1>Kategori Donasi</h1>
            <p>Kelola kategori barang yang digunakan yayasan dan ditampilkan ke donatur.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali kategori.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="pd-panel">
                        <div class="pd-panel-header">
                            <div>
                                <span class="pd-eyebrow">Kategori Baru</span>
                                <h2>Tambah Kategori</h2>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('adminStoreKategoriDonasi') }}" class="pd-admin-form">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="name">Nama Kategori</label>
                                <input id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Perlengkapan Bayi" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="css_class_name_icon">Icon Font Awesome</label>
                                <input id="css_class_name_icon" name="css_class_name_icon" class="form-control" value="{{ old('css_class_name_icon', 'fa-box-open') }}" placeholder="fa-box-open" required>
                                <small class="text-muted">Gunakan nama class Font Awesome, misalnya `fa-shirt` atau `fa-book`.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="css_class_name_color">Warna Badge</label>
                                <select id="css_class_name_color" name="css_class_name_color" class="form-select">
                                    @foreach($colorOptions as $className => $label)
                                        <option value="{{ $className }}" {{ old('css_class_name_color', 'bg-success') === $className ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn button1 w-100">
                                <i class="fa-solid fa-plus me-2"></i>Tambah Kategori
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="pd-content-list">
                        @forelse($kategoriDonasi as $kategori)
                            <article class="pd-panel pd-content-edit-card">
                                <div class="pd-category-admin-preview">
                                    <span class="circleIcon {{ $kategori->css_class_name_color ?: 'bg-success' }}">
                                        <i class="fa-solid {{ $kategori->css_class_name_icon ?: 'fa-box-open' }}"></i>
                                    </span>
                                    <div>
                                        <strong>{{ $kategori->name }}</strong>
                                        <p>{{ $kategori->kategori_donasi_yayasan_count }} yayasan memakai kategori ini.</p>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('adminUpdateKategoriDonasi') }}" class="pd-admin-form">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $kategori->id }}">
                                    <div class="row g-3">
                                        <div class="col-md-5">
                                            <label class="form-label fw-semibold" for="name-{{ $kategori->id }}">Nama Kategori</label>
                                            <input id="name-{{ $kategori->id }}" name="name" class="form-control" value="{{ old('id') == $kategori->id ? old('name', $kategori->name) : $kategori->name }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-semibold" for="icon-{{ $kategori->id }}">Icon</label>
                                            <input id="icon-{{ $kategori->id }}" name="css_class_name_icon" class="form-control" value="{{ old('id') == $kategori->id ? old('css_class_name_icon', $kategori->css_class_name_icon) : $kategori->css_class_name_icon }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-semibold" for="color-{{ $kategori->id }}">Warna</label>
                                            <select id="color-{{ $kategori->id }}" name="css_class_name_color" class="form-select">
                                                @foreach($colorOptions as $className => $label)
                                                    <option value="{{ $className }}" {{ (old('id') == $kategori->id ? old('css_class_name_color', $kategori->css_class_name_color) : $kategori->css_class_name_color) === $className ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="pd-action-row mt-3">
                                        <button type="submit" class="btn button1">
                                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                                        </button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('adminDeleteKategoriDonasi') }}" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $kategori->id }}">
                                    <button type="submit" class="btn btn-outline-danger" {{ $kategori->kategori_donasi_yayasan_count > 0 ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-trash me-2"></i>Hapus
                                    </button>
                                </form>
                            </article>
                        @empty
                            <div class="pd-empty-state">Belum ada kategori donasi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
