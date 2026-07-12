@extends('layouts.app')

@section('title', 'Masuk - Peduli Donasi')

@section('content')
    <section class="pd-auth-page">
        <div class="pd-auth-card">
            <div class="pd-auth-card__intro">
                <span class="pd-eyebrow">Selamat datang</span>
                <h1>Masuk untuk melanjutkan donasi barang.</h1>
                <p>Pantau status donasi, kelola profil, dan terhubung dengan yayasan tepercaya.</p>
            </div>
            <div class="pd-auth-card__form">
                <h2>Masuk</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" name="password" required autocomplete="current-password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    @if (Route::has('password.request'))
                        <div class="mb-4">
                            <a class="pd-inline-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                        </div>
                    @endif

                    <button type="submit" class="btn w-100 button1 mb-3">Masuk</button>
                    <p class="pd-auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
                </form>
            </div>
        </div>
    </section>
@endsection
