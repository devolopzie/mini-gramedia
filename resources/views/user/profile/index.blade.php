@extends('layout.app')

@push('styles')
<style>
    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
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
<div class="container py-4">

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Profile Header Card --}}
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body d-flex align-items-center gap-4 py-4">
            <div class="profile-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h4 class="mb-1 fw-bold">{{ $user->name }}</h4>
                <p class="text-muted mb-1">
                    <i class="fa-regular fa-envelope me-1"></i> {{ $user->email }}
                </p>
                <span class="badge bg-blue-lt text-blue">
                    <i class="fa-solid fa-user me-1"></i>
                    {{ ucfirst($user->role ?? 'user') }}
                </span>
            </div>
        </div>
    </div>

    {{-- Riwayat Pembelian --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>
                Riwayat Pembelian
            </h5>
        </div>
        <div class="card-body p-0">
            @if($subscriptionHistory->isEmpty())
                <div class="text-center py-5">
                    <i class="fa-regular fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted">Belum ada riwayat pembelian.</p>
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
                    Total {{ $subscriptionHistory->count() }} transaksi
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
