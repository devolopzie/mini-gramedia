    <header class="navbar navbar-expand-md d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
            aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- BEGIN NAVBAR LOGO -->
        <a href="/" aria-label="Tabler" class="navbar-brand navbar-brand-autodark me-3">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTOCvNa3r_hszq7pPtvOQKKYOepdqMsD5tJapqoyZoiAA&s=10"
                width="50" height="32" class="navbar-brand-image" alt="Tabler" />
            E-books
        </a>
        <!-- END NAVBAR LOGO -->

        <div class="navbar-nav mx-auto w-50 align-items-center flex-row">
            @if(Auth::check() && Auth::user()->role == 'admin')
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard')}}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kategori-buku.index')}}" class="nav-link {{request()->routeIs('admin.kategori-buku.index') ? 'active' : '' }}">Kategori Buku</a>
                </li>
                <li class="nav-item">
                   <a href="{{ route('admin.paket-langganan.index') }}" class="nav-link {{ request()->routeIs('admin.paket-langganan.index') ? 'active' : '' }}">Paket Langganan</a>
                </li>
                <li class="nav-item">
            <a href="{{ route('admin.books.index') }}"
                class="nav-link {{ request()->routeIs('admin.books.index') ? 'active' : '' }}">Buku</a>
            {{-- tambahin ini ke di code navbar --}}
        </li>
            @else
                {{-- Dropdown Kategori --}}
                <div class="dropdown me-2">
                    <a href="#" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">Kategori</a>
                    <div class="dropdown-menu dropdown-menu-card" style="min-width: 600px">
                        <div class="p-2">
                            @php
                                $navCategories = \App\Models\BookCategory::all();
                            @endphp
                            @if($navCategories->isNotEmpty())
                                <div class="row g-2">
                                    @foreach($navCategories as $navCat)
                                        <div class="col-3">
                                            <div class="card py-2">
                                                <div class="card-body p-2 text-center">
                                                    <a href="{{ route('category.books', $navCat->id) }}" class="text-reset d-block">{{ $navCat->name }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted text-center mb-0 py-2">Belum ada kategori tersedia</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Search Bar --}}
                <form method="GET" action="{{ route('search') }}" class="input-icon w-100">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-rounded"
                        placeholder="Cari judul, produk, buku, penulis..." />
                    <button type="submit" class="input-icon-addon btn border-0 bg-transparent p-0" aria-label="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <circle cx="10" cy="10" r="7" />
                            <line x1="21" y1="21" x2="15" y2="15" />
                        </svg>
                    </button>
                </form>

                {{-- Icon Keranjang --}}
                <div class="ms-3">
                    <a href="{{ route('carts') }}" class="text-dark position-relative d-inline-block" title="Keranjang Belanja">
                        <i class="fa-solid fa-cart-arrow-down fs-3"></i>
                        @auth
                            @php
                                $navCartCount = \App\Models\Cart::where('user_id', Auth::id())->count();
                            @endphp
                            @if($navCartCount > 0)
                                <span class="badge bg-red text-red-fg badge-pill position-absolute top-0 start-100 translate-middle" style="font-size: 0.65rem;">
                                    {{ $navCartCount }}
                                </span>
                            @endif
                        @endauth
                    </a>
                </div>
            @endif
        </div>

        <div class="navbar-nav flex-row order-md-last ms-auto gap-2 align-items-center">
            @auth
                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-gauge me-1"></i> Admin Panel
                    </a>
                @endif

                {{-- Profile Dropdown --}}
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar avatar-sm rounded-circle bg-primary text-white"
                            style="font-size:0.85rem;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="d-none d-md-inline-block text-dark fw-semibold">
                            {{ Auth::user()->name }}
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-sm mt-1" style="min-width:200px;">
                        <div class="dropdown-header text-muted small">
                            {{ Auth::user()->email }}
                        </div>
                        <a href="{{ route('profile') }}" class="dropdown-item">
                            <i class="fa-regular fa-user me-2 text-secondary"></i> Profil Saya
                        </a>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-light">Daftar</a>
            @endauth
        </div>
    </div>
</header>
