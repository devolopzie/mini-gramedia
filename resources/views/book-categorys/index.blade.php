@extends('layout.app')

@section('content')
<div class="container py-4">

    {{-- Flash Message Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible mb-4 shadow-sm" role="alert">
            <div class="d-flex">
                <div class="me-2">
                    <i class="fa-solid fa-circle-check fs-3 text-success"></i>
                </div>
                <div>
                    <h4 class="alert-title mb-1">Berhasil!</h4>
                    <div class="text-secondary">{{ session('success') }}</div>
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    {{-- Breadcrumb Navigasi --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Kategori Buku</li>
        </ol>
    </nav>

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title fw-bold text-dark m-0">Kategori Buku</h2>
            <p class="text-secondary small m-0">Kelola semua kategori dan pengelompokan buku</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.kategori-buku.export') }}" class="btn btn-outline-success">
                <i class="fa-solid fa-file-excel me-1"></i> Ekspor Excel
            </a>
            <a href="{{ route('admin.kategori-buku.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Tambah Kategori Buku
            </a>
        </div>
    </div>

    {{-- Tabel Daftar Kategori --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h3 class="card-title m-0 fw-bold text-dark">
                <i class="fa-solid fa-layer-group text-primary me-2"></i> Daftar Kategori
            </h3>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-vcenter card-table table-hover" id="book">
                <thead class="table-light">
                    <tr>
                        <th class="w-1">No</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Buku</th>
                        <th>Tanggal Dibuat</th>
                        <th class="w-1 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#book').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.kategori-buku.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'books_count', name: 'books_count', searchable: false },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                order: [[3, 'desc']]
            });
        });
    </script>

@endpush
