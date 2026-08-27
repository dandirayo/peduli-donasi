@extends('layouts.app')

@section('title', 'Dashboard Yayasan - Peduli Donasi')

@section('content')
    <section class="pd-dashboard-page">
        <div class="container">
            <div class="pd-foundation-profile-header">
                <div class="pd-foundation-profile-main">
                    <img src="{{ \App\Support\MediaUrl::storage($yayasan->logo) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $yayasan->name }}">
                    <div>
                        <span class="pd-eyebrow">Dashboard Yayasan</span>
                        <h1>{{ $yayasan->name }}</h1>
                        <p>{{ $yayasan->city }} &middot; {{ $yayasan->contact }}</p>
                    </div>
                </div>
                <div class="pd-foundation-profile-actions">
                    <a class="btn pd-btn-secondary" href="{{ route('yayasanDetail', ['id' => $yayasan->id]) }}">
                        <i class="fa-solid fa-eye me-2"></i>Lihat Halaman Publik
                    </a>
                    <button class="btn button1" data-bs-toggle="modal" data-bs-target="#editYayasanModal">
                        <i class="fa-sharp fa-solid fa-pen me-2"></i>Ubah Info Yayasan
                    </button>
                </div>
            </div>

            <div class="pd-mini-stat-grid">
                <div class="pd-mini-stat">
                    <span>Program</span>
                    <strong>{{ $yayasan->programYayasan->count() }}</strong>
                    <p>Konten program yang tampil untuk donatur.</p>
                </div>
                <div class="pd-mini-stat">
                    <span>Aktivitas</span>
                    <strong>{{ $yayasan->activityYayasan->count() }}</strong>
                    <p>Dokumentasi aktivitas yayasan.</p>
                </div>
                <div class="pd-mini-stat">
                    <span>Donasi Masuk</span>
                    <strong>{{ $donationCount ?? 0 }}</strong>
                    <p>Total donasi barang untuk yayasan ini.</p>
                </div>
                <div class="pd-mini-stat">
                    <span>Perlu Diproses</span>
                    <strong>{{ $pendingDonationCount ?? 0 }}</strong>
                    <p>Donasi yang masih menunggu tindak lanjut.</p>
                </div>
            </div>

            <ul class="nav nav-tabs nav-fill pd-profile-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-about-tab" data-bs-toggle="pill" href="#pills-about" role="tab" aria-controls="pills-about" aria-selected="true">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-programme-tab" data-bs-toggle="pill" href="#pills-programme" role="tab" aria-controls="pills-programme" aria-selected="false">Program</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-activity-tab" data-bs-toggle="pill" href="#pills-activity" role="tab" aria-controls="pills-activity" aria-selected="false">Aktivitas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pills-donatur-tab" data-bs-toggle="pill" href="#pills-donatur" role="tab" aria-controls="pills-donatur" aria-selected="false">Donasi Masuk</a>
                </li>
            </ul>

            <div class="tab-content foundation-tab-content mt-3" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-about" role="tabpanel" aria-labelledby="pills-about-tab">
                    <div class="foundation-text-panel">
                        <h3>Tentang {{ $yayasan->name }}</h3>
                        <p>{{ $yayasan->description }}</p>
                        <div class="pd-action-row">
                            <button id="btn-edit-about" class="btn pd-btn-secondary" data-bs-toggle="modal" data-bs-target="#editAboutModal">
                                <i class="fa-sharp fa-solid fa-pen me-2"></i>Ubah Deskripsi
                            </button>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-programme" role="tabpanel" aria-labelledby="pills-programme-tab">
                    <div class="pd-tab-toolbar">
                        <div>
                            <span class="pd-eyebrow">Program</span>
                            <h2>Program Yayasan</h2>
                        </div>
                        <button class="btn button1" data-bs-toggle="modal" data-bs-target="#addProgramModal">
                            <i class="fa-solid fa-plus me-2"></i>Tambah Program
                        </button>
                    </div>
                    <div class="foundation-list">
                        @forelse($yayasan->programYayasan as $programYayasan)
                            <article class="foundation-media-card foundation-manage-card">
                                <img src="{{ \App\Support\MediaUrl::storage($programYayasan->image) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $programYayasan->title }}">
                                <div>
                                    <span>Program Yayasan</span>
                                    <h3>{{ $programYayasan->title }}</h3>
                                    <p>{{ $programYayasan->description }}</p>
                                </div>
                                <div class="pd-card-actions">
                                    <button id="btn-edit-program#{{ $programYayasan->id }}" class="btn btn-outline-primary btn-edit-program" data-bs-toggle="modal" data-bs-target="#editProgramModal" aria-label="Ubah program"><i class="fa-sharp fa-solid fa-pen"></i></button>
                                    <button id="btn-delete-program#{{ $programYayasan->id }}" class="btn btn-outline-danger btn-delete-program" aria-label="Hapus program"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </article>
                        @empty
                            <div class="pd-empty-state">Program yayasan belum tersedia.</div>
                        @endforelse
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-activity" role="tabpanel" aria-labelledby="pills-activity-tab">
                    <div class="pd-tab-toolbar">
                        <div>
                            <span class="pd-eyebrow">Aktivitas</span>
                            <h2>Aktivitas Yayasan</h2>
                        </div>
                        <button class="btn button1" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                            <i class="fa-solid fa-plus me-2"></i>Tambah Aktivitas
                        </button>
                    </div>
                    <div class="foundation-list">
                        @forelse($yayasan->activityYayasan as $activityYayasan)
                            <article class="foundation-media-card foundation-manage-card">
                                <img src="{{ \App\Support\MediaUrl::storage($activityYayasan->image) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $activityYayasan->title }}">
                                <div>
                                    <span>Aktivitas Yayasan</span>
                                    <h3>{{ $activityYayasan->title }}</h3>
                                    <p>{{ $activityYayasan->description }}</p>
                                </div>
                                <div class="pd-card-actions">
                                    <button id="btn-edit-activity#{{ $activityYayasan->id }}" class="btn btn-outline-primary btn-edit-activity" data-bs-toggle="modal" data-bs-target="#editActivityModal" aria-label="Ubah aktivitas"><i class="fa-sharp fa-solid fa-pen"></i></button>
                                    <button id="btn-delete-activity#{{ $activityYayasan->id }}" class="btn btn-outline-danger btn-delete-activity" aria-label="Hapus aktivitas"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </article>
                        @empty
                            <div class="pd-empty-state">Aktivitas yayasan belum tersedia.</div>
                        @endforelse
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                    <div class="foundation-contact-grid">
                        <div class="foundation-contact-item">
                            <i class="fa fa-location-dot"></i>
                            <span>Alamat</span>
                            <strong>{{ $yayasan->address }}</strong>
                        </div>
                        <div class="foundation-contact-item">
                            <i class="fa-solid fa-phone"></i>
                            <span>Nomor Telepon</span>
                            <strong>{{ $yayasan->contact }}</strong>
                        </div>
                        <div class="foundation-contact-item">
                            <i class="fa-solid fa-money-check"></i>
                            <span>Rekening Donasi</span>
                            <strong>{{ $yayasan->bank_name }} {{ $yayasan->bank_number }}</strong>
                            <small>a/n {{ $yayasan->bank_owner }}</small>
                        </div>
                    </div>
                    <div class="pd-action-row">
                        <button class="btn pd-btn-secondary" data-bs-toggle="modal" data-bs-target="#editContactModal">
                            <i class="fa-sharp fa-solid fa-pen me-2"></i>Ubah Kontak
                        </button>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-donatur" role="tabpanel" aria-labelledby="pills-donatur-tab">
                    <div class="pd-tab-toolbar">
                        <div>
                            <span class="pd-eyebrow">Donatur</span>
                            <h2>Daftar Donasi Masuk</h2>
                        </div>
                    </div>
                    <div class="pd-table-wrap">
                        <table id="tbDonatur" class="table table-hover align-middle w-100">
                            <thead>
                            <tr>
                                <th scope="col">Gambar</th>
                                <th scope="col">Deskripsi Barang</th>
                                <th scope="col">Kondisi Barang</th>
                                <th scope="col">Jumlah Barang</th>
                                <th scope="col">Nama Pengirim</th>
                                <th scope="col">Kurir</th>
                                <th scope="col">Resi</th>
                                <th scope="col">Status Pengiriman</th>
                                <th scope="col">Aksi</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Add Program -->
    <div class="modal fade" id="addProgramModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Tambah Program Baru</h5>


                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="px-3 pb-3" id="formInputAddProgram" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Input Gambar</label>
                            <div class="parent5" style="padding-top: 5px">

                                <div class="imageContainer">
                                    <div class="addImage centerItem">
                                        <div class="overlay">
                                            <img src="" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="newImage w-100 h-100" style="object-fit: cover">
                                        </div>
                                        <div class="imageHover centerItem parent5">
                                            <button type="button" class="btn btn-primary editImage">
                                                <i class="fa-solid fa-pen-to-square" onclick="changeImage(this)"></i>
                                            </button>

