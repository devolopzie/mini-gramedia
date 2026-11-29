@extends('layout.app')

@section('content')
    <div class="container py-4">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('home') }}" class="text-secondary">Home</a>
                <span class="text-secondary">/</span>
                <span class="text-dark fw-bold">Pencarian</span>
            </div>
            <h2 class="m-0 text-dark">
                @if ($query !== '')
                    Hasil Pencarian: "{{ $query }}"
                @else
                    Semua Buku
                @endif
            </h2>
            <p class="text-secondary mt-1 mb-0">
                Ditemukan <strong>{{ $books->count() }}</strong> buku
            </p>
        </div>

        <div class="row g-4">
            @forelse ($books as $book)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none text-reset">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <img class="d-block w-100 mb-3 rounded" style="height: 220px; object-fit: cover;"
                                    alt="{{ $book->title }}" src="{{ asset($book->cover) }}" />
                                <div class="d-flex gap-2 mb-2">
                                    <span class="badge bg-blue-lt"><i class="fa-solid fa-mobile me-1"></i>PDF</span>
                                    @if ($book->bookCategory)
                                        <span class="badge bg-azure-lt">{{ $book->bookCategory->name }}</span>
                                    @endif
                                </div>
                                <div class="mt-auto">
                                    <h5 class="text-secondary mb-1">{{ $book->writer }}</h5>
                                    <h3 class="card-title mb-2">{{ $book->title }}</h3>
                                    <h4 class="text-primary fw-bold fs-3 mb-0">
                                        @if ($book->price == 0)
                                            <span class="text-success">Gratis</span>
                                        @else
                                            Rp {{ number_format($book->price, 0, ',', '.') }}
                                        @endif
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-magnifying-glass fa-3x text-muted mb-3 d-block"></i>
                    <h3 class="text-dark">Buku tidak ditemukan</h3>
                    <p class="text-muted">Coba gunakan kata kunci judul atau nama penulis yang lain.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary mt-2">Kembali ke Beranda</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
