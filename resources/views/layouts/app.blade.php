@php
    $settings = $siteSettings ?? \App\Models\SiteSetting::defaultValues();
    $siteName = $settings['site_name'] ?? config('app.name', 'Peduli Donasi');
    $metaDescription = $settings['meta_description'] ?? 'Peduli Donasi adalah platform donasi barang yang mempertemukan donatur dengan yayasan tepercaya.';
    $logoPath = $settings['logo_image'] ?? 'LogoGreen.png';
    $currentUser = Auth::user();
    $currentYayasan = null;

    if ($currentUser !== null && (int) $currentUser->role_id === 3) {
        try {
            $currentYayasan = \App\Models\Yayasan::where('user_id', $currentUser->id)->first();
        } catch (\Throwable $e) {
            $currentYayasan = null;
        }
    }
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#168C5B">
    <meta property="og:title" content="{{ $siteName }}">
    <meta property="og:description" content="{{ $metaDescription }}">

    <title>@yield('title', $siteName)</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
    <script src="{{ asset('js/owl.carousel.js') }}" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    @yield('topScript')

    {{-- SweetAlert --}}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!--  Font Awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

    {{--   AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Styles -->
    <link href="{{ URL::asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('css/owl.theme.default.min.css') }}" rel="stylesheet">

    @yield('topStyle')
</head>
<body>
<div id="app">
    <nav class="navbar navbar-expand-md navbar-light sticky-top site-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img id="logoNav" class="d-block" src="{{ \App\Support\MediaUrl::storage($logoPath, 'LogoGreen.png') }}" onerror="this.onerror=null; this.src='{{ asset('storage/LogoGreen.png') }}'" alt="{{ $siteName }}" style="height: 50px">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <!-- Left Side Of Navbar -->
                @if($currentUser !== null && (int) $currentUser->role_id === 1)
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminHome') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminYayasanAccounts') }}">Yayasan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminArticleHome') }}">Artikel</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminDonationHome') }}">Donasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminFaqHome') }}">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminKategoriDonasiHome') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('adminWebsiteSettings') }}">Website</a>
                        </li>
                    </ul>
                @elseif($currentUser !== null && (int) $currentUser->role_id === 3)
                    <ul class="navbar-nav me-auto">
                        @if($currentYayasan === null)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('daftarYayasan') }}">Daftar Yayasan</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profileYayasan') }}">Dashboard Yayasan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profileYayasan') }}#pills-programme">Program</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profileYayasan') }}#pills-activity">Aktivitas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('profileYayasan') }}#pills-donatur">Donasi Masuk</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('forum') }}">Forum</a>
                        </li>
                    </ul>
                @elseif($currentUser !== null && (int) $currentUser->role_id === 2)
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('yayasanList') }}">Cari Yayasan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profileDonatur') }}">Histori Donasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('artikelList') }}">Artikel</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('faq') }}">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('forum') }}">Forum</a>
                        </li>
                    </ul>
                @else
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('yayasanList') }}">Donasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('faq') }}">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('artikelList') }}">Artikel</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('forum') }}">Forum</a>
                        </li>
                    </ul>
                @endif

                <!-- Right Side Of Navbar -->
                <ul class="navbar-nav ms-auto">
                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="userMenuDropdown" class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ $currentUser->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenuDropdown">
                                @if((int) $currentUser->role_id === 2)
                                    <a class="dropdown-item" href="{{ route('profileDonatur')  }}">
                                        Profil Donatur
                                    </a>
                                @elseif((int) $currentUser->role_id === 3)
                                    @if($currentYayasan === null)
                                        <a class="dropdown-item" href="{{ route('daftarYayasan')  }}">
                                            Daftar Yayasan
                                        </a>
                                    @else
                                        <a class="dropdown-item" href="{{ route('profileYayasan')  }}">
                                            Profil Yayasan
                                        </a>
                                    @endif
                                @endif
                                @auth()
                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editPasswordModal">
                                        Ubah Kata Sandi
                                    </button>
                                @endauth
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    Keluar
                                </a>


                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a id="notificationDropdown" class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Buka notifikasi" v-pre>
                                <i class="fa-solid fa-bell"></i>
                                @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                        {{ $unreadNotificationsCount }}
                                    </span>
                                @endif
                            </a>

                            <div class="dropdown-menu dropdown-menu-end pd-notification-menu shadow" aria-labelledby="notificationDropdown" style="width: 320px; max-height: 400px; overflow-y: auto;">
                                <div class="p-2 border-bottom d-flex justify-content-between align-items-center">
                                    <strong class="small text-uppercase">Notifikasi</strong>
                                    @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                        <span class="badge bg-primary rounded-pill">{{ $unreadNotificationsCount }}</span>
                                    @endif
                                </div>
                                @if(isset($userNotifications) && $userNotifications->count())
                                    @foreach($userNotifications as $notif)
                                        <div class="p-3 border-bottom text-wrap">
                                            <div class="fw-bold small text-dark mb-1">{{ $notif->title }}</div>
                                            <div class="text-muted small mb-1">{{ $notif->detail }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                <i class="fa-regular fa-clock me-1"></i>{{ $notif->created_at ? $notif->created_at->diffForHumans() : 'Baru saja' }}
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="p-3 text-center text-muted small">
                                        <i class="fa-regular fa-bell-slash d-block mb-2 text-secondary" style="font-size: 24px;"></i>
                                        Belum ada notifikasi.
                                    </div>
                                @endif
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <main>
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
        @yield('content')
    </main>

    <footer class="site-footer">
        <hr>
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-6 col-xs-12">
                    <p class="copyright-text">&copy; {{ date('Y') }} {{ $siteName }}. {{ $settings['footer_text'] ?? 'Platform donasi barang untuk menghubungkan donatur dan yayasan.' }}</p>
                </div>

                <div class="col-md-4 col-sm-6 col-xs-12">
                    <ul class="social-icons">
                        <li><a href="{{ route('yayasanList') }}" aria-label="Lihat yayasan"><i class="fa-solid fa-hand-holding-heart"></i></a></li>
                        <li><a href="{{ route('artikelList') }}" aria-label="Baca artikel"><i class="fa-solid fa-newspaper"></i></a></li>
                        <li><a href="{{ route('faq') }}" aria-label="Buka FAQ"><i class="fa-solid fa-circle-question"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    @auth()
        <div class="modal fade" id="editPasswordModal" tabindex="-1" aria-labelledby="editPasswordModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editPasswordModalLabel">Ubah Kata Sandi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <form id="formInputChangePassword" class="p-3">
                            @csrf
                            <div class="form-group">
                                <label for="password">Kata sandi lama</label>
                                <input class="form-control" name="password" type="password"  id="password" placeholder="Kata sandi lama" required>
                                <span id="error-password" class="invalid-feedback" role="alert" style="display: none">
                                    <strong></strong>
                                </span>
                            </div>

                            <div class="form-group pt-3">
                                <label for="new_password">Kata sandi baru</label>
                                <input class="form-control" id="new_password" name="new_password" type="password" placeholder="Kata sandi baru" required>
                                <span id="error-new_password" class="invalid-feedback" role="alert" style="display: none">
                                    <strong></strong>
                                </span>
                            </div>

                            <div class="form-group pt-3">
                                <label for="password-confirm">Konfirmasi kata sandi baru</label>
                                <input class="form-control" name="new_password_confirmation" type="password"  id="password-confirm" placeholder="Konfirmasi kata sandi baru" required>
                                <span id="error-new_password_confirmation" class="invalid-feedback" role="alert" style="display: none">
                                    <strong></strong>
                                </span>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" form="formInputChangePassword" class="btn button1">Simpan Kata Sandi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</div>

    <script>
        $(document).ready(function (e) {
            @auth()
                $('#formInputChangePassword').on('submit', function(e) {
                    e.preventDefault();

                    $('.invalid-feedback').each(function () {
                        $(this).css('display', 'none')
                    });
                    $('.form-control').each(function () {
                        $(this).removeClass('is-invalid')
                    });

                    let formData = new FormData(this);

                    $.ajax({
                        type: 'POST',
                        url: "{{ route('changePassword') }}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: (data) => {
                            let swalTitle = 'Gagal Mengubah Kata Sandi';
                            let swalIcon = 'error'
                            if(data.success) {
                                swalTitle = 'Kata Sandi Berhasil Diubah';
                                swalIcon = 'success';
                            }

                            swal.fire({
                                title: swalTitle,
                                text: data.message,
                                icon: swalIcon,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if(result.isConfirmed) {
                                    if(data.success) location.reload();
                                }
                            });
                        },
                        error: (data) => {
                            let responseJSON = data.responseJSON;
                            if(responseJSON != null) {
                                let errors = responseJSON.errors;
                                if(errors != null) {
                                    $.each(errors, function(key, value) {
                                        let errorField = $('#error-' + key);
                                        let inputField = errorField.parent().find('input');

                                        errorField.css('display', 'block');
                                        errorField.find('strong').html(value[0]);
                                        inputField.addClass('is-invalid');
                                    });
                                }
                            }
                        }
                    })
                });
            @endauth
        })
    </script>
    @yield('js')
</body>
</html>