{{--                                            <button type="button" class="btn btn-danger fullOpacity removeImage">--}}
{{--                                                <i class="fa-sharp fa-solid fa-trash"></i>--}}
{{--                                            </button>--}}
                                        </div>

                                        <div style="font-size: 40px; line-height: 1; color: grey">
                                            <i class="fa-solid fa-image"></i>
                                        </div>

                                        <div  style="font-size: 13px; color: gray">
                                            Gambar Utama
                                        </div>

                                    </div>
                                    <input id="image-add-program" name="image" class="form-control d-none inputImage" onchange="changeImage(this)" name="profile_image" type="file">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlInput1">Judul Program</label>
                            <input class="form-control" name="title" id="title-add-program" placeholder="Judul Program">
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlTextarea1">Deskripsi Program</label>
                            <textarea class="form-control" name="description"  id="description-add-program" placeholder="Deskripsi Program" rows="3"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputAddProgram" class="btn button1">Tambahkan Program</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Add Activity -->
    <div class="modal fade" id="addActivityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Tambah Aktivitas Baru</h5>


                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="px-3 pb-3" id="formInputAddActivity" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Input Gambar</label>
                            <div class="parent5" style="padding-top: 5px">

                                <div class="imageContainer">
                                    <div class="addImage centerItem">
                                        <div class="overlay">
                                            <img src="" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="newImage w-100 h-100" style="object-fit: cover">
                                        </div>
                                        <div class="imageHover centerItem parent5">
                                            <button type="button" class="btn btn-primary editImage">
                                                <i class="fa-solid fa-pen-to-square" onclick="changeImage(this)"></i>
                                            </button>

