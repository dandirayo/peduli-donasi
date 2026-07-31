@extends('layouts.app')

@section('title', 'Detail Forum - Peduli Donasi')

@section('content')
    <section class="pd-dashboard-page">
        <div class="container">
            <article class="pd-forum-detail-card">
                <div class="pd-forum-detail-header">
                    <span class="pd-eyebrow">Diskusi</span>
                    <div class="pd-forum-badge-row">
                        <span class="pd-forum-theme-badge">
                            <i class="fa-solid {{ $discussion->themeIcon() }}"></i>{{ $discussion->themeLabel() }}
                        </span>
                        <span class="pd-forum-role-badge {{ $discussion->user->roleBadgeClass() }}">
                            {{ $discussion->user->roleLabel() }}
                        </span>
                    </div>
                    <h1>{{ $discussion->title }}</h1>
                    <div class="pd-forum-meta">
                        <span>{{ $discussion->user->name }}</span>
                        <span class="time-ago">{{ $discussion->created_at }}</span>
                    </div>
                </div>

                <p class="pd-forum-body">{{ $discussion->discussion_text }}</p>

                <div class="pd-comment-section">
                    <h2>Komentar ({{ $discussion->discussionDetail->count() }})</h2>

                    @foreach($discussion->discussionDetail as $discussionDetail)
                        <div class="pd-comment-item">
                            <img src="{{ $discussionDetail->user->image ? \App\Support\MediaUrl::storage($discussionDetail->user->image, 'images/noUserimage.png') : asset('/storage/images/noUserimage.png') }}" onerror="this.onerror=null; this.src='{{ asset('/storage/images/noUserimage.png') }}'" alt="{{ $discussionDetail->user->name }}">
                            <div>
                                <div class="pd-comment-head">
                                    <strong>{{ $discussionDetail->user->name }}</strong>
                                    <span class="pd-forum-role-badge {{ $discussionDetail->user->roleBadgeClass() }}">
                                        {{ $discussionDetail->user->roleLabel() }}
                                    </span>
                                </div>
                                <span class="time-ago">{{ $discussionDetail->created_at }}</span>
                                <p>{{ $discussionDetail->discussion_text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @auth
                    <form class="pd-comment-form" method="post" id="formInputComment" enctype="multipart/form-data">
                        @csrf
                        <label for="discussion_text">Tambah Komentar</label>
                        <textarea id="discussion_text" name="discussion_text" class="form-control" rows="4" placeholder="Tulis komentar Anda"></textarea>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" form="formInputComment" class="btn button1">Kirim Komentar</button>
                        </div>
                    </form>
                @else
                    <div class="pd-empty-state">
                        Silakan masuk untuk menambahkan komentar.
                    </div>
                @endauth
            </article>
        </div>
    </section>
@endsection

@section('js')
    <script>
        $(document).ready(function(e) {
            @auth()
            $('#formInputComment').on('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(this);
                formData.append('discussion_id', {{ $discussion->id }})

                $.ajax({
                    type: 'POST',
                    url: "{{ route('storeForumDetail') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.success) {
                            swal.fire({
                                title: 'Komentar Berhasil Dibuat',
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
                                title: 'Komentar Gagal Dibuat',
                                text: data.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: () => {
                        swal.fire({
                            title: 'Komentar Gagal Dibuat',
                            text: 'Periksa kembali isi komentar.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
            @endauth
        });
    </script>
@endsection
