@extends('layouts.app')

@section('title', $yayasan->name . ' - Peduli Donasi')

@section('content')
    <div class="container py-4 donationDetailPage">
        <div class="row g-4">
            <div class="col-sm-12 col-lg-9 donationContent">
                <div class="leftBorder foundation-header foundation-header-modern">
                    <div class="foundation-header-logo">
                        <img src="{{ \App\Support\MediaUrl::storage($yayasan->logo) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="Logo {{ $yayasan->name }}">
                    </div>
                    <div class="foundation-header-copy">
                        <span class="pd-eyebrow">Yayasan Terverifikasi</span>
                        <h1>{{ $yayasan->name }}</h1>
                        <p>{{ $yayasan->city }} &middot; {{ $yayasan->contact }}</p>
                    </div>
                </div>
                <div id="carouselExampleControls" class="carousel slide mb-3 mt-3 foundation-carousel" data-bs-ride="carousel" >
                    <div class="carousel-inner">
                        @if($yayasan->programYayasan->count() || $yayasan->activityYayasan->count())
                            @if($yayasan->programYayasan->count())
                                @foreach($yayasan->programYayasan as $key => $programYayasan)
                                    <div class="carousel-item {{ $key==0 ? 'active' : '' }}">
                                        <img src="{{ \App\Support\MediaUrl::storage($programYayasan->image) }}" class="border15 foundation-carousel-img" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $programYayasan->title }}">
                                    </div>
                                @endforeach
                            @endif
                            @if($yayasan->activityYayasan->count())
                                @foreach($yayasan->activityYayasan as $key => $activityYayasan)
                                    <div class="carousel-item {{ ($yayasan->programYayasan->count()==0 && $key==0 ? 'active' : '') }}">
                                        <img src="{{ \App\Support\MediaUrl::storage($activityYayasan->image) }}" class="border15 foundation-carousel-img" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $activityYayasan->title }}">
                                    </div>
                                @endforeach
                            @endif
                        @else
                            <div class="carousel-item active">
                                <img src="{{ asset('/storage/images/noimage.png') }}" class="border15 foundation-carousel-img" alt="Belum ada foto program atau aktivitas">
                            </div>
                        @endif
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sebelumnya</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Berikutnya</span>
                    </a>
                </div>
                <div class="mb-5">
                    <ul class="nav nav-tabs nav-fill"  role="tablist">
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
                    </ul>

                    <div class="tab-content foundation-tab-content mt-3" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-about" role="tabpanel" aria-labelledby="pills-about-tab">
                            <div class="foundation-text-panel">
                                <h3>Tentang {{ $yayasan->name }}</h3>
                                <p>{{ $yayasan->description }}</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-programme" role="tabpanel" aria-labelledby="pills-programme-tab">
                            @if($yayasan->programYayasan->count())
                                <div class="foundation-list">
                                    @foreach($yayasan->programYayasan as $programYayasan)
                                        <article class="foundation-media-card">
                                            <img src="{{ \App\Support\MediaUrl::storage($programYayasan->image) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $programYayasan->title }}">
                                            <div>
                                                <span>Program Yayasan</span>
                                                <h3>{{ $programYayasan->title }}</h3>
                                                <p>{{ $programYayasan->description }}</p>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <div class="pd-empty-state">Program yayasan belum tersedia.</div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="pills-activity" role="tabpanel" aria-labelledby="pills-activity-tab">
                            @if($yayasan->activityYayasan->count())
                                <div class="foundation-list">
                                    @foreach($yayasan->activityYayasan as $activityYayasan)
                                        <article class="foundation-media-card">
                                            <img src="{{ \App\Support\MediaUrl::storage($activityYayasan->image) }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noimage.png') }}'" alt="{{ $activityYayasan->title }}">
                                            <div>
                                                <span>Aktivitas Yayasan</span>
                                                <h3>{{ $activityYayasan->title }}</h3>
                                                <p>{{ $activityYayasan->description }}</p>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <div class="pd-empty-state">Aktivitas yayasan belum tersedia.</div>
                            @endif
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
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-lg-3 donationSidebar">
                <aside class="donationMenu leftBorder">
                    <div class="pt-4">
                        <h4>Tujuan Donasi</h4>
                        <div id="donationPurposeText" class="hideOverflowTextDonationText">
                            {{ $yayasan->donation_purposes }}
                        </div>
                    </div>
                    <div class="py-4">
                        <h4>Kategori Donasi</h4>

                        <div style="display: flex; gap: 10px;" class="mb-3 flex-wrap">
                            @if($yayasan->kategoriDonasiYayasan !== null)
                                @foreach($yayasan->kategoriDonasiYayasan as $kdy)
                                    @if($kdy !== null && $kdy->kategoriDonasi !== null)
                                        <div class="circleIcon {{ $kdy->kategoriDonasi->css_class_name_color }}">
                                            <i class="fa-solid  {{ $kdy->kategoriDonasi->css_class_name_icon }}">
                                            </i>
                                            {{ $kdy->kategoriDonasi->name }}
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        @auth()
                            @if(Auth::user()->role_id==2)
                                <button type="button" class="btn w-100 button1" data-bs-toggle="modal" data-bs-target="#exampleModalCenter">Donasi Barang</button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn w-100 button1">Masuk untuk Donasi</a>
                        @endauth
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @auth()
        @if(Auth::user()->role_id==2)
            <!-- Modal -->
            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Form Donasi Barang</h5>


                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <form class="p-3" method="post" id="formInputDonation" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="image1">Foto Barang</label>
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
                                                    Foto Utama
                                                </div>

                                            </div>
                                            <input class="form-control d-none inputImage" onchange="changeImage(this)" id="image1" name="image1" type="file" accept="image/*" required>
                                        </div>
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
                                                    Foto Tambahan
                                                </div>

                                            </div>
                                            <input class="form-control d-none inputImage" onchange="changeImage(this)" id="image2" name="image2" type="file" accept="image/*">
                                        </div>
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
                                                    Foto Tambahan
                                                </div>

                                            </div>
                                            <input class="form-control d-none inputImage" onchange="changeImage(this)" id="image3" name="image3" type="file" accept="image/*">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group pt-3">
                                    <label for="nama_pengirim">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" placeholder="Masukkan nama lengkap" required>
                                </div>

                                <div class="form-group pt-3">
                                    <label for="alamat_pengirim">Alamat Pengirim</label>
                                    <input type="text" class="form-control" id="alamat_pengirim" name="alamat_pengirim" placeholder="Masukkan alamat pengirim" required>
                                </div>

                                <div class="form-group pt-3">
                                    <label for="no_tlp_pengirim">Nomor Telepon</label>
                                    <input type="text" class="form-control" id="no_tlp_pengirim" name="no_tlp_pengirim" placeholder="Masukkan nomor telepon" required>
                                </div>
                                <div class="form-group pt-3">
                                    <label for="exampleFormControlSelect1">Tujuan Donasi</label>
                                    <select class="form-select" id="tujuan_donasi" name="tujuan_donasi" required>
                                        <option>Amal</option>
                                        <option>Pendidikan</option>
                                        <option>Kebutuhan harian</option>
                                        <option>Kegiatan sosial</option>
                                        <option>Bantuan darurat</option>
                                    </select>
                                </div>

                                <div class="form-group pt-3">
                                    <label for="exampleFormControlSelect1">Kondisi Barang</label>
                                    <select class="form-select" id="kondisi_barang" name="kondisi_barang" required>
                                        <option>Baru</option>
                                        <option>Bekas</option>
                                    </select>
                                </div>
                                <div class="form-group pt-3">
                                    <label for="exampleFormControlInput1">Jumlah Barang</label>
                                    <input type="number" class="form-control" value="1" min="1" id="jumlah_barang" name="jumlah_barang">
                                </div>
                                <div class="form-group pt-3">
                                    <label for="exampleFormControlTextarea1">Deskripsi Barang</label>
                                    <textarea class="form-control" id="deskripsi_barang" name="deskripsi_barang" placeholder="Ceritakan jenis, ukuran, dan catatan kondisi barang" rows="3" required></textarea>
                                </div>

                                <br>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" form="formInputDonation" class="btn button1" id="submitDonationButton">Kirim Donasi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth
