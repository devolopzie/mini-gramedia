@extends('layout.app')

@section('content')
<div class="container-xl py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Admin Dashboard</h2>
        <p class="text-secondary mb-0">Welcome, {{ Auth::user()->name }}!</p>
    </div>

    {{-- Stats Cards --}}
    <div class="row row-cards g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar">
                                <i class="fa-solid fa-book-open"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="text-secondary text-uppercase small fw-semibold">Total Buku</div>
                            <div class="h2 mb-0 fw-bold">{{ $totalBooks }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar">
                                <i class="fa-solid fa-crown"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="text-secondary text-uppercase small fw-semibold">Total Berlangganan</div>
                            <div class="h2 mb-0 fw-bold">{{ $totalActiveSubscriptions }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-sm shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-azure text-white avatar">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </span>
                        </div>
                        <div class="col">
                            <div class="text-secondary text-uppercase small fw-semibold">Total Pembelian</div>
                            <div class="h2 mb-0 fw-bold">{{ $totalCheckouts }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div style="position: relative; height: 350px;">
                        <canvas id="bookCategoriesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div style="position: relative; height: 350px;">
                        <canvas id="monthlyCheckoutsChart"></canvas>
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
        const ctx = document.getElementById('bookCategoriesChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'Jumlah Buku di Tiap Kategori',
                        data: @json($data),
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        const monthlyCtx = document.getElementById('monthlyCheckoutsChart');
        if (monthlyCtx) {
            new Chart(monthlyCtx, {
                type: 'bar',
                data: {
                    labels: @json($monthLabels),
                    datasets: [{
                        label: 'Jumlah Pembelian Buku Tahun Ini',
                        data: @json($monthlyCheckoutCounts),
                        backgroundColor: 'rgba(255, 159, 64, 0.9)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
