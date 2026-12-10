@extends('layouts.app')

@section('title', 'NUSCAPE — Jelajahi Pesona Alam & Budaya Kabupaten Jember')

@section('content')
<section class="hero-elevate overflow-hidden">
    <div class="container text-center my-auto pt-3 px-3">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(252, 231, 243, 0.16); color: #fbcfe8; border: 1px solid rgba(252, 231, 243, 0.3); letter-spacing: 0.08em; font-size: 0.75rem;">
            <i class="bi bi-geo-alt-fill me-1"></i> KABUPATEN JEMBER, JAWA TIMUR
        </span>

        <h1 class="hero-elevate-title mb-3 px-1">
            Ke Mana Langkahmu Berikutnya?
        </h1>

        <p class="hero-elevate-subtitle mb-4 px-2">
            Alamnya luas, memukau, dan menanti untuk dijelajahi. Temukan pesona pantai selatan, air terjun, dan wisata edukasi terbaik di Jember.
        </p>

        <div class="mb-4 mb-md-5">
            <a href="{{ route('destinations.index') }}" class="btn btn-blush-pill">
                Jelajahi Destinasi
            </a>
        </div>

        <form action="{{ route('destinations.index') }}" method="GET" class="glass-search-bar text-start mb-4 mb-md-5 mx-auto w-100">
            <div class="row g-3 g-md-2 align-items-center mx-0">
                <div class="col-12 col-md-5 search-divider px-0 px-md-2">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-geo-alt text-white-50 fs-4 flex-shrink-0"></i>
                        <div class="w-100" style="min-width: 0;">
                            <label class="glass-search-label">Destinasi</label>
                            <input type="text" name="search" spellcheck="false" autocomplete="off"
                                   class="form-control glass-search-input" placeholder="Mau wisata ke mana?">
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 px-0 ps-md-4 pe-md-2">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-tags text-white-50 fs-4 flex-shrink-0"></i>
                        <div class="w-100" style="min-width: 0;">
                            <label class="glass-search-label">Kategori Wisata</label>
                            <select name="category" class="form-select glass-search-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug ?? $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 px-0 ps-md-2 text-md-end">
                    <button type="submit" class="btn btn-pink-pill w-100">
                        <i class="bi bi-search me-2"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="container px-3">
        <div class="row g-3">
            @forelse($featuredDestinations as $dest)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('destinations.show', $dest->slug ?? $dest->id) }}" class="hero-dest-card">
                        <img src="{{ $dest->main_image ? asset('storage/' . $dest->main_image) : asset('images/default-wisata.jpg') }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                             alt="{{ $dest->name }}">
                        <div class="hero-dest-overlay" style="justify-content: flex-end;">
                            <div style="min-width: 0;">
                                <div class="hero-dest-title text-truncate">{{ $dest->name }}</div>
                                <span class="hero-dest-loc text-truncate d-block">{{ $dest->category->name ?? 'Wisata Jember' }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                @foreach(['Pantai Tanjung Papuma', 'Teluk Love Payangan', 'Puncak Rembangan', 'Air Terjun Tancak', 'Pantai Watu Ulo', 'Taman Botani'] as $sampleName)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('destinations.index') }}" class="hero-dest-card">
                            <img src="{{ asset('images/default-wisata.jpg') }}" alt="{{ $sampleName }}">
                            <div class="hero-dest-overlay" style="justify-content: flex-end;">
                                <div style="min-width: 0;">
                                    <div class="hero-dest-title text-truncate">{{ $sampleName }}</div>
                                    <span class="hero-dest-loc d-block">Kabupaten Jember</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

<section class="container py-5 mt-3 px-3">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <span class="badge badge-pink-soft rounded-pill px-3 py-2 mb-2">KATEGORI PILIHAN</span>
            <h2 class="fw-bold display-6 text-nuscape mb-0">Temukan Gaya Liburanmu</h2>
        </div>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline-success rounded-pill px-4 mt-2 mt-md-0">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach($categories as $cat)
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('destinations.index', ['category' => $cat->slug ?? $cat->id]) }}"
                   class="card border-0 shadow-sm rounded-4 p-3 text-decoration-none h-100 card-destination bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 46px; height: 46px; background-color: #fce7f3; color: #e05279;">
                            <i class="bi bi-compass fs-5"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h6 class="fw-bold text-nuscape mb-0">{{ $cat->name }}</h6>
                            <small class="text-muted">Eksplorasi Jember</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>
@endsection
@extends('layouts.app')

