@extends('layouts.app')

@section('title', 'Admin - Artikel')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Admin</span>
            <h1>Manajemen Artikel</h1>
            <p>Kelola artikel edukasi dan inspirasi untuk halaman publik Peduli Donasi.</p>
            <div class="mt-3">
                <a href="{{ route('adminArticleNew') }}" class="btn pd-btn-light">
                    <i class="fa-solid fa-plus me-2"></i>Tambah Artikel
                </a>
            </div>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <div class="pd-panel">
                <div class="pd-panel-header">
                    <div>
                        <span class="pd-eyebrow">Konten</span>
                        <h2>Daftar Artikel</h2>
                    </div>
                </div>
                <div class="pd-table-wrap">
                    <table id="tbArtikel" class="table table-hover align-middle w-100">
                        <thead>
                        <tr>
                            <th scope="col">Judul Artikel</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Tanggal Dibuat</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </section>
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
            $('#tbArtikel').DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('listArticleAdmin') }}"
                },
                columnDefs: [
                    { "width": "22%", "targets": 0 }
                ],
                columns: [
                    {data: 'title', title: 'Judul Artikel'},
                    {
                        data: 'description',
                        title: 'Deskripsi',
                        render: function (data, type, row) {
                            return '<p class="hideOverflowText2 mb-0">' + data + '</p>';
                        }
                    },
                    {data: 'created_at', title: 'Tanggal Dibuat'},
                    {
                        data: 'id',
                        title: 'Aksi',
                        render: function (data, type, row) {
                            return '<a href="{{ route('adminArticleDetail') }}' + '?id=' + data + '" class="btn btn-sm button1" data-bs-placement="top" title="Edit"><i class="nav-icon fas fa-pen"></i></a>';
                        },
                        orderable: false,
                        searchable: false,
                        className: 'action-col text-nowrap'
                    }
                ]
            });
        });
    </script>
@endsection
