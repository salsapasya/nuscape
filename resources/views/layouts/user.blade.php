<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pengguna — NUSCAPE')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('layouts.styles')
    @stack('styles')
</head>
<body class="bg-nuscape-canvas">
    <nav class="navbar navbar-expand-lg navbar-dark bg-nuscape shadow-sm">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                <span class="brand-emblem overflow-hidden p-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo NUSCAPE" class="w-100 h-100 rounded-circle object-fit-cover">
                </span>
                <div class="lh-1">
                    <span class="brand-title d-block">NUSCAPE</span>
                    <small class="brand-subtitle">MEMBER AREA</small>
                </div>
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-blush btn-sm rounded-pill px-3">
                    <i class="bi bi-house-door me-1"></i> Beranda
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-pink-pill btn-sm px-3">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card bg-white">
                    <div class="card-body p-3">
                        @php
                            $currentUser = auth()->user();
                            $rawAvatar = trim((string) ($currentUser->avatar ?? ''));
                            $cleanAvatar = preg_replace('#^(public/|storage/)#i', '', ltrim(str_replace('\\', '/', $rawAvatar), '/'));

                            $nameWords = preg_split('/\s+/', trim((string) $currentUser->name), -1, PREG_SPLIT_NO_EMPTY);
                            $initials = count($nameWords) >= 2
                                ? mb_strtoupper(mb_substr($nameWords[0], 0, 1) . mb_substr($nameWords[1], 0, 1))
                                : mb_strtoupper(mb_substr($nameWords[0] ?? 'U', 0, 2));

                            $alphabetAvatar = 'data:image/svg+xml;utf8,' . rawurlencode(
                                '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">' .
                                '<rect width="100" height="100" fill="#fce7f3"/>' .
                                '<text x="50%" y="52%" dominant-baseline="middle" text-anchor="middle" ' .
                                'font-family="Plus Jakarta Sans, Arial, sans-serif" font-size="38" font-weight="700" fill="#e05279">' .
                                htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') .
                                '</text></svg>'
                            );

                            if ($rawAvatar === '') {
                                $sidebarAvatarUrl = $currentUser->avatar_url ?: $alphabetAvatar;
                            } elseif (str_starts_with($rawAvatar, 'http')) {
                                $sidebarAvatarUrl = $rawAvatar;
                            } else {
                                $sidebarAvatarUrl = asset($cleanAvatar);
                            }
                        @endphp
                        <div class="d-flex align-items-center gap-3 mb-3 pb-3" style="border-bottom: 1px solid rgba(224, 82, 121, 0.15);">
                            <img src="{{ $sidebarAvatarUrl }}"
                                 onerror="if(!this.dataset.triedStorage){this.dataset.triedStorage=1;this.src='{{ $currentUser->avatar_url }}';}else{this.onerror=null;this.src='{{ $alphabetAvatar }}';}"
                                 alt="{{ $currentUser->name }}" class="rounded-circle object-fit-cover flex-shrink-0"
                                 style="border: 2px solid #f9a8d4;" width="50" height="50">
                            <div class="overflow-hidden">
                                <div class="fw-bold text-nuscape text-truncate">{{ $currentUser->name }}</div>
                                <div class="small text-muted text-truncate">{{ $currentUser->email }}</div>
                                <span class="badge badge-pink-soft rounded-pill mt-1">Wisatawan</span>
                            </div>
                        </div>

                        <div class="list-group list-group-flush">
                            <a href="{{ route('user.dashboard') }}" class="list-group-item list-group-item-action border-0 user-sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                <i class="bi bi-grid me-2"></i> Ringkasan
                            </a>
                            <a href="{{ route('user.reports.index') }}" class="list-group-item list-group-item-action border-0 user-sidebar-link {{ request()->routeIs('user.reports.*') ? 'active' : '' }}">
                                <i class="bi bi-flag me-2"></i> Laporan Saya
                            </a>
                            <a href="{{ route('user.profile.edit') }}" class="list-group-item list-group-item-action border-0 user-sidebar-link {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
                                <i class="bi bi-person me-2"></i> Edit Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.alert.alert-dismissible').forEach(function (alertEl) {
                setTimeout(function () {
                    bootstrap.Alert.getOrCreateInstance(alertEl).close();
                }, 4000);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
