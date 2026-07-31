@extends('layouts.app')

@section('title', 'Admin - Donasi Barang')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Donasi</span>
            <h1>Donasi Barang</h1>
            <p>Pantau transaksi donasi barang yang dikirim donatur ke yayasan.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            <div class="pd-panel">
                <div class="pd-panel-header">
                    <div>
                        <span class="pd-eyebrow">Data Donasi</span>
                        <h2>Riwayat Donasi Barang</h2>
                    </div>
                    <a href="{{ route('adminHome') }}" class="btn pd-btn-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                @forelse($donations as $donation)
                    <article class="pd-donation-admin-card">
                        <img src="{{ $donation->image1 ? \App\Support\MediaUrl::storage($donation->image1) : asset('/storage/images/noimage.png') }}"
                             onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'"
                             alt="{{ $donation->deskripsi_barang }}">
                        <div class="pd-donation-admin-card__body">
                            <div class="pd-donation-admin-card__head">
                                <div>
                                    <span>{{ optional($donation->created_at)->format('d M Y') }}</span>
                                    <h3>{{ $donation->tujuan_donasi }}</h3>
                                </div>
                                <strong>{{ $donation->status }}</strong>
                            </div>
                            <p>{{ $donation->deskripsi_barang }}</p>
                            <div class="pd-donation-admin-meta">
                                <div>
                                    <span>Donatur</span>
                                    <strong>{{ $donation->nama_pengirim }}</strong>
                                </div>
                                <div>
                                    <span>Yayasan</span>
                                    <strong>{{ optional($donation->yayasan)->name ?? 'Yayasan tidak tersedia' }}</strong>
                                </div>
                                <div>
                                    <span>Jumlah</span>
                                    <strong>{{ $donation->jumlah_barang }} barang</strong>
                                </div>
                                <div>
                                    <span>Kurir / Resi</span>
                                    <strong>{{ $donation->nama_kurir ?: 'Belum tersedia' }}{{ $donation->resi_kurir ? ' / ' . $donation->resi_kurir : '' }}</strong>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="pd-empty-state">Belum ada transaksi donasi barang.</div>
                @endforelse

                <div class="mt-4">
                    {{ $donations->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
