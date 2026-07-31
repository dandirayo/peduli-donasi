@extends('layouts.app')

@section('title', 'Profil Donatur - Peduli Donasi')

@section('content')
    <section class="pd-dashboard-page">
        <div class="container">
            <div class="pd-dashboard-heading">
                <span class="pd-eyebrow">Profil Donatur</span>
                <h1>Kelola profil dan pantau riwayat donasi.</h1>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <aside class="pd-profile-card">
                        <img class="pd-profile-avatar" src="{{ $user->image ? \App\Support\MediaUrl::storage($user->image, 'images/noUserimage.png') : asset('/storage/images/noUserimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noUserimage.png') }}'" alt="{{ $user->name }}">
                        <h2>{{ $user->name }}</h2>
                        <p>{{ $user->email }}</p>
                        <div class="pd-profile-meta">
                            <div>
                                <i class="fa-solid fa-phone"></i>
                                <span>{{ $user->phone ?? '-' }}</span>
                            </div>
                            <div>
                                <i class="fa-solid fa-heart"></i>
                                <span>{{ $donationPoints }} donasi selesai</span>
                            </div>
                        </div>
                        <button class="btn button1 w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fa-solid fa-pencil me-2"></i>Ubah Profil
                        </button>
                    </aside>
                </div>

                <div class="col-lg-8">
                    <section class="pd-panel">
                        <div class="pd-panel-header">
                            <div>
                                <span class="pd-eyebrow">Riwayat</span>
                                <h2>Histori Donasi</h2>
                            </div>
                            <a href="{{ route('yayasanList') }}" class="btn pd-btn-secondary">Donasi Lagi</a>
                        </div>

                        @forelse($user->donation as $donation)
                            <article class="pd-history-item">
                                <img src="{{ $donation->image1 ? \App\Support\MediaUrl::storage($donation->image1) : asset('/storage/images/noimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $donation->deskripsi_barang }}">
                                <div>
                                    <h3>{{ optional($donation->yayasan)->name ?? 'Yayasan tidak tersedia' }}</h3>
                                    <span>{{ optional($donation->created_at)->format('d M Y') }}</span>
                                    <p>{{ $donation->deskripsi_barang }}</p>
                                    <p id="donation-history-alamat-{{ $donation->id }}" class="d-none">{{ optional($donation->yayasan)->address }}</p>
                                </div>
                                <div class="pd-history-action">
                                    @if(in_array($donation->status, [
                                        \App\Utils\PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI,
                                        \App\Utils\PeduliDonasiConstants::DONASI_STATUS_MENUNGGU_RESSI_LEGACY,
                                        \App\Utils\PeduliDonasiConstants::DONASI_STATUS_KURIR_PENDING,
                                    ], true))
                                        <button id="button-donasi-history-{{ $donation->id }}" class="button-history-donasi btn button1" data-bs-toggle="modal" data-bs-target="#modal-input-resi" data-donation-id="{{ $donation->id }}">Masukkan Resi</button>
                                    @else
                                        <span class="pd-status-badge">{{ $donation->status }}</span>
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="pd-empty-state">
                                Belum ada riwayat donasi. Mulai pilih yayasan untuk menyalurkan barang layak pakai.
                            </div>
                        @endforelse
                    </section>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modal-input-resi" tabindex="-1" role="dialog" aria-labelledby="modal-input-resiTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-input-resiLongTitle">Masukkan Resi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form id="formInputSubmitResi" class="p-3">
                        @csrf
                        <div class="form-group">
                            <label for="modal-input-resi-text-alamat-yayasan">Alamat Yayasan</label>
                            <p id="modal-input-resi-text-alamat-yayasan" class="pd-readonly-note">Alamat yayasan</p>
                        </div>

                        <div class="form-group pt-3">
                            <label for="resi_kurir">Nomor Resi</label>
                            <input type="text" class="form-control" id="resi_kurir" name="resi_kurir" placeholder="Masukkan nomor resi" required>
                        </div>

                        <div class="form-group pt-3">
                            <label for="nama_kurir">Nama Kurir</label>
                            <input type="text" class="form-control" id="nama_kurir" name="nama_kurir" placeholder="Masukkan nama kurir" required>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputSubmitResi" class="btn button1" id="submitResiButton">Simpan Resi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalTitle">Ubah Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form class="px-3 pb-3" id="formInputEditProfile" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="image">Foto Profil</label>
                            <div class="parent5" style="padding-top: 5px">
                                <div class="imageContainer">
                                    <div class="addImage centerItem">
                                        <div class="overlay">
                                            <img src="{{ $user->image ? \App\Support\MediaUrl::storage($user->image) : asset('/storage/images/noimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="newImage w-100 h-100" style="object-fit: cover">
                                        </div>
                                        <div class="imageHover centerItem parent5">
                                            <button type="button" class="btn btn-primary editImage">
                                                <i class="fa-solid fa-pen-to-square" onclick="changeImage(this)"></i>
                                            </button>
                                        </div>

                                        <div style="font-size: 40px; line-height: 1; color: grey">
                                            <i class="fa-solid fa-image"></i>
                                        </div>

                                        <div style="font-size: 13px; color: gray">Foto Profil</div>
                                    </div>
                                    <input class="form-control d-none inputImage" onchange="changeImage(this)" id="image" name="image" type="file" accept="image/*">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-3">
                            <label for="name">Nama</label>
                            <input class="form-control" id="name" name="name" placeholder="Masukkan nama" value="{{ $user->name }}">
                        </div>
                        <div class="form-group pt-3">
                            <label for="email">Alamat Email</label>
                            <input class="form-control" id="email" name="email" type="email" placeholder="Masukkan email" value="{{ $user->email }}">
                        </div>
                        <div class="form-group pt-3">
                            <label for="phone">Nomor Telepon</label>
                            <input class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon" value="{{ $user->phone }}">
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputEditProfile" class="btn button1" id="submitProfileButton">Simpan Profil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/donasiDetail.js') }}" defer></script>
@endsection