@section('title', 'NUSCAPE — Jelajahi Pesona Alam & Budaya Kabupaten Jember')

@section('content')
<section class="hero-elevate overflow-hidden">
    <div class="container text-center my-auto pt-3 px-3">
        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(252, 231, 243, 0.16); color: #fbcfe8; border: 1px solid rgba(252, 231, 243, 0.3); letter-spacing: 0.08em; font-size: 0.75rem;">
            <i class="bi bi-geo-alt-fill me-1"></i> KABUPATEN JEMBER, JAWA TIMUR
        </span>

        <h1 class="hero-elevate-title mb-3 px-1">
            Ke Mana Langkahmu Berikutnya?
        </h1>

        <p class="hero-elevate-subtitle mb-4 px-2">
            Alamnya luas, memukau, dan menanti untuk dijelajahi. Temukan pesona pantai selatan, air terjun, dan wisata edukasi terbaik di Jember.
        </p>

        <div class="mb-4 mb-md-5">
            <a href="{{ route('destinations.index') }}" class="btn btn-blush-pill">
                Jelajahi Destinasi
            </a>
        </div>

        <form action="{{ route('destinations.index') }}" method="GET" class="glass-search-bar text-start mb-4 mb-md-5 mx-auto w-100">
            <div class="row g-3 g-md-2 align-items-center mx-0">
                <div class="col-12 col-md-5 search-divider px-0 px-md-2">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-geo-alt text-white-50 fs-4 flex-shrink-0"></i>
                        <div class="w-100" style="min-width: 0;">
                            <label class="glass-search-label">Destinasi</label>
                            <input type="text" name="search" spellcheck="false" autocomplete="off"
                                   class="form-control glass-search-input" placeholder="Mau wisata ke mana?">
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4 px-0 ps-md-4 pe-md-2">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-tags text-white-50 fs-4 flex-shrink-0"></i>
                        <div class="w-100" style="min-width: 0;">
                            <label class="glass-search-label">Kategori Wisata</label>
                            <select name="category" class="form-select glass-search-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->slug ?? $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-3 px-0 ps-md-2 text-md-end">
                    <button type="submit" class="btn btn-pink-pill w-100">
                        <i class="bi bi-search me-2"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="container px-3">
        <div class="row g-3">
            @forelse($featuredDestinations as $dest)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('destinations.show', $dest->slug ?? $dest->id) }}" class="hero-dest-card">
                        <img src="{{ $dest->main_image ? route('destinations.photo', ['file' => basename($dest->main_image)]) : asset('images/default-wisata.jpg') }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-wisata.jpg') }}';"
                             alt="{{ $dest->name }}">
                        <div class="hero-dest-overlay" style="justify-content: flex-end;">
                            <div style="min-width: 0;">
                                <div class="hero-dest-title text-truncate">{{ $dest->name }}</div>
                                <span class="hero-dest-loc text-truncate d-block">{{ $dest->category->name ?? 'Wisata Jember' }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                @foreach(['Pantai Tanjung Papuma', 'Teluk Love Payangan', 'Puncak Rembangan', 'Air Terjun Tancak', 'Pantai Watu Ulo', 'Taman Botani'] as $sampleName)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('destinations.index') }}" class="hero-dest-card">
                            <img src="{{ asset('images/default-wisata.jpg') }}" alt="{{ $sampleName }}">
                            <div class="hero-dest-overlay" style="justify-content: flex-end;">
                                <div style="min-width: 0;">
                                    <div class="hero-dest-title text-truncate">{{ $sampleName }}</div>
                                    <span class="hero-dest-loc d-block">Kabupaten Jember</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

<section class="container py-5 mt-3 px-3">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div>
            <span class="badge badge-pink-soft rounded-pill px-3 py-2 mb-2">KATEGORI PILIHAN</span>
            <h2 class="fw-bold display-6 text-nuscape mb-0">Temukan Gaya Liburanmu</h2>
        </div>
        <a href="{{ route('destinations.index') }}" class="btn btn-outline-success rounded-pill px-4 mt-2 mt-md-0">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3">
        @foreach($categories as $cat)
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('destinations.index', ['category' => $cat->slug ?? $cat->id]) }}"
                   class="card border-0 shadow-sm rounded-4 p-3 text-decoration-none h-100 card-destination bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 46px; height: 46px; background-color: #fce7f3; color: #e05279;">
                            <i class="bi bi-compass fs-5"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h6 class="fw-bold text-nuscape mb-0">{{ $cat->name }}</h6>
                            <small class="text-muted">Eksplorasi Jember</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>
@endsection
