@extends('layout.app')

@push('styles')
<style>
    .profile-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        flex-shrink: 0;
    }
    .status-badge {
        font-size: 0.75rem;
        padding: 4px 10px;
        border-radius: 20px;
        font-weight: 600;
    }
    .status-aktif {
        background-color: #d1fae5;
        color: #065f46;
    }
    .status-kadaluarsa {
        background-color: #fee2e2;
        color: #991b1b;
    }
</style>
@endpush

@section('content')
<div class="container-xl py-4">

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Kolom Kiri: Info Profil & Ringkasan --}}
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="profile-avatar">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="overflow-hidden">
                            <h3 class="mb-1 fw-bold text-truncate">{{ $user->name }}</h3>
                            <span class="badge bg-blue-lt text-blue">
                                {{ ucfirst($user->role ?? 'user') }}
                            </span>
                        </div>
                    </div>

                    <div class="text-secondary small mb-3 text-break">
                        <i class="fa-regular fa-envelope me-1"></i> {{ $user->email }}
                    </div>

                    <hr>

                    <h4 class="text-primary fw-bold mb-3">Profil Summary</h4>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary">Koleksi Buku</span>
                        <span class="badge bg-primary text-white">
                            {{ $bookCount }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary">Langganan</span>
                        <span class="badge bg-success text-white">
                            {{ $subscriptionHistory->count() }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary">Langganan Aktif</span>
                        <span class="badge bg-azure-lt text-azure">
                            {{ $activeSubscriptionCount }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Riwayat Transaksi --}}
        <div class="col-lg-9">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <h3 class="mb-0 fw-bold">
                    <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>
                    Transaksi
                </h3>

                <div style="min-width: 220px;">
                    <label for="transactionType" class="form-label small text-secondary mb-1">Jenis Transaksi</label>
                    <select id="transactionType" class="form-select">
                        <option value="checkout">Checkout</option>
                        <option value="subscription">Langganan</option>
                    </select>
                </div>
            </div>

            {{-- Riwayat Transaksi Buku (Checkout) --}}
            <div id="bookTransactions">
                @forelse($checkouts as $checkout)
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-bold text-dark">{{ $checkout->order_code }}</div>
                                <div class="text-secondary small">
                                    {{ $checkout->created_at->format('d M Y, H:i') }}
                                </div>
                            </div>

                            @if($checkout->status === 'paid')
                                <span class="badge bg-success-lt text-success px-3 py-2">PAID</span>
                            @elseif($checkout->status === 'pending')
                                <span class="badge bg-warning-lt text-warning px-3 py-2">PENDING</span>
                            @elseif($checkout->status === 'expired')
                                <span class="badge bg-danger-lt text-danger px-3 py-2">EXPIRED</span>
                            @else
                                <span class="badge bg-secondary-lt text-secondary px-3 py-2">
                                    {{ strtoupper($checkout->status) }}
                                </span>
                            @endif
                        </div>

                        <div class="card-body">
                            @foreach($checkout->checkoutBooks as $item)
                                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($item->book?->cover)
                                            <img src="{{ asset($item->book->cover) }}"
                                                alt="{{ $item->book->title }}"
                                                class="rounded shadow-sm"
                                                style="width: 48px; height: 64px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ $item->book?->title ?? 'Buku tidak tersedia' }}
                                            </div>
                                            <div class="text-secondary small">
                                                Qty: {{ $item->total_book ?? 1 }}
                                                @if($item->subscriptionPackage)
                                                    <span class="badge bg-blue-lt ms-1">
                                                        Paket: {{ $item->subscriptionPackage->name }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="fw-semibold text-nowrap">
                                        Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach

                            <hr class="my-3">

                            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
                                <div class="text-secondary small">
                                    <div>Total Pembayaran</div>
                                    <div class="text-muted">Metode: {{ $checkout->payment_method ?? '-' }}</div>
                                </div>

                                <div class="text-end">
                                    <div class="h3 mb-2 fw-bold text-dark">
                                        Rp {{ number_format($checkout->total_price ?? 0, 0, ',', '.') }}
                                    </div>
                                    <div class="d-flex justify-content-end gap-2">
                                        @if($checkout->status === 'pending')
                                            <a href="{{ route('checkouts.show', $checkout->id) }}" class="btn btn-primary btn-sm">
                                                Bayar Sekarang
                                            </a>
                                        @endif
                                        <a href="{{ route('checkouts.struk', $checkout->id) }}" class="btn btn-outline-primary btn-sm">
                                            Download PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-5">
                            <i class="fa-solid fa-book-open fa-3x text-muted mb-3 d-block"></i>
                            <h3>Belum Ada Transaksi Buku</h3>
                            <p class="text-secondary mb-3">
                                Riwayat pembelian buku kamu akan muncul di sini.
                            </p>
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                Jelajahi Buku
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Riwayat Paket Langganan --}}
            <div id="subscriptionTransactions" class="d-none">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        @if($subscriptionHistory->isEmpty())
                            <div class="text-center py-5">
                                <i class="fa-regular fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">Belum ada riwayat pembelian paket langganan.</p>
                                <a href="{{ route('home') }}" class="btn btn-primary mt-2">
                                    <i class="fa-solid fa-tag me-1"></i> Lihat Paket Langganan
                                </a>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">#</th>
                                            <th>Nama Paket</th>
                                            <th>Harga</th>
                                            <th>Tanggal Beli</th>
                                            <th>Masa Berlaku</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($subscriptionHistory as $index => $item)
                                            @php
                                                $isAktif = \Carbon\Carbon::parse($item->expired_date)->isFuture();
                                            @endphp
                                            <tr>
                                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="fw-semibold">
                                                        {{ $item->subscriptionPackage->name ?? '-' }}
                                                    </div>
                                                    @if($item->subscriptionPackage && $item->subscriptionPackage->description)
                                                        <small class="text-muted">{{ Str::limit($item->subscriptionPackage->description, 60) }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($item->subscriptionPackage)
                                                        <span class="fw-semibold text-success">
                                                            Rp {{ number_format($item->subscriptionPackage->price, 0, ',', '.') }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</span>
                                                    <br>
                                                    <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }} WIB</small>
                                                </td>
                                                <td>
                                                    <span>{{ \Carbon\Carbon::parse($item->expired_date)->format('d M Y') }}</span>
                                                    <br>
                                                    @if($isAktif)
                                                        <small class="text-success">
                                                            <i class="fa-solid fa-hourglass-half me-1"></i>
                                                            {{ \Carbon\Carbon::now()->diffForHumans(\Carbon\Carbon::parse($item->expired_date), true) }} lagi
                                                        </small>
                                                    @else
                                                        <small class="text-danger">
                                                            Kadaluarsa {{ \Carbon\Carbon::parse($item->expired_date)->diffForHumans() }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($isAktif)
                                                        <span class="status-badge status-aktif">
                                                            <i class="fa-solid fa-circle-check me-1"></i> Aktif
                                                        </span>
                                                    @else
                                                        <span class="status-badge status-kadaluarsa">
                                                            <i class="fa-solid fa-circle-xmark me-1"></i> Kadaluarsa
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white text-muted small py-2 px-4">
                                Total {{ $subscriptionHistory->count() }} transaksi paket langganan
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const transactionType = document.getElementById('transactionType');
        const bookTransactions = document.getElementById('bookTransactions');
        const subscriptionTransactions = document.getElementById('subscriptionTransactions');

        if (transactionType && bookTransactions && subscriptionTransactions) {
            transactionType.addEventListener('change', function () {
                const isCheckout = this.value === 'checkout';
                bookTransactions.classList.toggle('d-none', !isCheckout);
                subscriptionTransactions.classList.toggle('d-none', isCheckout);
            });
        }
    });
</script>
@endpush
