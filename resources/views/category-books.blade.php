@extends('layout.app')

@section('content')
    <div class="container py-4">

        {{-- Header Kategori --}}
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="{{ route('home') }}" class="text-secondary">Home</a>
                <span class="text-secondary">/</span>
                <span class="text-dark fw-bold">{{ $category->name }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-blue text-blue-fg p-2">
                    <i class="fa-solid fa-layer-group fs-3"></i>
                </span>
                <h2 class="m-0 text-dark">Buku {{ $category->name }}</h2>
            </div>
        </div>

        {{-- Search & Sort Bar --}}
        <form method="GET" action="{{ route('category.books', $category->id) }}" class="mb-4">
            <div class="row g-2 align-items-center">
                {{-- Search Bar --}}
                <div class="col">
                    <div class="input-icon">
                        <input type="text"
                            name="search"
                            class="form-control form-control-rounded"
                            placeholder="Cari judul buku atau penulis..."
                            value="{{ request('search') }}" />
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="10" cy="10" r="7" />
                                <line x1="21" y1="21" x2="15" y2="15" />
                            </svg>
                        </span>
                    </div>
                </div>

                {{-- Dropdown Sort (Opsional - nilai tambahan) --}}
                <div class="col-auto">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>Buku Terbaru</option>
                        <option value="termurah" {{ $sort == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="termahal" {{ $sort == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                    </select>
                </div>

                {{-- Tombol Cari --}}
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        {{-- Info jumlah hasil --}}
        <p class="text-secondary mb-3">
            Menampilkan <strong>{{ $books->count() }}</strong> buku
            @if(request('search'))
                untuk pencarian "<strong>{{ request('search') }}</strong>"
            @endif
            dalam kategori <strong>{{ $category->name }}</strong>
        </p>

        {{-- Daftar Buku --}}
        <div class="row g-4">
            @forelse ($books as $book)
                <div class="col-md-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <img class="d-block w-100 mb-3 rounded" alt="Book Cover"
                                src="{{ asset($book->cover) }}" />
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-blue-lt"><i class="fa-solid fa-mobile me-1"></i>PDF</span>
                            </div>
                            <div>
                                <h5 class="text-secondary mb-1">{{ $book->writer }}</h5>
                                <h3 class="card-title mb-2">{{ $book->title }}</h3>
                                <h4 class="text-primary fw-bold fs-3">
                                    @if ($book->price == 0)
                                        <span class="text-success">Gratis</span>
                                    @else
                                        Rp {{ number_format($book->price, 0, ',', '.') }}
                                    @endif
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fa-solid fa-book-open fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted">Belum ada buku dalam kategori ini.</p>
                </div>
            @endforelse
        </div>

    </div>
@endsection
