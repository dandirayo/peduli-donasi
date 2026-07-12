@extends('layouts.app')

@section('title', 'Daftar - Peduli Donasi')

@section('content')
    <section class="pd-auth-page">
        <div class="pd-auth-card">
            <div class="pd-auth-card__intro">
                <span class="pd-eyebrow">Bergabung</span>
                <h1>Buat akun untuk mulai menyalurkan kebaikan.</h1>
                <p>Pilih peran sebagai donatur atau yayasan, lalu gunakan platform untuk mengelola donasi barang.</p>
            </div>
            <div class="pd-auth-card__form">
                <h2>Daftar</h2>
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autocomplete="name" autofocus>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required autocomplete="tel">

                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role_id" class="form-label">Daftar Sebagai</label>
                        <select class="form-select" id="role_id" name="role_id">
                            <option value="2">Donatur</option>
                            <option value="3">Yayasan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" name="password" required autocomplete="new-password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password-confirm" class="form-label">Konfirmasi Kata Sandi</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn w-100 button1 mb-3">Daftar</button>
                    <p class="pd-auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
                </form>
            </div>
        </div>
    </section>
@endsection
