@extends('layouts.app')

@section('title', 'Forum - Peduli Donasi')

@section('content')
    <section class="pd-page-hero">
        <div class="container">
            <span class="pd-eyebrow">Forum</span>
            <h1>Ruang diskusi donatur dan yayasan.</h1>
            <p>Bagikan pengalaman, pertanyaan, dan ide untuk membuat donasi barang lebih tepat sasaran.</p>
            @auth
                <div class="mt-3">
                    <button class="btn pd-btn-light" data-bs-toggle="modal" data-bs-target="#discussionModal">
                        <i class="fa-solid fa-plus me-2"></i>Buat Diskusi
                    </button>
                </div>
            @endauth
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            <div class="pd-forum-filter">
                <a href="{{ route('forum') }}" class="pd-forum-filter__item {{ empty($selectedTheme) ? 'active' : '' }}">Semua</a>
                @foreach($themeOptions as $themeKey => $theme)
                    <a href="{{ route('forum', ['theme' => $themeKey]) }}" class="pd-forum-filter__item {{ $selectedTheme === $themeKey ? 'active' : '' }}">
                        <i class="fa-solid {{ $theme['icon'] }}"></i>{{ $theme['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="pd-forum-list">
                @forelse($discussions as $discussion)
                    <a href="{{ route('forumDetail') }}?id={{ $discussion->id }}" class="pd-forum-card">
                        <div class="pd-forum-avatar">
                            <img src="{{ $discussion->user->image ? \App\Support\MediaUrl::storage($discussion->user->image, 'images/noUserimage.png') : asset('/storage/images/noUserimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noUserimage.png') }}'" alt="{{ $discussion->user->name }}">
                        </div>
                        <div>
                            <div class="pd-forum-badge-row">
                                <span class="pd-forum-theme-badge">
                                    <i class="fa-solid {{ $discussion->themeIcon() }}"></i>{{ $discussion->themeLabel() }}
                                </span>
                                <span class="pd-forum-role-badge {{ $discussion->user->roleBadgeClass() }}">
                                    {{ $discussion->user->roleLabel() }}
                                </span>
                            </div>
                            <h2>{{ $discussion->title }}</h2>
                            <div class="pd-forum-meta">
                                <span>{{ $discussion->user->name }}</span>
                                <span class="time-ago">{{ $discussion->created_at }}</span>
                            </div>
                            <p>{{ \Illuminate\Support\Str::limit($discussion->discussion_text, 180) }}</p>
                            <span class="pd-comment-count"><i class="fa-solid fa-comment me-1"></i>{{ $discussion->discussionDetail->count() }} komentar</span>
                        </div>
                    </a>
                @empty
                    <div class="pd-empty-state">Belum ada diskusi. Jadilah yang pertama membuka percakapan.</div>
                @endforelse
            </div>
        </div>
    </section>

    <div class="modal fade" id="discussionModal" tabindex="-1" role="dialog" aria-labelledby="discussionModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="discussionModalTitle">Tambahkan Diskusi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <form class="p-3" method="post" id="formInputDiscussion" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="title">Judul Diskusi</label>
                            <input class="form-control" id="title" name="title" placeholder="Masukkan judul diskusi" required>
                        </div>
                        <div class="form-group pt-3">
                            <label for="theme">Tema Forum</label>
                            <select class="form-select" id="theme" name="theme" required>
                                @foreach($themeOptions as $themeKey => $theme)
                                    <option value="{{ $themeKey }}">{{ $theme['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group pt-3">
                            <label for="discussion_text">Isi Diskusi</label>
                            <textarea class="form-control" id="discussion_text" name="discussion_text" placeholder="Tulis isi diskusi" rows="3" required></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" form="formInputDiscussion" class="btn button1" id="submitDiscussionButton">Kirim Diskusi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function(e) {
            @auth()
                $('#formInputDiscussion').on('submit', function(e) {
                    e.preventDefault();
                    const submitButton = $('#submitDiscussionButton');
                    submitButton.prop('disabled', true).text('Mengirim...');

                    var formData = new FormData(this);

                    $.ajax({
                        type: 'POST',
                        url: "{{ route('storeForum') }}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: (data) => {
                            if(data.success) {
                                swal.fire({
                                    title: 'Diskusi Berhasil Dibuat',
                                    text: data.message,
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then((result) => {
                                    if(result.isConfirmed) {
                                        $('#discussionModal').modal('hide');
                                        location.reload();
                                    }
                                });
                            } else {
                                swal.fire({
                                    title: 'Diskusi Gagal Dibuat',
                                    text: data.message,
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: () => {
                            swal.fire({
                                title: 'Diskusi Gagal Dibuat',
                                text: 'Periksa kembali judul dan isi diskusi.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    }).always(() => {
                        submitButton.prop('disabled', false).text('Kirim Diskusi');
                    });
                });
            @endauth
        });
    </script>
@endsection
