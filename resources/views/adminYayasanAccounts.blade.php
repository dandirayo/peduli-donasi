@extends('layouts.app')

@section('title', 'Super Admin - Akun Yayasan')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Super Admin</span>
            <h1>Akun Yayasan</h1>
            <p>Pastikan setiap yayasan memiliki akun staf sendiri untuk mengedit profil, program, aktivitas, dan kontaknya.</p>
            <form method="POST" action="{{ route('syncYayasanAccounts') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn pd-btn-light">
                    <i class="fa-solid fa-rotate me-2"></i>Sinkronkan Akun Yayasan
                </button>
            </form>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data akun.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="pd-account-grid">
                @forelse($yayasanList as $yayasan)
                    <article class="pd-panel pd-account-card">
                        <div class="pd-account-card__head">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($yayasan->logo ?: 'images/noimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $yayasan->name }}">
                            <div>
                                <span class="pd-eyebrow">{{ $yayasan->city }}</span>
                                <h2>{{ $yayasan->name }}</h2>
                                <p>{{ $yayasan->user ? 'Akun aktif' : 'Belum ada akun' }}</p>
                            </div>
                        </div>

                        @if($yayasan->user)
                            <form method="POST" action="{{ route('updateYayasanAccount') }}" class="pd-account-form">
                                @csrf
                                <input type="hidden" name="yayasan_id" value="{{ $yayasan->id }}">
                                <input type="hidden" name="user_id" value="{{ $yayasan->user->id }}">

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="name-{{ $yayasan->id }}">Nama User</label>
                                        <input id="name-{{ $yayasan->id }}" name="name" class="form-control" value="{{ old('yayasan_id') == $yayasan->id ? old('name', $yayasan->user->name) : $yayasan->user->name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="email-{{ $yayasan->id }}">Email Login</label>
                                        <input id="email-{{ $yayasan->id }}" type="email" name="email" class="form-control" value="{{ old('yayasan_id') == $yayasan->id ? old('email', $yayasan->user->email) : $yayasan->user->email }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="password-{{ $yayasan->id }}">Password Baru</label>
                                        <input id="password-{{ $yayasan->id }}" type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="password-confirm-{{ $yayasan->id }}">Konfirmasi Password</label>
                                        <input id="password-confirm-{{ $yayasan->id }}" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                                    </div>
                                </div>

                                <div class="pd-action-row mt-3">
                                    <button type="submit" class="btn button1">
                                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Akun
                                    </button>
                                    <a href="{{ route('yayasanDetail') }}?id={{ $yayasan->id }}" class="btn pd-btn-secondary">Lihat Profil</a>
                                </div>
                            </form>
                        @else
                            <div class="pd-empty-state">Akun belum tersedia. Jalankan sinkronisasi akun yayasan.</div>
                        @endif
                    </article>
                @empty
                    <div class="pd-empty-state">Belum ada data yayasan.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
