@extends('layout.app')

@push('styles')
<style>
    .banner-package {
        background: linear-gradient(135deg, #fdfbfd 0%, #f6eaf7 50%, #fbf5fc 100%);
        border-radius: 16px;
        position: relative;
        overflow: hidden;
    }
    .book-card {
        border: 1px solid #eef0f3;
        border-radius: 14px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #fff;
    }
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .search-pill-input {
        border-radius: 50px;
        padding-left: 2.5rem;
        border: 1px solid #dfe3e8;
        background-color: #fff;
        height: 42px;
    }
    .search-pill-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #8c98a4;
    }
    .badge-sub {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 4px;
        background-color: #f1f3f5;
        color: #6c757d;
    }
</style>
@endpush

@section('content')
<div class="container py-4">

    {{-- 1. Banner Detail Paket Langganan (Persis Desain Screenshot) --}}
    <div class="banner-package mb-4 shadow-sm">
        <div class="row align-items-center g-0 p-4 p-md-5">
            {{-- Kolase Cover Buku di Kiri --}}
            <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center position-relative" style="height: 200px;">
                @if ($books->count() > 0)
                    @foreach ($books->take(4) as $idx => $b)
                        <img src="{{ asset($b->cover) }}" alt="Cover" class="rounded shadow-sm position-absolute"
                            style="width: 105px; height: 150px; object-fit: cover; 
                                   transform: rotate({{ ($idx * 14) - 20 }}deg) translate({{ ($idx * 40) - 60 }}px, {{ ($idx % 2 == 0 ? -12 : 12) }}px); 
                                   z-index: {{ $idx + 1 }};">
                    @endforeach
                @else
                    <div class="d-flex align-items-center justify-content-center text-muted">
                        <i class="fa-solid fa-book-open fa-4x opacity-25"></i>
                    </div>
                @endif
            </div>

            {{-- Info Nama Paket & Deskripsi di Kanan --}}
            <div class="col-md-7 text-center text-md-start ps-md-4">
                <h1 class="display-5 fw-bold text-uppercase mb-2" 
                    style="color: {{ $package->color ? $package->color : '#bf3fb5' }}; letter-spacing: 0.5px;">
                    {{ $package->name }}
                </h1>
                <p class="text-secondary fs-3 mb-0" style="max-width: 580px; line-height: 1.5;">
                    {{ $package->description ?? 'Cocok untuk penikmat cerita yang menggugah emosi dan menghidupkan imajinasi' }}
                </p>
            </div>
        </div>
    </div>

    {{-- 2. Section Nama Paket, Harga, dan Tombol Langganan Sekarang --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-2">
        <h2 class="fw-bold text-dark m-0">{{ $package->name }}</h2>

        <div class="d-flex align-items-center gap-3 mt-3 mt-md-0">
            <div class="d-flex align-items-center gap-2">
                <span class="fs-2 fw-bold text-dark">Rp{{ number_format($package->price, 0, ',', '.') }}</span>
                {{-- Badge Diskon Opsional / Dummy Coretan khas Gramedia --}}
                <span class="badge bg-danger-lt text-danger" style="font-size: 0.75rem;">20%</span>
                <span class="text-muted text-decoration-line-through small">
                    Rp{{ number_format($package->price * 1.25, 0, ',', '.') }}
                </span>
            </div>
            <a href="{{ route('subscription-package.checkout', $package->id) }}" class="btn btn-primary rounded-pill px-4 fw-bold">
                Langganan Sekarang
            </a>
        </div>
    </div>

    {{-- 3. Search Bar Rounded ("Cari dalam paket ini") --}}
    <div class="row justify-content-end mb-4">
        <div class="col-md-5 col-lg-4">
            <form method="GET" action="{{ route('subscription-package.show', $package->id) }}">
                <div class="position-relative">
                    <i class="fa-solid fa-magnifying-glass search-pill-icon"></i>
                    <input type="text"
                        name="search"
                        class="form-control search-pill-input"
                        placeholder="Cari dalam paket ini"
                        value="{{ request('search') }}"
                        onchange="this.form.submit()" />
                </div>
            </form>
        </div>
    </div>

    {{-- 4. Daftar Buku dalam Paket Langganan --}}
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 row-cols-xl-7 g-3">
        @forelse ($books as $book)
            <div class="col">
                <div class="book-card p-2 h-100 d-flex flex-column">
                    {{-- Cover Buku --}}
                    <div class="mb-2 overflow-hidden rounded text-center">
                        <img src="{{ asset($book->cover) }}"
                             alt="{{ $book->title }}"
                             class="rounded w-100"
                             style="height: 185px; object-fit: cover;" />
                    </div>

                    {{-- Badges (PDF, Usia) --}}
                    <div class="d-flex gap-1 mb-2">
                        <span class="badge-sub"><i class="fa-solid fa-file-pdf me-1"></i>PDF</span>
                        <span class="badge-sub">17+</span>
                    </div>

                    {{-- Penulis & Judul Buku --}}
                    <div class="mt-auto">
                        <small class="text-muted d-block text-truncate mb-1" style="font-size: 0.75rem;" title="{{ $book->writer }}">
                            {{ $book->writer }}
                        </small>
                        <span class="fw-bold text-dark d-block text-truncate" style="font-size: 0.85rem;" title="{{ $book->title }}">
                            {{ $book->title }}
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center w-100">
                <div class="p-5 bg-white rounded-3 border">
                    <i class="fa-solid fa-book-open fa-3x text-muted mb-3 d-block"></i>
                    <h4 class="text-dark">Tidak ada buku ditemukan</h4>
                    @if(request('search'))
                        <p class="text-muted small">Tidak ada buku dengan kata kunci "<strong>{{ request('search') }}</strong>" dalam paket ini.</p>
                        <a href="{{ route('subscription-package.show', $package->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            Reset Pencarian
                        </a>
                    @else
                        <p class="text-muted small">Belum ada buku yang ditautkan ke paket langganan ini.</p>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
