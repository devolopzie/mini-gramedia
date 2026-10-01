@extends('layout.app')

@section('content')
<div class="container py-4">
    {{-- Breadcrumb Navigasi --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.paket-langganan.index') }}">Paket Langganan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Paket</li>
        </ol>
    </nav>

    <div class="card mt-2 mx-auto shadow-sm border-0" style="max-width: 600px;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h3 class="card-title m-0 fw-bold text-dark">Tambah Paket Langganan</h3>
            <a href="{{ route('admin.paket-langganan.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.paket-langganan.store') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Paket</label>
                    <input type="text" name="name" id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}" placeholder="Contoh: Premium, Reguler..." required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Harga Paket (Rp)</label>
                    <input type="number" name="price" id="price"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price') }}" placeholder="Contoh: 49000" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Deskripsi / Durasi Paket</label>
                    <textarea name="description" id="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="3" placeholder="Contoh: Berlaku untuk 30 Hari" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="color" class="form-label fw-bold">Warna Tema Paket</label>
                    <div class="d-flex align-items-center gap-3">
                        <input type="color" name="color" id="color"
                            class="form-control form-control-color @error('color') is-invalid @enderror"
                            value="{{ old('color', '#206bc4') }}" style="width: 60px; height: 40px;" required>
                        <small class="text-secondary">Pilih warna yang akan menjadi tema utama card paket ini.</small>
                    </div>
                    @error('color')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                
                <hr>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-save me-1"></i> Simpan Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