@section('js')
    <script>
        $(document).ready(function(e) {
            var donationId = -1;

            $('.button-history-donasi').each(function(i, obj) {
                obj.addEventListener('click', () => {
                    donationId = $(this).data('donation-id');
                    var stringAlamatId = '#donation-history-alamat-' + donationId;
                    $('#modal-input-resi-text-alamat-yayasan')[0].innerText = $(stringAlamatId)[0].innerText;
                })
            });

            $('#formInputSubmitResi').on('submit', function(e) {
                e.preventDefault();
                const submitButton = $('#submitResiButton');
                submitButton.prop('disabled', true).text('Menyimpan...');

                var formData = new FormData(this);
                formData.append('donation_id', donationId);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('donasiUpdateStatus') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Input Resi Berhasil',
                                text: data.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            swal.fire({
                                title: 'Input Resi Gagal',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: () => {
                        swal.fire({
                            title: 'Input Resi Gagal',
                            text: 'Periksa kembali nama kurir dan nomor resi.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                }).always(() => {
                    submitButton.prop('disabled', false).text('Simpan Resi');
                });
            });

            $('#formInputEditProfile').on('submit', function (e) {
                e.preventDefault();
                const submitButton = $('#submitProfileButton');
                submitButton.prop('disabled', true).text('Menyimpan...');

                $('#image').prop('disabled', false);

                var formData = new FormData(this);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('updateProfileDonatur') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Update Profil Berhasil',
                                text: data.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                    $('#editProfileModal').modal('hide')
                                    location.reload();
                                }
                            });
                        } else {
                            swal.fire({
                                title: 'Update Profil Gagal',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: () => {
                        swal.fire({
                            title: 'Update Profil Gagal',
                            text: 'Periksa kembali data profil yang Anda isi.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                }).always(() => {
                    submitButton.prop('disabled', false).text('Simpan Profil');
                });
            });
        });
    </script>
@endsection