@endsection

@section('js')
    <script src="{{ asset('js/donasiDetail.js') }}" defer></script>
    <script>
        $(document).ready(function(e) {
            @auth()
                @if(Auth::user()->role_id==2)
                    $('#formInputDonation').on('submit', function (e) {
                        e.preventDefault();
                        const submitButton = $('#submitDonationButton');
                        submitButton.prop('disabled', true).text('Mengirim...');

                        $('#image1').prop('disabled', false);
                        $('#image2').prop('disabled', false);
                        $('#image3').prop('disabled', false);

                        var formData = new FormData(this);
                        formData.append('yayasan_id', {{ $yayasan->id }});

                        $.ajax({
                            type: 'POST',
                            url: "{{ route('donateYayasan') }}",
                            data: formData,
                            cache: false,
                            contentType: false,
                            processData: false,
                            success: (data) => {
                                if(data.success) {
                                    swal.fire({
                                        title: 'Donasi Berhasil',
                                        text: data.message,
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if(result.isConfirmed) {
                                            window.location.replace("{{ route('profileDonatur') }}");
                                        }
                                    });
                                } else {
                                    swal.fire({
                                        title: 'Donasi Gagal',
                                        text: data.message,
                                        icon: 'error',
                                        confirmButtonText: 'OK'
                                    }).then((result) => {
                                        if(result.isConfirmed) {
                                        }
                                    });
                                }
                            },
                            error: (data) => {
                                submitButton.prop('disabled', false).text('Kirim Donasi');
                                let message = 'Periksa kembali data donasi yang Anda isi.';
                                if(data.responseJSON && data.responseJSON.message) {
                                    message = data.responseJSON.message;
                                }

                                swal.fire({
                                    title: 'Donasi Gagal',
                                    text: message,
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        }).always(() => {
                            submitButton.prop('disabled', false).text('Kirim Donasi');
                        });
                    })
                @endif
            @endauth
        })
    </script>
@endsection
