@extends('layout.app')

@section('content')
    <div class="container my-4">
        <h2 class="fw-bold mb-4">Keranjang Belanja</h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                @if ($carts->isNotEmpty())
                    <div class="card border rounded-3 p-3 mb-3 shadow-sm">
                        <div class="form-check d-flex align-items-center mb-0">
                            <input class="form-check-input me-2" type="checkbox" id="check-all" checked>
                            <label class="form-check-label fw-medium" for="check-all">
                                Pilih Semua (<span id="cart-count">{{ $carts->count() }}</span> Buku Terpilih)
                            </label>
                        </div>
                    </div>
                @endif

                @forelse ($carts as $cart)
                    <div class="card border rounded-3 p-3 mb-3 shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <div class="pt-1">
                                <input class="form-check-input cart-checkbox"
                                    type="checkbox"
                                    value="{{ $cart->id }}"
                                    data-price="{{ $cart->display_price }}"
                                    checked>
                            </div>

                            <img src="{{ asset($cart->book->cover) }}"
                                alt="{{ $cart->book->title }}"
                                class="rounded shadow-sm flex-shrink-0"
                                style="width: 72px; height: 96px; object-fit: cover;">

                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <a href="{{ route('books.show', $cart->book->id) }}" class="text-reset text-decoration-none">
                                            <h3 class="mb-1 fw-bold">{{ $cart->book->title }}</h3>
                                        </a>
                                        <div class="text-secondary small mb-2">{{ $cart->book->writer }}</div>
                                    </div>

                                    <form action="{{ route('carts.destroy', $cart->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus buku ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-ghost-danger btn-sm" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    @if ($cart->subscriptionPackage)
                                        <span class="badge bg-blue-lt">
                                            Paket: {{ $cart->subscriptionPackage->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-lt">Beli Satuan</span>
                                    @endif

                                    @if ($cart->needs_package)
                                        <span class="badge bg-warning-lt text-warning">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                            Paket langganan belum aktif
                                        </span>
                                    @endif
                                </div>

                                <div class="fw-bold text-primary fs-3">
                                    Rp {{ number_format($cart->display_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card border rounded-3 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fa-solid fa-cart-shopping fa-3x text-muted mb-3 d-block"></i>
                            <h3 class="text-dark">Keranjang Belanja Masih Kosong</h3>
                            <p class="text-secondary mb-3">Yuk cari buku favoritmu dan tambahkan ke keranjang!</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">Jelajahi Buku</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="col-lg-4">
                <div class="card border rounded-3 shadow-sm">
                    <div class="card-body">
                        <h3 class="card-title fw-bold mb-3">Ringkasan Belanja</h3>

                        @foreach ($carts as $cart)
                            <div class="summary-row mb-2" data-cart-id="{{ $cart->id }}">
                                <div class="d-flex justify-content-between align-items-start gap-2 small">
                                    <span class="text-secondary text-truncate" style="max-width: 65%;">
                                        {{ $cart->book->title }}
                                    </span>
                                    <span class="fw-medium summary-price">
                                        Rp {{ number_format($cart->display_price, 0, ',', '.') }}
                                    </span>
                                </div>
                                @if ($cart->needs_package)
                                    <div class="package-warning text-warning small mt-1">
                                        * Termasuk pembelian paket {{ $cart->subscriptionPackage?->name }}
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-2 text-secondary">
                            <span>Total Buku</span>
                            <span id="total-count">{{ $carts->count() }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-3">Total Harga</span>
                            <span class="fw-bold text-primary fs-2" id="total-price">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </span>
                        </div>

                        @php
                            $hasCheckoutRoute = \Illuminate\Support\Facades\Route::has('checkouts.store');
                        @endphp

                        <form action="{{ $hasCheckoutRoute ? route('checkouts.store') : '#' }}" method="POST" id="checkout-form">
                            @csrf
                            <div id="checkout-inputs"></div>
                            <button type="submit"
                                id="btn-checkout"
                                class="btn btn-primary w-100 py-2 fw-semibold"
                                {{ ($carts->isEmpty() || !$hasCheckoutRoute) ? 'disabled' : '' }}>
                                {{ $hasCheckoutRoute ? 'Checkout Sekarang' : 'Checkout (Segera Hadir)' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('check-all');
        const checkboxes = Array.from(document.querySelectorAll('.cart-checkbox'));
        const totalPriceText = document.getElementById('total-price');
        const totalCountText = document.getElementById('total-count');
        const cartCount = document.getElementById('cart-count');
        const btnCheckout = document.getElementById('btn-checkout');
        const checkoutInputs = document.getElementById('checkout-inputs');
        const hasCheckoutRoute = @json(\Illuminate\Support\Facades\Route::has('checkouts.store'));

        const rupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

        function updateSummary() {
            const checked = checkboxes.filter(cb => cb.checked);
            const total = checked.reduce((sum, cb) => sum + Number(cb.dataset.price || 0), 0);

            if (totalPriceText) totalPriceText.textContent = rupiah(total);
            if (totalCountText) totalCountText.textContent = checked.length;
            if (cartCount) cartCount.textContent = checked.length;

            if (checkAll) {
                checkAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
                checkAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
            }

            checkboxes.forEach(cb => {
                const row = document.querySelector(`.summary-row[data-cart-id="${cb.value}"]`);
                if (row) {
                    const itemPrice = row.querySelector('.summary-price');
                    const packageWarning = row.querySelector('.package-warning');
                    if (itemPrice) {
                        itemPrice.textContent = rupiah(cb.checked ? Number(cb.dataset.price || 0) : 0);
                    }
                    if (packageWarning) {
                        packageWarning.classList.toggle('d-none', !cb.checked);
                    }
                }
            });

            if (btnCheckout) {
                btnCheckout.disabled = checked.length === 0 || !hasCheckoutRoute;
            }

            if (checkoutInputs) {
                checkoutInputs.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'selected_carts[]';
                    input.value = cb.value;
                    checkoutInputs.appendChild(input);
                });
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                checkboxes.forEach(cb => {
                    cb.checked = checkAll.checked;
                });
                updateSummary();
            });
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateSummary));
        updateSummary();
    });
</script>
@endpush
