@extends('layout.app')

@push('styles')
<style>
    .form-selectgroup-label {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        background-color: #fff;
    }
    .form-selectgroup-input:checked + .form-selectgroup-label {
        border-color: #206bc4;
        background-color: #f8fbff;
        box-shadow: 0 0 0 2px rgba(32, 107, 196, 0.2);
    }
    .page-body-detail {
        padding-bottom: 90px;
    }
</style>
@endpush

@section('content')
<form action="{{ route('carts.store') }}" method="POST">
    @csrf
    <input type="hidden" name="book_id" value="{{ $book->id }}">
<div class="page-body page-body-detail">
    <div class="container-xl pb-5 bg-white p-3">
        @if ($errors->any())
            <div class="alert alert-danger mb-3" role="alert">
                {{ $errors->first() }}
            </div>
        @endif
        <div class="row g-4">

            <!-- Kolom Gambar Produk (Kiri) -->
            <div class="col-lg-5 col-md-6">
                <div class="card border-0 shadow-sm">
                    <!-- Preview Gambar Utama -->
                    <div class="text-center rounded bg-light p-4 mb-3"
                        style="min-height: 380px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ asset($book->cover) }}" alt="{{ $book->title }}"
                            class="img-fluid rounded shadow-sm" style="max-height: 350px; object-fit: contain;">
                    </div>
                </div>
            </div>

            <!-- Kolom Informasi Produk (Kanan) -->
            <div class="col-lg-7 col-md-6">
                <h1 class="h2 font-weight-bold text-dark mb-0">
                    {{ $book->title }}
                </h1>

                <!-- Opsi Pembelian -->
                <div class="mb-4 mt-3">
                    <label class="form-label font-weight-bold text-muted small uppercase mb-2">Opsi Pembelian</label>
                    <div class="row g-2">
                        @foreach ($book->subscriptionPackageBooks as $subscriptionPackageBook)
                            @if ($subscriptionPackageBook->subscriptionPackage)
                                <div class="col-auto">
                                    <label class="form-selectgroup-item">
                                        <input type="radio" name="purchase_option"
                                            value="{{ $subscriptionPackageBook->subscription_package_id }}"
                                            data-price="{{ $subscriptionPackageBook->subscriptionPackage->price }}"
                                            class="form-selectgroup-input">
                                        <span class="form-selectgroup-label text-start p-3" style="min-width: 150px;">
                                            <span class="text-secondary small d-block mb-1">{{ $subscriptionPackageBook->subscriptionPackage->name }}</span>
                                            <span class="fw-bold fs-3 text-dark d-block">Rp{{ number_format($subscriptionPackageBook->subscriptionPackage->price, 0, ',', '.') }}</span>
                                        </span>
                                    </label>
                                </div>
                            @endif
                        @endforeach
                        <div class="col-auto">
                            <label class="form-selectgroup-item">
                                <input type="radio" name="purchase_option"
                                    value="satuan"
                                    data-price="{{ $book->price }}"
                                    class="form-selectgroup-input" checked>
                                <span class="form-selectgroup-label text-start p-3" style="min-width: 150px;">
                                    <span class="text-secondary small d-block mb-1">Satuan</span>
                                    <span class="fw-bold fs-3 text-dark d-block">Rp{{ number_format($book->price, 0, ',', '.') }}</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Banner Aplikasi Gramedia Digital -->
                <div class="p-3 rounded-3 mb-4" style="background-color: #f8fafc; border: 1px solid #eef2f6;">
                    <p class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">
                        Konten ini dapat dibaca melalui aplikasi Gramedia Digital
                    </p>
                    <p class="text-muted small mb-3">
                        Download aplikasi Gramedia Digital yang tersedia di seluruh perangkat iOS dan Android
                    </p>
                    <div class="d-flex gap-2">
                        <a href="https://play.google.com" target="_blank" class="btn btn-dark btn-sm px-3 py-2 rounded-2 d-inline-flex align-items-center">
                            Google Play
                        </a>
                        <a href="https://apple.com/app-store" target="_blank" class="btn btn-dark btn-sm px-3 py-2 rounded-2 d-inline-flex align-items-center">
                            App Store
                        </a>
                    </div>
                </div>

                <!-- Deskripsi Buku -->
                <div class="mb-4">
                    <h3 class="fw-bold text-dark mb-2" style="font-size: 1.1rem;">Deskripsi</h3>
                    <div id="book-description-text" class="text-muted" style="line-height: 1.7; font-size: 0.92rem; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;">
                        {!! $book->description !!}
                    </div>
                    @if(strlen(strip_tags($book->description)) > 150)
                        <a href="javascript:void(0)" id="btn-toggle-description" class="text-primary text-decoration-none small fw-semibold mt-1 d-inline-block">
                            Baca Selengkapnya
                        </a>
                    @endif
                </div>

                <!-- Informasi Buku -->
                <div class="mb-4">
                    <h3 class="fw-bold text-dark mb-3" style="font-size: 1.1rem;">Informasi Buku</h3>
                    <div class="row g-3" style="font-size: 0.92rem;">
                        <div class="col-md-6">
                            <div class="d-flex mb-2">
                                <span class="text-muted" style="width: 110px;">Bahasa</span>
                                <span class="me-2">:</span>
                                <span class="text-dark fw-medium">{{ $book->language ?? 'Indonesia' }}</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-muted" style="width: 110px;">Penerbit</span>
                                <span class="me-2">:</span>
                                <span class="text-dark fw-medium">{{ $book->publisher ?? 'Gramedia' }}</span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-muted" style="width: 110px;">Penulis</span>
                                <span class="me-2">:</span>
                                <span class="text-dark fw-medium">{{ $book->writer ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex mb-2">
                                <span class="text-muted" style="width: 120px;">Tanggal Rilis</span>
                                <span class="me-2">:</span>
                                <span class="text-dark fw-medium">
                                    {{ $book->release_date ? \Carbon\Carbon::parse($book->release_date)->translatedFormat('d F Y') : '-' }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-muted" style="width: 120px;">Halaman</span>
                                <span class="me-2">:</span>
                                <span class="text-dark fw-medium">{{ $book->page_of_book }} Halaman</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Sticky Bottom Bar -->
<div class="fixed-bottom bg-white border-top py-3 shadow-sm" style="z-index: 1030;">
    <div class="container-xl d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset($book->cover) }}" alt="{{ $book->title }}" class="rounded shadow-sm" style="width: 44px; height: 56px; object-fit: cover;">
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $book->title }}</div>
                <div class="fw-bold text-dark fs-4" id="sticky-bottom-price">
                    Rp{{ number_format($book->price, 0, ',', '.') }}
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="submit" name="action" value="add_to_cart" class="btn btn-outline-primary px-4 py-2 fw-semibold">
                Tambah ke Keranjang
            </button>
            <button type="submit" name="action" value="buy_now" class="btn btn-primary px-4 py-2 fw-semibold">
                Beli Sekarang
            </button>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle dynamic price based on selected purchase option
        const radioOptions = document.querySelectorAll('input[name="purchase_option"]');
        const bottomPriceEl = document.getElementById('sticky-bottom-price');

        radioOptions.forEach(radio => {
            radio.addEventListener('change', function () {
                if (this.checked) {
                    const price = parseFloat(this.getAttribute('data-price')) || 0;
                    bottomPriceEl.innerText = 'Rp' + price.toLocaleString('id-ID');
                }
            });
        });

        // Toggle Baca Selengkapnya / Tutup for description
        const btnToggleDesc = document.getElementById('btn-toggle-description');
        const descEl = document.getElementById('book-description-text');
        if (btnToggleDesc && descEl) {
            let isExpanded = false;
            btnToggleDesc.addEventListener('click', function () {
                isExpanded = !isExpanded;
                if (isExpanded) {
                    descEl.style.display = 'block';
                    btnToggleDesc.innerText = 'Tutup';
                } else {
                    descEl.style.display = '-webkit-box';
                    btnToggleDesc.innerText = 'Baca Selengkapnya';
                }
            });
        }
    });
</script>
@endpush
