@php($profil = \App\Models\ProfilPasar::current())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $profil->nama }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
    <script>
        (() => {
            const savedTheme = localStorage.getItem('dashboard-theme');
            document.documentElement.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';
        })();
    </script>

    <style>
        :root {
            --primary-900: #0A2540;
            --primary-800: #0D3B66;
            --primary-700: #14538F;
            --primary-600: #1E6BB8;
            --primary-500: #2E86DE;
            --accent-teal: #14B8A6;
            --accent-cyan: #06B6D4;
            --accent-gold: #F59E0B;
            --gray-50: #F8FAFC;
            --gray-100: #F1F5F9;
            --gray-200: #E2E8F0;
            --gray-700: #334155;
            --gray-900: #0F172A;
        }
        body { font-family: 'Inter', sans-serif; background: var(--gray-50); color: var(--gray-900); overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; letter-spacing: -0.02em; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: 260px;
            background-color: #0d2a45;
            background-image: linear-gradient(180deg, #0d2a45 0%, #103c63 58%, #14538f 100%) !important;
            color: #fff;
            padding: 1.25rem 0;
            overflow-y: auto;
            z-index: 1040;
            transition: transform 0.3s ease, width 0.3s ease;
            box-shadow: 12px 0 32px rgba(2, 6, 23, 0.18);
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(148, 163, 184, 0.18);
            margin-bottom: 0.75rem;
            color: #fff;
            text-decoration: none;
        }
        .sidebar-brand:hover { color: #fff; }
        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-logo {
            width: 40px; height: 40px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 3px;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-text { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1rem; line-height: 1.2; }
        .sidebar-brand .brand-text small { display: block; font-size: 0.72rem; color: var(--accent-teal); font-weight: 500; }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu .menu-label {
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 600;
            padding: 1rem 1.5rem 0.5rem;
        }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            border-left: 3px solid transparent;
        }
        .sidebar-menu li a i { font-size: 1.05rem; width: 20px; text-align: center; color: #94a3b8; transition: color 0.2s ease; }
        .sidebar-menu li a:hover {
            background: rgba(255, 255, 255, 0.07);
            color: #fff;
        }
        .sidebar-menu li a:hover i { color: #fff; }
        .sidebar-menu li a.active {
            background: linear-gradient(90deg, rgba(20, 184, 166, 0.2), transparent);
            color: #fff;
            border-left-color: #14b8a6;
        }
        .sidebar-menu li a.active i { color: #5eead4; }

        /* ===== MAIN ===== */
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .sidebar-collapsed .sidebar {
            width: 260px;
            transform: translateX(-100%);
        }
        .sidebar-collapsed .main-wrapper { margin-left: 0; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 12px rgba(10,37,64,0.04);
        }
        .topbar h5 { margin: 0; font-size: 1.1rem; color: var(--primary-900); }
        .topbar .user-info { display: flex; align-items: center; gap: 0.8rem; }
        .topbar .avatar {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            object-fit: cover;
        }
        .topbar .avatar-photo { display: block; }
        .profile-photo-preview {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gray-200);
            background: var(--gray-100);
        }
        .topbar .user-detail { line-height: 1.2; }
        .topbar .user-detail .name { font-weight: 600; font-size: 0.9rem; color: var(--primary-900); }
        .topbar .user-detail .role { font-size: 0.75rem; color: var(--gray-700); text-transform: capitalize; }
        .user-profile-trigger { border: 0; background: transparent; padding: 0; text-align: right; color: inherit; }
        .user-profile-trigger:hover .name { color: var(--primary-600); text-decoration: underline; }
        .dashboard-clock { line-height: 1.25; min-width: 170px; }
        .dashboard-clock .dashboard-date { color: var(--gray-700); font-size: 0.72rem; }
        .dashboard-clock .dashboard-time { color: var(--primary-900); font-size: 0.88rem; font-weight: 700; }
        .admin-notification-toggle { position: relative; display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; border: 1px solid var(--gray-200); background: #fff; color: var(--primary-800); }
        .admin-notification-toggle:hover { border-color: var(--primary-500); color: var(--primary-600); }
        .admin-notification-badge { position: absolute; top: -0.3rem; right: -0.35rem; min-width: 1.2rem; height: 1.2rem; padding: 0 0.2rem; display: grid; place-items: center; border: 2px solid #fff; border-radius: 999px; background: #dc3545; color: #fff; font-size: 0.65rem; font-weight: 700; line-height: 1; }
        .admin-notification-menu { width: min(360px, calc(100vw - 2rem)); }
        .admin-notification-menu .dropdown-item { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.65rem 0.75rem; white-space: normal; }
        [data-theme="dark"] .admin-notification-toggle { border-color: var(--dashboard-border); background: var(--dashboard-surface-muted); color: var(--dashboard-text); }
        [data-theme="dark"] .admin-notification-menu .dropdown-item { color: var(--dashboard-text); }
        .theme-toggle { width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--gray-200); color: #d97706; background: #fff; transition: color .2s ease, background-color .2s ease, border-color .2s ease; }
        .theme-toggle:hover { color: #b45309; border-color: #f59e0b; }
        .theme-toggle .theme-icon-moon { color: #d97706; }
        .theme-toggle .theme-icon-sun { color: #fbbf24; }

        .content-area { padding: 1.8rem; }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.4rem;
            border: 1px solid var(--gray-100);
            transition: all 0.3s ease;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(10,37,64,0.08);
        }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }
        .stat-card .stat-icon.blue { background: rgba(46,134,222,0.12); color: var(--primary-600); }
        .stat-card .stat-icon.teal { background: rgba(20,184,166,0.12); color: var(--accent-teal); }
        .stat-card .stat-icon.gold { background: rgba(245,158,11,0.12); color: var(--accent-gold); }
        .stat-card .stat-icon.red  { background: rgba(239,68,68,0.12); color: #EF4444; }
        .stat-card .stat-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary-900);
            line-height: 1;
        }
        .stat-card .stat-label {
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-top: 0.4rem;
        }

        .panel {
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--gray-100);
            padding: 1.5rem;
        }
        .panel-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-900);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-custom { font-size: 0.9rem; }
        .table-custom thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid var(--gray-200);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            transition: all 0.25s ease;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(46,134,222,0.35);
            color: #fff;
        }

        .badge-soft { padding: 0.35rem 0.7rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
        .badge-soft.success { background: rgba(20,184,166,0.12); color: #0d9488; }
        .badge-soft.warning { background: rgba(245,158,11,0.12); color: #b45309; }
        .badge-soft.danger  { background: rgba(239,68,68,0.12); color: #b91c1c; }
        .badge-soft.info    { background: rgba(46,134,222,0.12); color: var(--primary-600); }

        /* ===== LOADING OVERLAY ===== */
        #loading-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(4px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .spinner-custom {
            width: 4rem; height: 4rem;
            color: var(--primary-600);
            border-width: 0.3em;
        }
        .loading-text {
            margin-top: 1.5rem;
            font-weight: 800;
            color: var(--primary-800);
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.1em;
            font-size: 1.1rem;
        }

        /* Mobile */
        .sidebar-toggle { display: inline-flex; }
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { display: inline-flex; }
            .sidebar-collapsed .sidebar { width: 260px; }
            .sidebar-collapsed .main-wrapper { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- LOADING OVERLAY --}}
<div id="loading-overlay" aria-live="polite" aria-busy="true">
    <div class="spinner-border spinner-custom" role="status"></div>
    <div class="loading-text" id="loadingOverlayText">MEMPROSES DATA...</div>
</div>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('kasir.dashboard') }}" class="sidebar-brand">
        @if($profil->logo)
            <img class="brand-logo" src="{{ asset('storage/'.$profil->logo) }}" alt="Logo {{ $profil->nama }}">
        @else
            <span class="brand-icon"><i class="bi bi-fish"></i></span>
        @endif
        <span class="brand-text">{{ $profil->nama }}</span>
    </a>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('kasir.dashboard') }}" class="{{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        @if(auth()->user()->isAdmin())
            <li class="menu-label">Master Data</li>
            <li><a href="{{ route('admin.profil.index') }}" class="{{ request()->routeIs('admin.profil*') ? 'active' : '' }}"><i class="bi bi-shop"></i> Profil Pasar</a></li>
            <li><a href="{{ route('admin.galeri.index') }}" class="{{ request()->routeIs('admin.galeri*') ? 'active' : '' }}"><i class="bi bi-images"></i> Galeri</a></li>
            <li><a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori</a></li>
            <li><a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Produk</a></li>
            <li><a href="{{ route('admin.supplier.index') }}" class="{{ request()->routeIs('admin.supplier*') ? 'active' : '' }}"><i class="bi bi-truck"></i> Supplier</a></li>
            <li><a href="{{ route('admin.stok.index') }}" class="{{ request()->routeIs('admin.stok*') ? 'active' : '' }}"><i class="bi bi-boxes"></i> Stok Masuk</a></li>

            <li class="menu-label">Transaksi</li>
            <li><a href="{{ route('admin.transaksi.index') }}" class="{{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Semua Transaksi</a></li>
            <li><a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan*') ? 'active' : '' }}"><i class="bi bi-bag-check"></i> Pesanan Online</a></li>

            <li class="menu-label">Laporan & Pengaturan</li>
            <li><a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}"><i class="bi bi-graph-up"></i> Laporan</a></li>
            <li><a href="{{ route('admin.ulasan.index') }}" class="{{ request()->routeIs('admin.ulasan*') ? 'active' : '' }}"><i class="bi bi-star"></i> Ulasan</a></li>
            <li><a href="{{ route('admin.user.index') }}" class="{{ request()->routeIs('admin.user*') ? 'active' : '' }}"><i class="bi bi-people"></i> User</a></li>
            <li class="menu-label">Sistem & Data</li>
            <li><a href="{{ route('admin.pelanggan.index') }}" class="{{ request()->routeIs('admin.pelanggan*') ? 'active' : '' }}"><i class="bi bi-person-lines-fill"></i> Pelanggan</a></li>
            <li><a href="{{ route('admin.log.index') }}" class="{{ request()->routeIs('admin.log*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i> Log Aktivitas</a></li>
        @endif

        @if(auth()->user()->isKasir())
            <li class="menu-label">Kasir</li>
            <li><a href="{{ route('kasir.pos') }}" class="{{ request()->routeIs('kasir.pos*') ? 'active' : '' }}"><i class="bi bi-cart-check"></i> Kasir</a></li>
            <li><a href="{{ route('kasir.transaksi') }}" class="{{ request()->routeIs('kasir.transaksi*') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Transaksi Saya</a></li>
            <li><a href="{{ route('kasir.pelanggan') }}" class="{{ request()->routeIs('kasir.pelanggan*') ? 'active' : '' }}"><i class="bi bi-person-lines-fill"></i> Pelanggan</a></li>
        @endif
    </ul>
</aside>

{{-- MAIN --}}
<div class="main-wrapper">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light sidebar-toggle" id="sidebarToggle" type="button" title="Tutup/buka sidebar" aria-label="Tutup/buka sidebar">
                <i class="bi bi-list"></i>
            </button>
            <h5>@yield('page_title', 'Dashboard')</h5>
        </div>
        <div class="user-info">
            <div class="dashboard-clock d-none d-sm-block text-end" id="dashboardClock" aria-live="polite">
                <div class="dashboard-date" id="dashboardDate"></div>
                <div class="dashboard-time" id="dashboardTime"></div>
            </div>
            @if(auth()->user()->isAdmin())
                <div class="dropdown">
                    <button type="button" class="btn admin-notification-toggle" id="adminNotificationBell" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi admin, {{ $adminNotifications['total'] }} perlu ditindaklanjuti">
                        <i class="bi bi-bell" aria-hidden="true"></i>
                        @if($adminNotifications['total'] > 0)
                            <span class="admin-notification-badge" aria-hidden="true">{{ $adminNotifications['total'] > 99 ? '99+' : $adminNotifications['total'] }}</span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end admin-notification-menu p-2" aria-labelledby="adminNotificationBell">
                        <li><h6 class="dropdown-header">Notifikasi admin</h6></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.produk.index') }}">
                                <span><i class="bi bi-box-seam me-2"></i>Stok habis / menipis</span>
                                <span class="badge rounded-pill {{ $adminNotifications['low_stock'] > 0 ? 'bg-danger' : 'bg-secondary' }}" data-notification-count="low-stock">{{ $adminNotifications['low_stock'] }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.ulasan.index') }}">
                                <span><i class="bi bi-star me-2"></i>Ulasan menunggu persetujuan</span>
                                <span class="badge rounded-pill {{ $adminNotifications['pending_reviews'] > 0 ? 'bg-danger' : 'bg-secondary' }}" data-notification-count="pending-reviews">{{ $adminNotifications['pending_reviews'] }}</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.pesanan.index') }}">
                                <span><i class="bi bi-whatsapp me-2"></i>Pesanan WhatsApp belum dikonfirmasi</span>
                                <span class="badge rounded-pill {{ $adminNotifications['pending_whatsapp'] > 0 ? 'bg-danger' : 'bg-secondary' }}" data-notification-count="pending-whatsapp">{{ $adminNotifications['pending_whatsapp'] }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif
            <button type="button" class="btn theme-toggle" id="themeToggle" title="Ganti mode tampilan" aria-label="Gunakan mode gelap" aria-pressed="false">
                <i class="bi bi-moon-stars" aria-hidden="true"></i>
            </button>
            <button type="button" class="user-profile-trigger user-detail d-none d-md-block" data-bs-toggle="modal" data-bs-target="#accountProfileModal" title="Edit profil akun">
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">{{ auth()->user()->role }}</div>
            </button>
            @if(auth()->user()->profile_photo_path)
                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="avatar avatar-photo" alt="Foto profil {{ auth()->user()->name }}">
            @else
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="m-0" id="logoutForm">
                @csrf
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmLogout()" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<div class="modal fade" id="accountProfileModal" tabindex="-1" aria-labelledby="accountProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="modal-content" autocomplete="off">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="account_profile">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="accountProfileModalLabel"><i class="bi bi-person-circle text-primary me-2"></i>Edit Profil Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="profilePhoto" class="form-label fw-semibold">Foto Profil</label>
                    <div class="d-flex align-items-center gap-3">
                        @if(auth()->user()->profile_photo_path)
                            <img id="profilePhotoPreview" src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" class="profile-photo-preview" alt="Preview foto profil">
                        @else
                            <div id="profilePhotoFallback" class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <img id="profilePhotoPreview" class="profile-photo-preview d-none" alt="Preview foto profil">
                        @endif
                        <div class="flex-grow-1">
                            <input type="file" name="profile_photo" id="profilePhoto" class="form-control @if(old('_form_type') === 'account_profile') @error('profile_photo', 'accountProfile') is-invalid @enderror @endif" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted d-block mt-1">JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                            @if(old('_form_type') === 'account_profile') @error('profile_photo', 'accountProfile') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror @endif
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @if(old('_form_type') === 'account_profile') @error('name', 'accountProfile') is-invalid @enderror @endif" value="{{ old('_form_type') === 'account_profile' ? old('name', auth()->user()->name) : auth()->user()->name }}" required>
                    @if(old('_form_type') === 'account_profile') @error('name', 'accountProfile') <div class="invalid-feedback">{{ $message }}</div> @enderror @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Batal</button>
                <button type="submit" class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Update Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('profilePhoto');
        const photoPreview = document.getElementById('profilePhotoPreview');
        const photoFallback = document.getElementById('profilePhotoFallback');

        photoInput?.addEventListener('change', function () {
            const file = this.files?.[0];
            if (!file || !file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = event => {
                photoPreview.src = event.target.result;
                photoPreview.classList.remove('d-none');
                photoFallback?.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if($errors->hasBag('accountProfile') && $errors->getBag('accountProfile')->any() && old('_form_type') === 'account_profile')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('accountProfileModal');
        if (modal) bootstrap.Modal.getOrCreateInstance(modal).show();
    });
</script>
@endif

<script>
    window.showLoading = function(message) {
        const overlay = document.getElementById('loading-overlay');
        const textEl = document.getElementById('loadingOverlayText');
        if (textEl) textEl.textContent = message || 'MEMPROSES DATA...';
        if (overlay) overlay.style.display = 'flex';
    };

    window.hideLoading = function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) overlay.style.display = 'none';
    };

    window.showCenterSuccess = function(title, text) {
        if (typeof Swal === 'undefined') return Promise.resolve();
        return Swal.fire({
            icon: 'success',
            title: title || 'Berhasil!',
            text: text || '',
            width: 480,
            padding: '2rem',
            confirmButtonText: 'OK',
            confirmButtonColor: '#1E6BB8'
        });
    };

    window.showCenterError = function(title, text) {
        if (typeof Swal === 'undefined') return Promise.resolve();
        return Swal.fire({
            icon: 'error',
            title: title || 'Gagal!',
            text: text || '',
            width: 480,
            padding: '2rem',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#EF4444'
        });
    };

    // Event delegation untuk semua form (termasuk DataTables dinamis) & cegah double click
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!form || form.tagName !== 'FORM' || form.id === 'logoutForm' || form.hasAttribute('data-no-loading')) {
            return;
        }

        if (form.hasAttribute('data-confirm') && form.dataset.confirmed !== 'true') {
            e.preventDefault();
            const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan proses ini?';
            const confirmBtnText = form.getAttribute('data-confirm-button') || 'Ya, Lanjutkan!';

            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmBtnText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.dataset.submitted = 'true';
                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                        btn.disabled = true;
                    });
                    window.showLoading('MEMPROSES DATA...');
                    form.submit();
                }
            });
            return;
        }

        if (form.dataset.submitted === 'true') {
            e.preventDefault();
            return;
        }

        form.dataset.submitted = 'true';
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
            btn.disabled = true;
        });
        window.showLoading('MEMPROSES DATA...');
    });

    window.addEventListener('pageshow', function() {
        window.hideLoading();
        document.querySelectorAll('form[data-submitted="true"]').forEach(form => {
            delete form.dataset.submitted;
            delete form.dataset.confirmed;
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                btn.disabled = false;
            });
        });
    });

    // Filter input angka saja (data-digits-only)
    function sanitizeDigitsOnlyInput(input) {
        const digits = input.value.replace(/\D/g, '');
        input.value = input.maxLength > 0 ? digits.slice(0, input.maxLength) : digits;
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('input[data-digits-only]').forEach(sanitizeDigitsOnlyInput);
    });

    document.addEventListener('input', function(e) {
        if (e.target instanceof HTMLInputElement && e.target.hasAttribute('data-digits-only')) {
            sanitizeDigitsOnlyInput(e.target);
        }
    });

    // Notifikasi besar di tengah halaman saat proses selesai
    document.addEventListener('DOMContentLoaded', function() {
        const storedSuccess = sessionStorage.getItem('center_success');
        if (storedSuccess) {
            sessionStorage.removeItem('center_success');
            window.showCenterSuccess('Berhasil!', storedSuccess);
        } else if (@json(session('success'))) {
            window.showCenterSuccess('Berhasil!', @json(session('success')));
        } else if (@json(session('error'))) {
            window.showCenterError('Gagal!', @json(session('error')));
        } else if (@json($errors->any())) {
            window.showCenterError('Periksa Input Anda', @json($errors->first()));
        }
    });

    // Logout dengan SweetAlert
    function confirmLogout() {
        Swal.fire({
            title: 'Logout?',
            text: "Anda akan keluar dari sistem.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.showLoading('KELUAR DARI SISTEM...');
                document.getElementById('logoutForm').submit();
            }
        });
    }

    // Auto Close Alert setelah 3 detik
    setTimeout(() => {
        let alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(alert => {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 3000);
</script>
<script src="https://cdn.jsdelivr.net/npm/motion@10.16.2/dist/motion.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const { animate, inView } = Motion;

        // Animasi masuk untuk Card Statistik dan Panel
        inView(".stat-card, .panel", (info) => {
            animate(
                info.target,
                { opacity: [0, 1], y: [30, 0] },
                { duration: 0.6, easing: [0.17, 0.55, 0.55, 1] }
            );
        });
        
        // Animasi Hover pada Card
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                animate(card, { scale: 1.02 }, { duration: 0.2 });
            });
            card.addEventListener('mouseleave', () => {
                animate(card, { scale: 1 }, { duration: 0.2 });
            });
        });
    });
</script>
@stack('scripts')

    @include('components.loading')
    @include('components.alert')
</body>
</html>
