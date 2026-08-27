@extends('layouts.app')

@section('title', 'Detail Approval Yayasan - Peduli Donasi')

@section('content')
    <section class="pd-dashboard-page">
        <div class="container">
            <div class="pd-approval-card">
                <div class="pd-approval-header">
                    <div>
                        <span class="pd-eyebrow">Approval Yayasan</span>
                        <h1>{{ $approvalYayasan->name }}</h1>
                        <p>{{ $approvalYayasan->city }} · {{ $approvalYayasan->contact }}</p>
                    </div>
                    <img src="{{ \App\Support\MediaUrl::storage($approvalYayasan->logo) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $approvalYayasan->name }}">
                </div>

                <form id="formInputApprove" class="pd-approval-grid">
                    @csrf
                    <div class="pd-info-box">
                        <span>Nama Yayasan</span>
                        <strong>{{ $approvalYayasan->name }}</strong>
                    </div>
                    <div class="pd-info-box">
                        <span>Kontak</span>
                        <strong>{{ $approvalYayasan->contact }}</strong>
                    </div>
                    <div class="pd-info-box">
                        <span>Kota</span>
                        <strong>{{ $approvalYayasan->city }}</strong>
                    </div>
                    <div class="pd-info-box pd-info-box-wide">
                        <span>Alamat Lengkap</span>
                        <strong>{{ $approvalYayasan->address }}</strong>
                    </div>
                    <div class="pd-info-box">
                        <span>Bank</span>
                        <strong>{{ $approvalYayasan->bank_name }}</strong>
                    </div>
                    <div class="pd-info-box">
                        <span>Nomor Rekening</span>
                        <strong>{{ $approvalYayasan->bank_number }}</strong>
                    </div>
                    <div class="pd-info-box">
                        <span>Pemilik Rekening</span>
                        <strong>{{ $approvalYayasan->bank_owner }}</strong>
                    </div>
                    <div class="pd-info-box pd-info-box-wide">
                        <span>Tentang Yayasan</span>
                        <p>{{ $approvalYayasan->description }}</p>
                    </div>
                    <div class="pd-info-box pd-info-box-wide">
                        <span>Tujuan Donasi</span>
                        <p>{{ $approvalYayasan->donation_purposes }}</p>
                    </div>
                    <div class="pd-info-box pd-info-box-wide">
                        <span>Kebutuhan Yayasan</span>
                        <div class="pd-category-row mb-0">
                            @if($approvalYayasan->category_food == 1)
                                <span class="pd-status-badge">Makanan</span>
                            @endif
                            @if($approvalYayasan->category_stationary == 1)
                                <span class="pd-status-badge">Alat Tulis</span>
                            @endif
                            @if($approvalYayasan->category_clothes == 1)
                                <span class="pd-status-badge">Pakaian</span>
                            @endif
                        </div>
                    </div>
                    <div class="pd-info-box pd-info-box-wide">
                        <span>Dokumen Yayasan</span>
                        <a download href="{{ \App\Support\MediaUrl::storage($approvalYayasan->yayasan_documents, 'documents/no-document.pdf') }}" class="btn pd-btn-secondary mt-2">
                            <i class="fa-solid fa-download me-2"></i>Unduh Dokumen
                        </a>
                    </div>

                    <div class="pd-approval-actions">
                        <a href="{{ route('adminHome') }}" class="btn btn-secondary">Kembali</a>
                        <button type="button" id="btnDisapproveYayasan" class="btn btn-danger">Tolak Yayasan</button>
                        <button type="submit" form="formInputApprove" class="btn button1">Setujui Yayasan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        $(document).ready(function(e) {
            $('#formInputApprove').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.append('id', {{ $approvalYayasan->id }});

                Swal.fire({
                    title: 'Setujui yayasan ini?',
                    text: 'Data yayasan akan diaktifkan dan dapat menerima donasi.',
                    icon: 'question',
                    showDenyButton: false,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Setujui',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('approveYayasan') }}",
                            data: formData,
                            cache: false,
                            contentType: false,
                            processData: false,
                            success: (data) => {
                                let swalTitle = 'Gagal Menyetujui Registrasi Yayasan';
                                let swalIcon = 'error';
                                if(data.success) {
                                    swalTitle = 'Berhasil Menyetujui Registrasi Yayasan';
                                    swalIcon = 'success';
                                }

                                swal.fire({
                                    title: swalTitle,
                                    text: data.message,
                                    icon: swalIcon,
                                    confirmButtonText: 'OK'
                                }).then((result) => {
                                    if(result.isConfirmed) {
                                        if(data.success) window.location.replace('{{ route('adminHome') }}');
                                    }
                                });
                            },
                            error: () => {
                                swal.fire({
                                    title: 'Gagal Menyetujui Registrasi Yayasan',
                                    text: 'Terjadi kesalahan saat memproses approval.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });

            $('#btnDisapproveYayasan').on('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Tolak pendaftaran yayasan ini?',
                    text: 'Tuliskan alasan penolakan untuk disampaikan ke pendaftar:',
                    input: 'textarea',
                    inputPlaceholder: 'Contoh: Dokumen legalitas tidak terbaca / tidak valid.',
                    inputAttributes: {
                        'aria-label': 'Tuliskan alasan penolakan'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Tolak Pengajuan',
                    confirmButtonColor: '#dc3545',
                    cancelButtonText: 'Batal',
                    inputValidator: (value) => {
                        if (!value || !value.trim()) {
                            return 'Alasan penolakan wajib diisi!';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        let formData = new FormData();
                        formData.append('_token', '{{ csrf_token() }}');
                        formData.append('id', {{ $approvalYayasan->id }});
                        formData.append('comment', result.value.trim());

                        $.ajax({
                            type: 'POST',
                            url: "{{ route('disapproveYayasan') }}",
                            data: formData,
                            cache: false,
                            contentType: false,
                            processData: false,
                            success: (data) => {
                                let swalTitle = 'Gagal Menolak Pengajuan';
                                let swalIcon = 'error';
                                if(data.success) {
                                    swalTitle = 'Pengajuan Yayasan Telah Ditolak';
                                    swalIcon = 'success';
                                }

                                swal.fire({
                                    title: swalTitle,
                                    text: data.message,
                                    icon: swalIcon,
                                    confirmButtonText: 'OK'
                                }).then((res) => {
                                    if(res.isConfirmed) {
                                        if(data.success) window.location.replace('{{ route('adminHome') }}');
                                    }
                                });
                            },
                            error: () => {
                                swal.fire({
                                    title: 'Gagal Menolak Pengajuan',
                                    text: 'Terjadi kesalahan saat memproses penolakan.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