{{--                                            <button type="button" class="btn btn-danger fullOpacity removeImage">--}}
{{--                                                <i class="fa-sharp fa-solid fa-trash"></i>--}}
{{--                                            </button>--}}
                                        </div>

                                        <div style="font-size: 40px; line-height: 1; color: grey">
                                            <i class="fa-solid fa-image"></i>
                                        </div>

                                        <div  style="font-size: 13px; color: gray">
                                            Gambar Utama
                                        </div>

                                    </div>
                                    <input class="form-control d-none inputImage" onchange="changeImage(this)" name="image" id="image-add-activity" type="file">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlInput1">Judul Aktivitas</label>
                            <input class="form-control" name="title" id="title-add-activity" placeholder="Judul Aktivitas">
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlTextarea1">Deskripsi Aktivitas</label>
                            <textarea class="form-control" name="description"  id="description-add-activity" placeholder="Deskripsi Aktivitas" rows="3"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputAddActivity" class="btn button1">Tambahkan Aktivitas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Activity -->
    <div class="modal fade" id="editActivityModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ubah Aktivitas</h5>


                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="px-3 pb-3" id="formInputEditActivity" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="id" id="id-edit-activity" value="-1" class="d-none">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Input Gambar</label>
                            <div class="parent5" style="padding-top: 5px">

                                <div class="imageContainer">
                                    <div class="addImage centerItem">
                                        <div class="overlay">
                                            <img id="img-edit-activity" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="newImage w-100 h-100" style="object-fit: cover">
                                        </div>
                                        <div class="imageHover centerItem parent5">
                                            <button type="button" class="btn btn-primary editImage">
                                                <i class="fa-solid fa-pen-to-square" onclick="changeImage(this)"></i>
                                            </button>

