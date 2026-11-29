@extends('layout.app')

@section('content')
    <div class="container my-5">
        <div class="card mx-auto shadow-sm" style="max-width: 480px;">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <h3 class="fw-bold mb-1">{{ $checkout->order_code }}</h3>
                    <p class="text-secondary small mb-2">
                        {{ $checkout->created_at->translatedFormat('d F Y, H:i') }}
                    </p>

                    @if ($checkout->status === 'paid')
                        <span class="badge bg-success-lt text-success px-3 py-2">Lunas</span>
                    @elseif ($checkout->status === 'pending')
                        <span class="badge bg-warning-lt text-warning px-3 py-2">Menunggu Pembayaran</span>
                    @elseif ($checkout->status === 'expired')
                        <span class="badge bg-danger-lt text-danger px-3 py-2">Kadaluarsa</span>
                    @else
                        <span class="badge bg-secondary-lt text-secondary px-3 py-2">{{ ucfirst($checkout->status) }}</span>
                    @endif
                </div>

                @if (!empty($snapError))
                    <div class="alert alert-warning small" role="alert">
                        {{ $snapError }}
                    </div>
                @endif

                <hr>

                @foreach ($checkout->checkoutBooks as $item)
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="fw-medium">{{ $item->book?->title ?? 'Item checkout' }}</div>
                            @if ($item->subscriptionPackage)
                                <div class="text-secondary small">Paket: {{ $item->subscriptionPackage->name }}</div>
                            @endif
                        </div>
                        <div class="fw-medium text-nowrap">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0 fw-bold">Total</h3>
                    <h3 class="mb-0 fw-bold text-primary">
                        Rp {{ number_format($checkout->total_price, 0, ',', '.') }}
                    </h3>
                </div>

                <div id="payment-feedback" class="d-none mt-3" role="alert"></div>

                <div class="d-grid gap-2 mt-4">
                    @if ($checkout->status === 'pending' && $snapToken)
                        <button type="button" class="btn btn-primary fw-semibold" id="pay-button">
                            <i class="fa-solid fa-credit-card me-2"></i> Bayar Sekarang
                        </button>
                    @elseif ($checkout->status === 'paid')
                        <div class="alert alert-success text-center mb-2 py-2">
                            <i class="fa-solid fa-circle-check me-1"></i> Pembayaran sudah lunas
                        </div>
                    @endif

                    <a href="{{ route('checkouts.struk', $checkout->id) }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-file-pdf me-2"></i> Unduh Struk (.PDF)
                    </a>

                    <a href="{{ route('profile') }}" class="btn btn-link text-secondary">
                        Lihat Riwayat di Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($snapToken)
        <script src="{{ config('midtrans.snap_js_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                const paymentFeedback = document.getElementById('payment-feedback');

                const showPaymentFeedback = (message, type = 'info') => {
                    if (!paymentFeedback) return;
                    paymentFeedback.textContent = message;
                    paymentFeedback.className = `alert alert-${type} mt-3`;
                };

                if (payButton) {
                    payButton.addEventListener('click', function (event) {
                        event.preventDefault();

                        if (!window.snap) {
                            showPaymentFeedback('Layanan pembayaran gagal dimuat. Muat ulang halaman dan coba lagi.', 'danger');
                            return;
                        }

                        window.snap.pay(@json($snapToken), {
                            onSuccess: function () {
                                window.location.reload();
                            },
                            onPending: function () {
                                showPaymentFeedback('Selesaikan pembayaran melalui metode yang dipilih, termasuk memindai QR jika memilih QRIS.', 'info');
                            },
                            onError: function () {
                                showPaymentFeedback('Pembayaran gagal diproses. Silakan coba lagi atau pilih metode pembayaran lain.', 'danger');
                            },
                            onClose: function () {
                                showPaymentFeedback('Popup pembayaran ditutup sebelum selesai.', 'warning');
                            }
                        });
                    });
                }
            });
        </script>
    @endif
@endpush
