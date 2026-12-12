<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — NUSCAPE')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}?v=1">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" rel="stylesheet">
    @include('layouts.styles')
    <style>
        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }
        .admin-shell {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }
        .admin-main {
            flex: 1 1 auto;
            width: 100%;
            min-width: 0;
            max-width: 100%;
            overflow-x: hidden;
        }
        .admin-main .table thead th {
            white-space: nowrap;
            vertical-align: middle;
        }
        .admin-main .table tbody td {
            vertical-align: middle;
        }
        .admin-main .table th:last-child,
        .admin-main .table td:last-child {
            white-space: nowrap !important;
            width: 1%;
        }
        .admin-main .table td:last-child form {
            display: inline-block;
            margin: 0;
        }
        @media (max-width: 991.98px) {
            .admin-sidebar.offcanvas-lg {
                position: fixed !important;
                top: 0;
                bottom: 0;
                left: 0;
                width: 270px !important;
                max-width: 82vw;
                height: 100dvh;
                overflow-y: auto;
                z-index: 1045;
            }
        }
        @media (min-width: 992px) {
            .admin-sidebar.offcanvas-lg {
                min-height: 100vh;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-nuscape-canvas">
    <div class="d-flex min-vh-100 admin-shell">
        <aside class="admin-sidebar offcanvas-lg offcanvas-start text-white p-3 d-flex flex-column flex-shrink-0"
               tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
            <div class="d-flex align-items-center justify-content-between mb-4 px-2 pt-1">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="brand-emblem overflow-hidden p-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo NUSCAPE" class="w-100 h-100 rounded-circle object-fit-cover">
                    </span>
                    <div class="lh-1">
                        <span id="adminSidebarLabel" class="brand-title d-block">NUSCAPE</span>
                        <small class="brand-subtitle">ADMIN CONSOLE</small>
                    </div>
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none"
                        data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup Menu"></button>
            </div>

            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.destinations.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.destinations.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt me-2"></i> Destinasi Wisata
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags me-2"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.facilities.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <i class="bi bi-building-check me-2"></i> Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.galleries.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                        <i class="bi bi-images me-2"></i> Galeri Foto
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-triangle me-2"></i> Laporan Pengguna
                    </a>
                </li>
            </ul>

            <hr style="border-color: rgba(252, 231, 243, 0.2);">
            <div class="d-grid gap-2 px-1">
                <a href="{{ route('home') }}" class="btn btn-outline-blush btn-sm rounded-pill">
                    <i class="bi bi-globe2 me-1"></i> Lihat Situs Publik
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-pink-pill btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="d-flex flex-column admin-main">
            <header class="admin-topbar px-3 px-md-4 py-3 d-flex justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button class="btn btn-sm btn-outline-nuscape d-lg-none d-inline-flex align-items-center justify-content-center flex-shrink-0"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#adminSidebar"
                            aria-controls="adminSidebar"
                            aria-label="Buka Menu"
                            style="width: 36px; height: 36px;">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <span class="fw-bold text-nuscape d-sm-none text-truncate" style="font-family: var(--font-serif);">NUSCAPE Admin</span>
                    <span class="badge badge-pink-soft rounded-pill px-3 py-1 d-none d-sm-inline-block">Panel Pengelola Pariwisata Jember</span>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <span class="small fw-semibold text-nuscape d-none d-md-inline">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?background=fce7f3&color=e05279&bold=true&name=' . urlencode(auth()->user()->name ?? 'Admin') }}"
                         alt="Admin" class="rounded-circle" style="border: 2px solid #f9a8d4;" width="34" height="34">
                </div>
            </header>

            <div class="p-3 p-md-4 flex-grow-1">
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.admin-main table').forEach(function (table) {
                if (!table.closest('.table-responsive')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'table-responsive';
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
            });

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
