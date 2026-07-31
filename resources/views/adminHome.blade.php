@extends('layouts.app')

@section('title', 'Super Admin - Dashboard')

@section('content')
    <section class="pd-page-hero pd-admin-hero">
        <div class="container">
            <span class="pd-eyebrow">Super Admin</span>
            <h1>Dashboard Super Admin</h1>
            <p>Pantau data utama website, kelola konten, dan tinjau pendaftaran yayasan dari satu tempat.</p>
        </div>
    </section>

    <section class="pd-section">
        <div class="container">
            <div class="pd-dashboard-stat-grid mb-4">
                @foreach($dashboardStats ?? [] as $stat)
                    <a class="pd-dashboard-stat" href="{{ $stat['url'] }}" aria-label="Buka {{ $stat['label'] }}">
                        <div class="pd-dashboard-stat__icon">
                            <i class="fa-solid {{ $stat['icon'] }}"></i>
                        </div>
                        <div>
                            <span>{{ $stat['label'] }}</span>
                            <strong>{{ $stat['value'] }}</strong>
                            <p>{{ $stat['hint'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="pd-dashboard-actions-grid mb-4">
                @foreach($quickActions ?? [] as $action)
                    <a class="pd-dashboard-action" href="{{ $action['url'] }}">
                        <i class="fa-solid {{ $action['icon'] }}"></i>
                        <span>{{ $action['label'] }}</span>
                        <p>{{ $action['description'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="pd-panel" id="approval-yayasan">
                <div class="pd-panel-header">
                    <div>
                        <span class="pd-eyebrow">Menunggu Review</span>
                        <h2>Approval Yayasan</h2>
                    </div>
                </div>
                <div class="pd-table-wrap">
                    <table id="tbYayasan" class="table table-hover align-middle w-100">
                        <thead>
                        <tr>
                            <th scope="col">Nama Staff</th>
                            <th scope="col">Nama Yayasan</th>
                            <th scope="col">Kota</th>
                            <th scope="col">Alamat</th>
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
            $('#tbYayasan').DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('listApprovalYayasan') }}" + "?status=new"
                },
                columns: [
                    {data: 'user_name', title: 'Staff Yayasan'},
                    {data: 'yayasan_name', title: 'Nama Yayasan'},
                    {data: 'kota', title: 'Kota'},
                    {data: 'alamat', title: 'Alamat'},
                    {
                        data: 'id',
                        title: 'Aksi',
                        render: function (data, type, row) {
                            return '<a href="{{ route('adminViewYayasan') }}' + '?id=' + data + '" class="btn btn-sm button1" data-bs-placement="top" title="Lihat"><i class="nav-icon fas fa-eye"></i></a>';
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
