@extends('layouts.app')

@section('title', 'FAQ - Peduli Donasi')

@section('content')
    <section class="pd-page-hero">
        <div class="container">
            <span class="pd-eyebrow">FAQ</span>
            <h1>Pertanyaan yang sering ditanyakan.</h1>
            <p>Temukan jawaban tentang alur donasi barang, yayasan, pengiriman, dan pengelolaan akun.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            <div class="accordion pd-faq" id="faqAccordion">
                @forelse($faq as $f)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeading{{ $f->id }}">
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $f->id }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faqCollapse{{ $f->id }}">
                                {{ $f->title }}
                            </button>
                        </h2>
                        <div id="faqCollapse{{ $f->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="faqHeading{{ $f->id }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                {{ $f->description }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="pd-empty-state">FAQ belum tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
