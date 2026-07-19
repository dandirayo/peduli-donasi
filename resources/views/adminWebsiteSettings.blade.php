@extends('layouts.app')

@section('title', 'Super Admin - Pengaturan Website')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Super Admin</span>
            <h1>Pengaturan Website</h1>
            <p>Ubah teks utama website tanpa perlu mengedit file Blade.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang diisi.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('updateWebsiteSettings') }}" enctype="multipart/form-data" class="pd-admin-form">
                @csrf

                <div class="pd-settings-grid">
                    @foreach($settings as $groupName => $groupSettings)
                        <div class="pd-panel">
                            <div class="pd-panel-header">
                                <div>
                                    <span class="pd-eyebrow">Konten</span>
                                    <h2>{{ $groupName }}</h2>
                                </div>
                            </div>

                            <div class="row g-3">
                                @foreach($groupSettings as $setting)
                                    <div class="col-12">
                                        <label class="form-label fw-semibold" for="setting-{{ $setting->key }}">{{ $setting->label }}</label>
                                        @if($setting->type === 'image')
                                            @php
                                                $previewPath = $setting->value ?: 'images/noimage.png';
                                            @endphp
                                            <div class="pd-media-setting">
                                                <div class="pd-upload-preview pd-upload-preview--wide">
                                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($previewPath) }}"
                                                         onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'"
                                                         alt="Preview {{ $setting->label }}">
                                                </div>
                                                <input id="setting-{{ $setting->key }}" type="file" name="media[{{ $setting->key }}]" class="form-control" accept="image/png,image/jpeg,image/webp">
                                                <small class="text-muted d-block mt-2">Gunakan JPG, PNG, atau WebP dengan ukuran maksimal 4 MB.</small>
                                            </div>
                                        @elseif($setting->type === 'textarea')
                                            <textarea id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" class="form-control" rows="3">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                        @else
                                            <input id="setting-{{ $setting->key }}" type="text" name="settings[{{ $setting->key }}]" class="form-control" value="{{ old('settings.' . $setting->key, $setting->value) }}">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pd-action-row mt-4">
                    <button type="submit" class="btn button1">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Pengaturan
                    </button>
                    <a href="{{ route('welcome', ['preview' => 1]) }}" class="btn pd-btn-secondary">Lihat Beranda</a>
                </div>
            </form>
        </div>
    </section>
@endsection