{{--                                            <button type="button" class="btn btn-danger fullOpacity removeImage">--}}
{{--                                                <i class="fa-sharp fa-solid fa-trash"></i>--}}
{{--                                            </button>--}}
                                        </div>

                                        <div style="font-size: 40px; line-height: 1; color: grey">
                                            <i class="fa-solid fa-image"></i>
                                        </div>

                                        <div  style="font-size: 13px; color: gray">
                                            Gambar Utama
                                        </div>

                                    </div>
                                    <input class="form-control d-none inputImage" onchange="changeImage(this)" name="image" id="image-edit-activity" type="file">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlInput1">Judul Aktivitas</label>
                            <input class="form-control" name="title" id="title-edit-activity" placeholder="Activity Title">
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlTextarea1">Activity Description</label>
                            <textarea class="form-control" name="description"  id="description-edit-activity" placeholder="Activity Description" rows="3"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputEditActivity" class="btn button1">Update Activity</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Program -->
    <div class="modal fade" id="editProgramModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ubah Program</h5>


                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="px-3 pb-3" id="formInputEditProgram" enctype="multipart/form-data">
                        @csrf
                        <input type="text" name="id" id="id-edit-program" value="-1" class="d-none">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Input Gambar</label>
                            <div class="parent5" style="padding-top: 5px">

                                <div class="imageContainer">
                                    <div class="addImage centerItem">
                                        <div class="overlay">
                                            <img id="img-edit-program" src="" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="newImage w-100 h-100" style="object-fit: cover">
                                        </div>
                                        <div class="imageHover centerItem parent5">
                                            <button type="button" class="btn btn-primary editImage">
                                                <i class="fa-solid fa-pen-to-square" onclick="changeImage(this)"></i>
                                            </button>

