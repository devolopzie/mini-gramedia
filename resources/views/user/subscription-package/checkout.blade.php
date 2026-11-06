@extends('layout.app')

@push('styles')
<style>
    .checkout-card {
        border: 1px solid #eef0f3;
        border-radius: 12px;
        background: #fff;
    }
    .instruction-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 10px;
        font-size: 0.85rem;
        color: #6c757d;
    }
    .step-number {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #495057;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    {{-- Alert Pesan Error jika ada --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible mb-4 shadow-sm" role="alert">
            <div class="d-flex">
                <i class="fa-solid fa-circle-exclamation fs-3 me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif

    {{-- Judul Halaman Sesuai Screenshot --}}
    <h3 class="fw-bold text-dark mb-4">Pembayaran</h3>

    <div class="row g-4">
        {{-- Kolom Kiri: Scan QRCode & Petunjuk Pembayaran --}}
        <div class="col-lg-8">
            <div class="checkout-card p-4 p-md-5 text-center h-100 d-flex flex-column justify-content-between">
                <div>
                    <h3 class="fw-bold text-dark mb-2">Scan QRCode</h3>
                    <p class="text-secondary small mb-4">
                        Gunakan aplikasi e-wallet atau m-banking Anda untuk memindai kode di bawah ini.
                    </p>

                    <div class="d-flex justify-content-center my-3">
                        {!! QrCode::size(260)->generate($package->id) !!}
                    </div>
                </div>

                {{-- Petunjuk Langkah Pembayaran --}}
                <div class="text-start mt-4 pt-3 border-top">
                    <span class="fw-bold text-dark d-block mb-3 small">
                        <i class="fa-solid fa-circle-info text-primary me-1"></i> Petunjuk Pembayaran:
                    </span>
                    <div class="instruction-step">
                        <span class="step-number">1</span>
                        <span>Buka aplikasi E-Wallet (GoPay, OVO, Dana, ShopeePay) atau M-Banking Anda.</span>
                    </div>
                    <div class="instruction-step">
                        <span class="step-number">2</span>
                        <span>Pilih menu <strong>Scan QR / QRIS</strong>, lalu arahkan kamera ponsel Anda ke kode QR di atas.</span>
                    </div>
                    <div class="instruction-step">
                        <span class="step-number">3</span>
                        <span>Periksa nominal harga, lalu klik tombol <strong>Bayar Sekarang</strong> untuk menyelesaikan aktivasi langganan.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail Pembelian & Form Pembayaran --}}
        <div class="col-lg-4">
            <div class="checkout-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    {{-- Header Card --}}
                    <h4 class="fw-bold text-dark mb-4" style="font-size: 1.05rem;">Detail Pembelian</h4>

                    {{-- Informasi Pembeli / Akun --}}
                    <div class="d-flex justify-content-between text-secondary mb-3 small">
                        <span>Pembeli</span>
                        @auth
                            <span class="fw-bold text-dark">{{ Auth::user()->name }}</span>
                        @else
                            <span class="badge bg-warning-lt text-warning">Belum Login</span>
                        @endauth
                    </div>

                    {{-- Nama Paket & Durasi --}}
                    <div class="d-flex justify-content-between text-secondary mb-3 small">
                        <span>Paket Langganan</span>
                        <span class="fw-bold text-dark text-uppercase">{{ $package->name }}</span>
                    </div>

                    <div class="d-flex justify-content-between text-secondary mb-3 small">
                        <span>Masa Berlaku</span>
                        <span class="text-dark">30 Hari</span>
                    </div>

                    <div class="d-flex justify-content-between text-secondary mb-3 small">
                        <span>Metode Pembayaran</span>
                        <span class="badge bg-blue-lt">QRIS / E-Wallet</span>
                    </div>

                    <div class="d-flex justify-content-between text-secondary mb-4 small">
                        <span>Total Item</span>
                        <span class="text-dark">1</span>
                    </div>

                    {{-- Sub Total Section --}}
                    <div class="mb-4 pt-3 border-top">
                        <span class="fw-semibold text-dark d-block mb-3 small">Sub Total</span>
                        <div class="d-flex justify-content-between text-secondary mb-2 small">
                            <span>Total Harga</span>
                            <span>Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary small">
                            <span>Total Diskon</span>
                            <span>Rp 0</span>
                        </div>
                    </div>

                    {{-- Total Bayar --}}
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top mb-4">
                        <span class="fw-bold text-dark small">Total Bayar</span>
                        <span class="fw-bold text-primary fs-3">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Form Submit Bayar Sekarang --}}
                <div class="mt-auto">
                    <form action="{{ route('subscription-package.payment', $package->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                            <i class="fa-solid fa-check me-1"></i> Bayar Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
