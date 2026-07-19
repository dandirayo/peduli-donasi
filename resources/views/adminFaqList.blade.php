@extends('layouts.app')

@section('title', 'Admin - FAQ')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Konten</span>
            <h1>Manajemen FAQ</h1>
            <p>Kelola pertanyaan dan jawaban yang tampil di halaman FAQ publik.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali FAQ.</strong>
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
                                <span class="pd-eyebrow">FAQ Baru</span>
                                <h2>Tambah FAQ</h2>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('adminStoreFaq') }}" class="pd-admin-form">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="title">Pertanyaan</label>
                                <input id="title" name="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Bagaimana cara berdonasi?" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="description">Jawaban</label>
                                <textarea id="description" name="description" class="form-control" rows="7" placeholder="Tulis jawaban yang jelas dan singkat." required>{{ old('description') }}</textarea>
                            </div>
                            <button type="submit" class="btn button1 w-100">
                                <i class="fa-solid fa-plus me-2"></i>Tambah FAQ
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="pd-content-list">
                        @forelse($faqs as $faq)
                            <article class="pd-panel pd-content-edit-card">
                                <form method="POST" action="{{ route('adminUpdateFaq') }}" class="pd-admin-form">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $faq->id }}">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="faq-title-{{ $faq->id }}">Pertanyaan</label>
                                        <input id="faq-title-{{ $faq->id }}" name="title" class="form-control" value="{{ old('id') == $faq->id ? old('title', $faq->title) : $faq->title }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="faq-description-{{ $faq->id }}">Jawaban</label>
                                        <textarea id="faq-description-{{ $faq->id }}" name="description" class="form-control" rows="5" required>{{ old('id') == $faq->id ? old('description', $faq->description) : $faq->description }}</textarea>
                                    </div>
                                    <div class="pd-action-row">
                                        <button type="submit" class="btn button1">
                                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                                        </button>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('adminDeleteFaq') }}" onsubmit="return confirm('Hapus FAQ ini?');">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $faq->id }}">
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fa-solid fa-trash me-2"></i>Hapus
                                    </button>
                                </form>
                            </article>
                        @empty
                            <div class="pd-empty-state">Belum ada FAQ.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