{{--                                            <button type="button" class="btn btn-danger fullOpacity removeImage">--}}
{{--                                                <i class="fa-sharp fa-solid fa-trash"></i>--}}
{{--                                            </button>--}}
                                        </div>

                                        <div style="font-size: 40px; line-height: 1; color: grey">
                                            <i class="fa-solid fa-image"></i>
                                        </div>

                                        <div  style="font-size: 13px; color: gray">
                                            Gambar Utama
                                        </div>

                                    </div>
                                    <input class="form-control d-none inputImage" onchange="changeImage(this)" name="image" id="image-edit-program" type="file">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlInput1">Judul Program</label>
                            <input class="form-control" name="title" id="title-edit-program" placeholder="Judul Program">
                        </div>
                        <div class="form-group pt-3">
                            <label for="exampleFormControlTextarea1">Deskripsi Program</label>
                            <textarea class="form-control" name="description"  id="description-edit-program" placeholder="Deskripsi Program" rows="3"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputEditProgram" class="btn button1">Ubah Program</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Contact -->
    <div class="modal fade" id="editContactModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ubah Kontak</h5>
                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="p-3" id="formInputEditContact">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="exampleFormControlInput1">Alamat</label>
{{--                            <input class="form-control" name="address" id="address-edit-contact" placeholder="Alamat" value="{{ $yayasan->address }}">--}}
                            <textarea class="form-control" name="address"  id="address-edit-contact" placeholder="Alamat" rows="3">{{ $yayasan->address }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="exampleFormControlInput1">Nomor Telepon</label>
                            <input class="form-control" name="contact" id="contact-edit-program" placeholder="Nomor Telepon" value="{{ $yayasan->contact }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="exampleFormControlInput1">Nama Bank</label>
                            <input class="form-control" name="bank_name" id="bank_name-edit-contact" placeholder="Nama Bank" value="{{ $yayasan->bank_name }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="exampleFormControlInput1">Nomor Rekening</label>
                            <input class="form-control" name="bank_number" id="bank_number-edit-contact" placeholder="Nomor Rekening" value="{{ $yayasan->bank_number }}">
                        </div>

                        <div class="form-group mb-3">
                            <label for="exampleFormControlInput1">Pemilik Rekening</label>
                            <input class="form-control" name="bank_owner" id="bank_owner-edit-contact" placeholder="Pemilik Rekening" value="{{ $yayasan->bank_owner }}">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputEditContact" class="btn button1">Ubah Kontak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit About -->
    <div class="modal fade" id="editAboutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ubah Tentang</h5>


                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="p-3" id="formInputEditAbout">
                        @csrf
                        <div class="form-group pt-3">
                            <label for="exampleFormControlTextarea1">Tentang Yayasan</label>
                            <textarea class="form-control" name="description"  id="description-edit-about" placeholder="Tentang Yayasan" rows="6">{{ $yayasan->description }}</textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputEditAbout" class="btn button1">Ubah Tentang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ubah Info Yayasan -->
    <div class="modal fade" id="editYayasanModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ubah Yayasan</h5>


                    <i class="fa-solid fa-xmark close pointer-event"  data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body">
                    <form class="px-3 pb-3" id="formInputEditYayasan" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="exampleFormControlInput1">Input Logo</label>
                            <div class="parent5" style="padding-top: 5px">

                                <div class="imageContainer">
                                    <div class="addImage centerItem">
                                        <div class="overlay">
                                            <img src="{{ asset('storage/' . $yayasan->logo) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="newImage w-100 h-100" style="object-fit: cover">
                                        </div>
                                        <div class="imageHover centerItem parent5">
                                            <button type="button" class="btn btn-primary editImage">
                                                <i class="fa-solid fa-pen-to-square" onclick="changeImage(this)"></i>
                                            </button>

{{--                                            <button type="button" class="btn btn-danger fullOpacity removeImage">--}}
{{--                                                <i class="fa-sharp fa-solid fa-trash"></i>--}}
{{--                                            </button>--}}
                                        </div>

                                        <div style="font-size: 40px; line-height: 1; color: grey">
                                            <i class="fa-solid fa-image"></i>
                                        </div>

                                        <div  style="font-size: 13px; color: gray">
                                            Gambar Utama
                                        </div>

                                    </div>
                                    <input class="form-control d-none inputImage" onchange="changeImage(this)" name="logo" id="logo-edit-yayasan" type="file">
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-3">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputEditYayasan" class="btn button1">Ubah Yayasan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Donasi Masuk -->
    <div class="modal fade" id="modalDetailDonasi" tabindex="-1" role="dialog" aria-labelledby="modalDetailDonasiTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailDonasiTitle">Detail Donasi Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Nama Donatur</span>
                            <strong id="detail-nama-pengirim" class="fs-6">-</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Nomor Telepon</span>
                            <strong id="detail-telp-pengirim" class="fs-6">-</strong>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Alamat Pengirim</span>
                            <p id="detail-alamat-pengirim" class="mb-0 text-dark">-</p>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Tujuan Donasi</span>
                            <strong id="detail-tujuan-donasi">-</strong>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted small d-block">Jumlah Barang</span>
                            <strong id="detail-jumlah-barang">-</strong>
                        </div>
                        <div class="col-md-3">
                            <span class="text-muted small d-block">Kondisi Barang</span>
                            <strong id="detail-kondisi-barang">-</strong>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Deskripsi Barang</span>
                            <p id="detail-deskripsi-barang" class="bg-light p-3 rounded mb-0">-</p>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Ekspedisi / Kurir</span>
                            <strong id="detail-kurir">-</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small d-block">Nomor Resi</span>
                            <strong id="detail-resi">-</strong>
                        </div>
                        <div class="col-12">
                            <span class="text-muted small d-block">Status Pengiriman</span>
                            <span id="detail-status" class="pd-status-badge">-</span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Foto Barang Donasi</h6>
                    <div class="row g-2" id="detail-images-container">
                        <div class="col-4">
                            <img id="detail-img-1" src="" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="img-fluid rounded border" style="height: 140px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-4">
                            <img id="detail-img-2" src="" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="img-fluid rounded border" style="height: 140px; width: 100%; object-fit: cover;">
                        </div>
                        <div class="col-4">
                            <img id="detail-img-3" src="" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" class="img-fluid rounded border" style="height: 140px; width: 100%; object-fit: cover;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/donasiDetail.js') }}" defer></script>
@endsection

@section('topScript')
    <script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
@endsection

@section('topStyle')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.css"/>
@endsection

@section('js')
    <script>
        $(document).ready(function(e) {
            const noImageSrc = '{{ asset('/storage/images/noimage.png') }}';
            const activeHash = window.location.hash;
            if (activeHash) {
                const tabTrigger = $('.pd-profile-tabs a[href="' + activeHash + '"]');
                if (tabTrigger.length) {
                    $('.pd-profile-tabs .nav-link').removeClass('active').attr('aria-selected', 'false');
                    $('.foundation-tab-content .tab-pane').removeClass('show active');
                    tabTrigger.addClass('active').attr('aria-selected', 'true');
                    $(activeHash).addClass('show active');
                }
            }

            var programList = {};
            var program = {};
            @foreach($yayasan->programYayasan as $programYayasan)
                program = {
                image: '{{ $programYayasan->image }}',
                    title: '{{ $programYayasan->title }}',
                    description: '{{ $programYayasan->description }}'
                }
                programList = {...programList, {{ $programYayasan->id }}: program};
            @endforeach
            $('.btn-edit-program').each(function(i, obj) {
                $(this).on('click', function(e) {

                    var programId = $(this).attr('id');
                    programId = programId.substring(programId.indexOf('#') + 1);

                    var imageSrc = '{{ asset('storage') }}' + '/' + programList[programId].image;
                    $('#img-edit-program').attr('src', imageSrc);
                    $('#img-edit-program').on('error', ()=> {
                        $('#img-edit-program').attr('src', noImageSrc);
                    });
                    $('#title-edit-program').val(programList[programId].title);
                    $('#description-edit-program').val(programList[programId].description);
                    $('#id-edit-program').val(programId);
                });
            });

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success m-1',
                    cancelButton: 'btn btn-danger m-1'
                },
                buttonsStyling: false
            })

            $('.btn-delete-program').each(function(i, obj) {
                $(this).on('click', function(e) {
                    var programId = $(this).attr('id');
                    programId = programId.substring(programId.indexOf('#') + 1);

                    var formData = new FormData();
                    formData.append('id', programId);
                    formData.append('yayasan_id', {{ $yayasan->id }});
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'))

                    swalWithBootstrapButtons.fire({
                        title: 'Konfirmasi Hapus Program',
                        text: 'Anda yakin ingin menghapus program ' + programList[programId].title + '?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                type: 'POST',
                                url: "{{ route('deleteProgramYayasan') }}",
                                data: formData,
                                cache: false,
                                contentType: false,
                                processData: false,
                                success: (data) => {
                                    if(data.success) {
                                        swal.fire({
                                            title: 'Hapus Program Yayasan Berhasil',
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
                                            title: 'Hapus Program Yayasan Gagal',
                                            text: data.message,
                                            icon: 'error',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            if(result.isConfirmed) {
                                            }
                                        });
                                    }
                                }
                            });
                        } else if (
                            result.dismiss === Swal.DismissReason.cancel
                        ) {
                            swalWithBootstrapButtons.fire(
                                'Dibatalkan',
                                'Program Batal Dihapus!',
                                'error'
                            )
                        }
                    })
                })
            });

            var activityList = {};
            var activity = {};
            @foreach($yayasan->activityYayasan as $activityYayasan)
                activity = {
                    image: '{{ $activityYayasan->image }}',
                    title: '{{ $activityYayasan->title }}',
                    description: '{{ $activityYayasan->description }}'
                }
                activityList = {...activityList, {{ $activityYayasan->id }}: activity};
            @endforeach
            $('.btn-edit-activity').each(function(i, obj) {
                $(this).on('click', function(e) {

                    var activityId = $(this).attr('id');
                    activityId = activityId.substring(activityId.indexOf('#') + 1);

                    var imageSrc = '{{ asset('storage') }}' + '/' + activityList[activityId].image;
                    $('#img-edit-activity').attr('src', imageSrc);
                    $('#img-edit-activity').on('error', ()=> {
                        $('#img-edit-activity').attr('src', noImageSrc);
                    });
                    $('#title-edit-activity').val(activityList[activityId].title);
                    $('#description-edit-activity').val(activityList[activityId].description);
                    $('#id-edit-activity').val(activityId);
                });
            });

            $('.btn-delete-activity').each(function(i, obj) {
                $(this).on('click', function(e) {
                    var activityId = $(this).attr('id');
                    activityId = activityId.substring(activityId.indexOf('#') + 1);

                    var formData = new FormData();
                    formData.append('id', activityId);
                    formData.append('yayasan_id', {{ $yayasan->id }});
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'))

                    swalWithBootstrapButtons.fire({
                        title: 'Konfirmasi Hapus Aktivitas',
                        text: 'Anda yakin ingin menghapus aktivitas ' + activityList[activityId].title + '?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Tidak',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                type: 'POST',
                                url: "{{ route('deleteActivityYayasan') }}",
                                data: formData,
                                cache: false,
                                contentType: false,
                                processData: false,
                                success: (data) => {
                                    if(data.success) {
                                        swal.fire({
                                            title: 'Hapus Aktivitas Yayasan Berhasil',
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
                                            title: 'Hapus Aktivitas Yayasan Gagal',
                                            text: data.message,
                                            icon: 'error',
                                            confirmButtonText: 'OK'
                                        }).then((result) => {
                                            if(result.isConfirmed) {
                                            }
                                        });
                                    }
                                }
                            });
                        } else if (
                            result.dismiss === Swal.DismissReason.cancel
                        ) {
                            swalWithBootstrapButtons.fire(
                                'Dibatalkan',
                                'Aktivitas Batal Dihapus!',
                                'error'
                            )
                        }
                    })
                })
            });


            $('#formInputEditAbout').on('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('updateProfileYayasanAbout') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Update Yayasan Berhasil',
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
                                title: 'Update Yayasan Gagal',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            })

            $('#formInputEditContact').on('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('updateProfileYayasanContact') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Update Yayasan Berhasil',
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
                                title: 'Update Yayasan Gagal',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            })

            $('#formInputEditYayasan').on('submit', function(e) {
                e.preventDefault();

                $('#logo-edit-yayasan').prop('disabled', false);

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('updateProfileYayasan') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Update Yayasan Berhasil',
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
                                title: 'Update Yayasan Gagal',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            })

            $('#formInputAddProgram').on('submit', function(e) {
                e.preventDefault();

                $('#image-add-program').prop('disabled', false);

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('storeProgramYayasan') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Program Yayasan Berhasil Ditambahkan',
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
                                title: 'Program Yayasan Gagal Ditambahkan',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            });

            $('#formInputEditProgram').on('submit', function(e) {
                e.preventDefault();

                $('#image-edit-program').prop('disabled', false);

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('updateProgramYayasan') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Program Yayasan Berhasil Diubah',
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
                                title: 'Program Yayasan Gagal Diubah',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            });

            $('#formInputAddActivity').on('submit', function(e) {
                e.preventDefault();

                $('#image-add-activity').prop('disabled', false);

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('storeActivityYayasan') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Aktivitas Yayasan Berhasil Ditambahkan',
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
                                title: 'Aktivitas Yayasan Gagal Ditambahkan',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            })

            $('#formInputEditActivity').on('submit', function(e) {
                e.preventDefault();

                $('#image-edit-activity').prop('disabled', false);

                var formData = new FormData(this);
                formData.append('yayasan_id', {{ $yayasan->id }});

                $.ajax({
                    type: 'POST',
                    url: "{{ route('updateActivityYayasan') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Aktivitas Yayasan Berhasil Diubah',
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
                                title: 'Aktivitas Yayasan Gagal Diubah',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                }
                            });
                        }
                    }
                });
            });

            var donaturTable = $('#tbDonatur').DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('indexDonatur') }}" + "?yayasanId=" + {{ $yayasan->id }}
                },
                columns: [
                    {
                        data: 'gambar',
                        title: 'Gambar',
                        render: function(data, type, row) {
                            return '<img src="{{ asset('storage') }}/' + data + '" onerror="this.onerror=null; this.src=\'{{ asset('/storage/images/noimage.png') }}\' " style="width: 100%; height: 100%; object-fit: cover">';
                        },
                        orderable: false,
                        searchable: false,
                        className: 'action-col text-nowrap'
                    },
                    {data: 'deskripsi_barang', title: 'Deskripsi Barang'},
                    {data: 'kondisi', title: 'Kondisi Barang'},
                    {data: 'jumlah', title: 'Jumlah Barang'},
                    {data: 'nama_pengirim', title: 'Nama Pengirim'},
                    {data: 'kurir', title: 'Kurir'},
                    {data: 'resi', title: 'Resi'},
                    {
                        data: 'status',
                        title: 'Status Pengiriman',
                        render: function(data) {
                            let badgeClass = (data === 'Donasi Selesai' || data === 'Pengiriman Selesai') ? 'bg-success text-white' : 'pd-status-badge';
                            return '<span class="' + badgeClass + ' px-2 py-1 rounded small">' + (data || 'Diproses') + '</span>';
                        }
                    },
                    {
                        data: 'id',
                        title: 'Aksi',
                        orderable: false,
                        searchable: false,
                        className: 'action-col text-nowrap',
                        render: function(data, type, row) {
                            let isDone = (row.status === 'Donasi Selesai' || row.status === 'Pengiriman Selesai');
                            let btnConfirm = isDone ? '' : '<button type="button" class="btn btn-sm button1 me-1 btn-confirm-donasi" data-id="' + data + '" title="Konfirmasi Terima Barang"><i class="fa-solid fa-check me-1"></i>Terima</button>';
                            let rowDataAttr = encodeURIComponent(JSON.stringify(row));
                            let btnDetail = '<button type="button" class="btn btn-sm pd-btn-secondary btn-detail-donasi" data-row="' + rowDataAttr + '" title="Lihat Detail Donasi"><i class="fa-solid fa-eye"></i></button>';
                            return '<div class="d-flex align-items-center">' + btnConfirm + btnDetail + '</div>';
                        }
                    }
                ]
            });

            $(document).on('click', '.btn-detail-donasi', function(e) {
                e.preventDefault();
                let rowData = JSON.parse(decodeURIComponent($(this).data('row')));

                $('#detail-nama-pengirim').text(rowData.nama_pengirim || '-');
                $('#detail-telp-pengirim').text(rowData.no_tlp_pengirim || '-');
                $('#detail-alamat-pengirim').text(rowData.alamat_pengirim || '-');
                $('#detail-tujuan-donasi').text(rowData.tujuan_donasi || '-');
                $('#detail-jumlah-barang').text((rowData.jumlah || '-') + ' barang');
                $('#detail-kondisi-barang').text(rowData.kondisi || '-');
                $('#detail-deskripsi-barang').text(rowData.deskripsi_barang || '-');
                $('#detail-kurir').text(rowData.kurir || 'Belum diinput');
                $('#detail-resi').text(rowData.resi || 'Belum tersedia');
                $('#detail-status').text(rowData.status || '-');

                const baseStorage = '{{ asset('storage') }}/';
                $('#detail-img-1').attr('src', rowData.image1 ? baseStorage + rowData.image1 : noImageSrc);
                $('#detail-img-2').attr('src', rowData.image2 ? baseStorage + rowData.image2 : noImageSrc);
                $('#detail-img-3').attr('src', rowData.image3 ? baseStorage + rowData.image3 : noImageSrc);

                let detailModal = new bootstrap.Modal(document.getElementById('modalDetailDonasi'));
                detailModal.show();
            });

            $(document).on('click', '.btn-confirm-donasi', function(e) {
                e.preventDefault();
                let donationId = $(this).data('id');

                Swal.fire({
                    title: 'Konfirmasi Penerimaan Barang',
                    text: 'Apakah barang donasi ini sudah sampai dan diterima dengan baik oleh yayasan?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Sudah Diterima',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('confirmDonationReceived') }}",
                            data: {
                                _token: '{{ csrf_token() }}',
                                donation_id: donationId
                            },
                            success: (data) => {
                                if (data.success) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: data.message,
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        donaturTable.ajax.reload(null, false);
                                    });
                                } else {
                                    Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
                                }
                            },
                            error: () => {
                                Swal.fire('Gagal', 'Terjadi kesalahan server saat konfirmasi.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
