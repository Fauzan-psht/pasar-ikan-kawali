@php $profil ??= \App\Models\ProfilPasar::current(); @endphp
<!DOCTYPE html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pasar Ikan Kawali') — Pasar Ikan Air Tawar</title>
    <meta name="description" content="@yield('meta_description', 'Pasar Ikan Kawali — pusat ikan air tawar segar dan benih berkualitas di Kawali, Ciamis.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Pasar Ikan Kawali') — Pasar Ikan Air Tawar">
    <meta property="og:description" content="@yield('meta_description', 'Pasar Ikan Kawali — pusat ikan air tawar segar dan benih berkualitas di Kawali, Ciamis.')">
    @if(View::hasSection('meta_image'))
        <meta property="og:image" content="@yield('meta_image')">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <script>
        (function () {
            const savedTheme = localStorage.getItem('visitor-theme') || localStorage.getItem('theme');
            const theme = savedTheme === 'dark' ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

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
            --gray-700: #334155;
            --gray-900: #0F172A;
            --public-surface: #fff;
            --public-border: #E2E8F0;
            --public-muted: #64748B;
            --public-page-bg: #eaf4f8;
            --public-page-bg-deep: #e2f0f5;
        }

        [data-theme="dark"] {
            color-scheme: dark;
            --gray-50: #0B1220;
            --gray-100: #1E293B;
            --gray-700: #CBD5E1;
            --gray-900: #F1F5F9;
            --public-surface: #111827;
            --public-border: #334155;
            --public-muted: #94A3B8;
            --public-page-bg: #0f1b2a;
            --public-page-bg-deep: #122235;
            --bs-body-color: #F1F5F9;
            --bs-body-bg: #0B1220;
            --bs-secondary-color: #94A3B8;
            --bs-border-color: #334155;
            --bs-tertiary-bg: #1E293B;
            --bs-emphasis-color: #F8FAFC;
        }

        * { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--gray-900);
            background:
                radial-gradient(ellipse 70% 32% at 12% 12%, rgba(255,255,255,.5) 0%, transparent 70%),
                radial-gradient(ellipse 60% 35% at 88% 34%, rgba(207,232,239,.38) 0%, transparent 72%),
                linear-gradient(180deg, var(--public-page-bg) 0%, var(--public-page-bg-deep) 100%);
            overflow-x: hidden;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        /* Semua halaman umum memakai satu permukaan biru pucat yang lembut. */
        .public-page-content,
        body > section.py-5,
        body > main,
        body > main > section {
            background: transparent !important;
        }

        .public-page-content > .container {
            position: relative;
        }

        [data-theme="dark"] body {
            background:
                radial-gradient(ellipse 70% 32% at 12% 12%, rgba(30,64,87,.24) 0%, transparent 70%),
                linear-gradient(180deg, var(--public-page-bg) 0%, var(--public-page-bg-deep) 100%);
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* ====== NAVBAR ====== */
        .navbar-custom {
            background: rgba(10, 37, 64, 0.95);
            backdrop-filter: blur(12px);
            padding: 0.9rem 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 24px rgba(10, 37, 64, 0.15);
        }
        .navbar-custom.scrolled {
            padding: 0.5rem 0;
            background: rgba(10, 37, 64, 0.98);
        }
        .navbar-custom .navbar-brand {
            color: #fff;
            font-size: 1.35rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .navbar-custom .navbar-brand .brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #fff;
        }
        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            font-size: 0.95rem;
            transition: color 0.2s ease;
            position: relative;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #fff !important;
        }
        .navbar-custom .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0; left: 1rem; right: 1rem;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-teal), var(--accent-cyan));
            border-radius: 2px;
        }
        .public-clock {
            display: inline-flex;
            align-items: center;
            color: rgba(255,255,255,.85);
            font-size: .76rem;
            font-weight: 600;
            white-space: nowrap;
            padding: .45rem .5rem;
        }
        .public-header-column {
            display: flex;
            align-items: center;
            min-height: 42px;
        }
        .public-clock-column { padding: 0 .8rem; }
        .public-theme-column {
            padding-left: .8rem;
            border-left: 1px solid rgba(255,255,255,.24);
        }
        #publicThemeToggle {
            border-color: rgba(255,255,255,.8) !important;
            box-shadow: 0 0 0 1px rgba(255,255,255,.08);
        }
        #publicThemeToggle .theme-icon-moon { color: #fde68a; }
        #publicThemeToggle .theme-icon-sun { color: #fbbf24; }
        [data-theme="dark"] .public-theme-column { border-left-color: rgba(148,163,184,.45); }
        [data-theme="dark"] #publicThemeToggle {
            background: #1e293b;
            border-color: #fbbf24 !important;
        }
        @media (max-width: 991.98px) {
            .public-clock-column,
            .public-theme-column {
                justify-content: flex-start;
                padding-left: 0;
                border-left: 0;
            }
            .public-theme-column { margin-top: .5rem; }
        }
        .btn-nav-login {
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.55rem 1.4rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-nav-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20, 184, 166, 0.4);
            color: #fff;
        }

        /* ====== HERO ====== */
        .hero {
            background: linear-gradient(135deg, var(--primary-900) 0%, var(--primary-700) 45%, var(--primary-500) 100%);
            color: #fff;
            padding: 9rem 0 6rem;
            position: relative;
            overflow: hidden;
        }
        .hero.has-banner {
            background-image: linear-gradient(135deg, rgba(10,37,64,0.88), rgba(20,83,143,0.75) 55%, rgba(46,134,222,0.65)), var(--hero-banner);
            background-size: cover;
            background-position: center;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle at 20% 30%, rgba(20,184,166,0.18) 0%, transparent 40%),
                              radial-gradient(circle at 80% 70%, rgba(6,182,212,0.15) 0%, transparent 45%);
            pointer-events: none;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; right: 0;
            height: 80px;
            background: var(--gray-50);
            clip-path: polygon(0 100%, 100% 100%, 100% 0, 0 80%);
        }
        .hero-content { position: relative; z-index: 2; }
        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.2rem;
        }
        .hero h1 .highlight {
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p.lead {
            font-size: 1.15rem;
            color: rgba(255,255,255,0.85);
            max-width: 560px;
            margin-bottom: 2rem;
        }
        .btn-hero-primary {
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.85rem 2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(20,184,166,0.45);
            color: #fff;
        }
        .btn-hero-outline {
            background: transparent;
            border: 2px solid rgba(255,255,255,0.4);
            color: #fff;
            font-weight: 600;
            padding: 0.85rem 2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-hero-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: #fff;
            color: #fff;
        }

        /* ====== SECTION TITLE ====== */
        .section-title { text-align: center; margin-bottom: 3rem; }
        .section-title .eyebrow {
            display: inline-block;
            color: var(--primary-600);
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            margin-bottom: 0.7rem;
        }
        .section-title h2 {
            font-size: clamp(1.7rem, 3.5vw, 2.5rem);
            color: var(--primary-900);
            margin-bottom: 0.8rem;
        }
        .section-title p {
            color: var(--gray-700);
            max-width: 620px;
            margin: 0 auto;
        }

        /* ====== CARDS ====== */
        .card-modern {
            background: var(--public-surface);
            border-radius: 16px;
            border: 1px solid var(--public-border);
            overflow: hidden;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }
        .card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(10,37,64,0.12);
            border-color: rgba(46,134,222,0.2);
        }
        .card-modern .card-img {
            height: 200px;
            background: linear-gradient(135deg, var(--primary-700), var(--primary-500));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }
        .card-modern .card-img img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .card-modern .card-img .catalog-fallback-image {
            filter: saturate(0.82) contrast(0.92) brightness(1.02);
        }
        .card-modern .card-img .catalog-image-credit {
            position: absolute;
            right: 0.65rem;
            bottom: 0.65rem;
            z-index: 1;
            max-width: calc(100% - 1.3rem);
            padding: 0.25rem 0.4rem;
            border-radius: 0.4rem;
            background: rgba(15, 23, 42, 0.72);
            color: #fff;
            font-size: 0.65rem;
            line-height: 1.2;
            text-decoration: none;
        }
        .card-modern .badge-tipe {
            position: absolute;
            top: 12px; left: 12px;
            background: rgba(255,255,255,0.95);
            color: var(--primary-800);
            font-weight: 600;
            font-size: 0.72rem;
            padding: 0.35rem 0.75rem;
            border-radius: 100px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }
        .card-modern .badge-tipe.benih {
            background: linear-gradient(135deg, var(--accent-teal), var(--accent-cyan));
            color: #fff;
        }
        .card-modern .card-body { padding: 1.4rem; }
        .card-modern .card-title {
            font-size: 1.1rem;
            color: var(--primary-900);
            margin-bottom: 0.4rem;
        }
        .card-modern .price {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary-600);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .card-modern .price small {
            font-size: 0.8rem;
            color: var(--gray-700);
            font-weight: 500;
        }
        .card-modern .btn-detail {
            width: 100%;
            margin-top: 1rem;
            background: var(--gray-100);
            border: none;
            color: var(--primary-800);
            font-weight: 600;
            padding: 0.65rem;
            border-radius: 8px;
            transition: all 0.25s ease;
        }
        .card-modern .btn-detail:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            color: #fff;
        }

        /* ====== FEATURE ICONS ====== */
        .feature-icon {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, rgba(46,134,222,0.1), rgba(20,184,166,0.1));
            color: var(--primary-600);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1rem;
        }

        /* ====== FOOTER ====== */
        .footer {
            background: linear-gradient(135deg, var(--primary-900), var(--primary-800));
            color: rgba(255,255,255,0.75);
            padding: 4rem 0 0;
        }
        .footer h5 {
            color: #fff;
            font-size: 1rem;
            margin-bottom: 1.2rem;
        }
        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.2s ease;
            display: block;
            padding: 0.3rem 0;
        }
        .footer a:hover { color: var(--accent-teal); }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 3rem;
            padding: 1.5rem 0;
            font-size: 0.88rem;
        }

        /* ====== WHATSAPP FLOAT ====== */
        .wa-float {
            position: fixed;
            bottom: 24px; right: 24px;
            width: 56px; height: 56px;
            background: #25D366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            box-shadow: 0 8px 24px rgba(37,211,102,0.4);
            z-index: 999;
            transition: transform 0.3s ease;
        }
        .wa-float:hover {
            transform: scale(1.1) rotate(5deg);
            color: #fff;
        }

        /* ====== PAGE HEADER (non-hero) ====== */
        .page-header {
            background:
                radial-gradient(ellipse 65% 100% at 12% 0%, rgba(255,255,255,.42) 0%, transparent 70%),
                linear-gradient(135deg, #d9edf4 0%, #cfe7ef 100%);
            color: var(--primary-900);
            padding: 7rem 0 3rem;
            position: relative;
        }
        .page-header::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; right: 0;
            height: 50px;
            background: var(--public-page-bg);
            clip-path: polygon(0 100%, 100% 100%, 100% 20%, 0 80%);
        }
        [data-theme="dark"] .page-header::after {
            background: var(--public-page-bg);
        }
        .page-header h1 {
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            position: relative;
            z-index: 1;
        }
        .page-header .breadcrumb-custom {
            color: #526b7c;
            font-size: 0.9rem;
            position: relative;
            z-index: 1;
        }
        .page-header .breadcrumb-custom a { color: #147d8b; text-decoration: none; }

        [data-theme="dark"] .page-header {
            background:
                radial-gradient(ellipse 65% 100% at 12% 0%, rgba(48,91,116,.28) 0%, transparent 70%),
                linear-gradient(135deg, #183047 0%, #14283d 100%);
            color: #e5f1f5;
        }
        [data-theme="dark"] .page-header .breadcrumb-custom { color: #b2c7d3; }
        [data-theme="dark"] .page-header .breadcrumb-custom a { color: #70d3d0; }

        /* ====== MAPS ====== */
        .maps-wrapper {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(10,37,64,0.1);
            border: 1px solid var(--gray-100);
        }
        .maps-wrapper iframe { display: block; width: 100%; height: 400px; min-height: 350px; border: 0; }
        @media (max-width: 767.98px) {
            .maps-wrapper iframe { height: 300px; min-height: 280px; }
        }

        /* ====== RATING STARS ====== */
        .stars { color: var(--accent-gold); }
        .review-photo {
            display: block;
            width: min(100%, 400px);
            height: auto;
            max-height: 225px;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: .85rem;
        }
        .product-review-card { width: 100%; max-width: 440px; }
        .product-review-card .review-photo { width: min(100%, 360px); max-height: 203px; }
        .review-photo-credit {
            display: block;
            margin: -.65rem 0 1rem;
            font-size: .72rem;
            line-height: 1.35;
        }
        .review-photo-credit a {
            color: var(--gray-600);
            text-decoration: none;
        }
        .review-photo-credit a:hover { text-decoration: underline; }

        /* ====== DARK MODE OVERRIDES ====== */
        [data-theme="dark"] .section-title h2,
        [data-theme="dark"] .card-modern h2,
        [data-theme="dark"] .card-modern h3,
        [data-theme="dark"] .card-modern h4,
        [data-theme="dark"] .card-modern h5,
        [data-theme="dark"] .card-modern h6,
        [data-theme="dark"] .card-modern .card-title,
        [data-theme="dark"] [style*="color:var(--primary-900)"] {
            color: var(--gray-900) !important;
        }
        [data-theme="dark"] .section-title .eyebrow,
        [data-theme="dark"] .card-modern .price {
            color: var(--accent-cyan);
        }
        [data-theme="dark"] .feature-icon {
            background: linear-gradient(135deg, rgba(46,134,222,0.2), rgba(20,184,166,0.2));
            color: var(--accent-teal);
        }
        [data-theme="dark"] .card-modern .btn-detail {
            background: var(--gray-100);
            color: var(--gray-900);
        }
        [data-theme="dark"] .card-modern .btn-detail:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            color: #fff;
        }
        [data-theme="dark"] .text-muted { color: var(--public-muted) !important; }
        [data-theme="dark"] .bg-white,
        [data-theme="dark"] .bg-light,
        [data-theme="dark"] .card,
        [data-theme="dark"] .panel {
            background-color: var(--public-surface) !important;
            color: var(--gray-900);
            border-color: var(--public-border) !important;
        }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] textarea {
            background-color: #0B1220;
            color: var(--gray-900);
            border-color: var(--public-border);
        }
        [data-theme="dark"] .form-control::placeholder,
        [data-theme="dark"] textarea::placeholder { color: var(--public-muted); }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus,
        [data-theme="dark"] textarea:focus {
            background-color: #0B1220;
            color: var(--gray-900);
            border-color: var(--accent-teal);
        }
        [data-theme="dark"] .form-check-input { background-color: #0B1220; border-color: #64748B; }
        [data-theme="dark"] .form-check-input:checked { background-color: var(--accent-teal); border-color: var(--accent-teal); }
        [data-theme="dark"] .table {
            --bs-table-bg: var(--public-surface);
            --bs-table-color: var(--gray-900);
            --bs-table-border-color: var(--public-border);
            --bs-table-striped-bg: #172033;
            --bs-table-striped-color: var(--gray-900);
            --bs-table-hover-bg: #1E293B;
            --bs-table-hover-color: var(--gray-900);
        }
        [data-theme="dark"] .list-group-item { background-color: var(--public-surface); color: var(--gray-900); border-color: var(--public-border); }
        [data-theme="dark"] .border,
        [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom,
        [data-theme="dark"] hr { border-color: var(--public-border) !important; }
        [data-theme="dark"] .btn-outline-secondary { color: #CBD5E1; border-color: #64748B; }
        [data-theme="dark"] .btn-outline-secondary:hover { color: #fff; background-color: #334155; }
        [data-theme="dark"] .maps-wrapper { border-color: var(--public-border); }
        [data-theme="dark"] .public-pagination .page-link {
            background-color: var(--public-surface);
            border-color: var(--public-border);
            color: #CBD5E1;
        }
        [data-theme="dark"] .public-pagination .page-item.disabled .page-link {
            background-color: #0F172A;
            color: #64748B;
        }

        .public-pagination nav {
            justify-content: center !important;
            gap: 1rem;
        }
        .public-pagination nav > div {
            flex: 0 1 auto !important;
        }
        .public-pagination .pagination {
            gap: 0;
            flex-wrap: wrap;
        }
        .public-pagination .page-item .page-link {
            min-width: auto;
            min-height: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--gray-200);
            border-radius: 0 !important;
            padding: .35rem .6rem;
            font-size: .85rem;
            color: var(--primary-700);
            background: var(--public-surface);
            transition: color .2s ease, background-color .2s ease, border-color .2s ease, transform .2s ease;
        }
        .public-pagination .page-item:first-child .page-link { border-radius: .25rem 0 0 .25rem !important; }
        .public-pagination .page-item:last-child .page-link { border-radius: 0 .25rem .25rem 0 !important; }
        .public-pagination .page-item:not(.active):not(.disabled) .page-link:hover {
            color: var(--primary-900);
            border-color: var(--accent-teal);
            background: rgba(20,184,166,.08);
            transform: translateY(-1px);
        }
        .public-pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-500));
            border-color: var(--primary-600);
            color: #fff;
            box-shadow: 0 5px 12px rgba(20,83,143,.2);
        }
        .public-pagination .page-item.disabled .page-link {
            opacity: .55;
        }

        /* Untuk Lenis */
        html.lenis { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        .lenis.lenis-scrolling iframe { pointer-events: none; }

        /* ====== GLOBAL LOADING OVERLAY ====== */
        #loading-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(248, 250, 252, 0.85);
            backdrop-filter: blur(5px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        [data-theme="dark"] #loading-overlay {
            background: rgba(11, 18, 32, 0.85);
        }
        .spinner-custom {
            width: 4rem;
            height: 4rem;
            color: var(--accent-teal);
            border-width: 0.35em;
        }
        .loading-text {
            margin-top: 1.25rem;
            font-weight: 800;
            color: var(--primary-900);
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.08em;
            font-size: 1.05rem;
        }
        [data-theme="dark"] .loading-text {
            color: #F1F5F9;
        }
    </style>
    <style>
        .social-nav-icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.55);
            border-radius: 50%;
            color: #fff;
            font-size: .95rem;
            text-decoration: none;
            transition: .2s ease;
        }
        .social-nav-icon:hover { color: #fff; transform: translateY(-2px); border-color: var(--accent-teal); background: rgba(20,184,166,.25); }
        .social-nav-icon.is-disabled { opacity: .55; cursor: not-allowed; pointer-events: none; }
        .social-nav-icon.is-disabled:hover { transform: none; background: transparent; }
        .hero-social-links { display: flex; justify-content: center; gap: .85rem; margin-top: 1rem; }
        .social-hero-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #fff;
            font-size: 1.55rem;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(15, 23, 42, .22);
            transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .social-hero-icon:hover { color: #fff; transform: translateY(-3px) scale(1.05); box-shadow: 0 12px 24px rgba(15, 23, 42, .3); }
        .social-hero-icon.facebook { background: #1877f2; }
        .social-hero-icon.instagram { background: linear-gradient(135deg, #833ab4, #fd1d1d 55%, #fcb045); }
        .social-hero-icon.tiktok { background: #111827; }
        .social-hero-icon.is-disabled { opacity: .7; cursor: not-allowed; pointer-events: none; }
        .social-hero-icon.is-disabled:hover { transform: none; }
        .footer-social-links { display: flex; gap: .65rem; margin-top: 1rem; }
        .footer .footer-social-icon {
            width: 40px;
            height: 40px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #fff;
            font-size: 1.15rem;
            text-decoration: none;
            box-shadow: 0 5px 14px rgba(0, 0, 0, .2);
            transition: transform .2s ease, opacity .2s ease;
        }
        .footer .footer-social-icon:hover { color: #fff; transform: translateY(-2px); }
        .footer-social-icon.facebook { background: #1877f2; }
        .footer-social-icon.instagram { background: linear-gradient(135deg, #833ab4, #fd1d1d 55%, #fcb045); }
        .footer-social-icon.tiktok { background: #111827; }
        .footer-social-icon.is-disabled { opacity: .65; cursor: not-allowed; pointer-events: none; }
        @media (max-width: 991.98px) { .social-nav-icon { margin-bottom: .35rem; } }

        /* ====== SHARED PUBLIC UNDERWATER SURFACE (LOW CONTRAST & DUAL MODE) ====== */
        .underwater-section {
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }
        .underwater-section__rays {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image:
                linear-gradient(142deg, rgba(167, 243, 208, 0.03) 0%, rgba(20, 184, 166, 0.015) 28%, transparent 54%),
                linear-gradient(156deg, transparent 20%, rgba(103, 232, 249, 0.025) 38%, rgba(6, 182, 212, 0.01) 56%, transparent 74%);
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.45) 65%, transparent 100%);
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.45) 65%, transparent 100%);
        }
        .underwater-section__texture {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            opacity: 0.06;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='320' height='180' viewBox='0 0 320 180'%3E%3Cpath d='M0 32 Q 40 16, 80 32 T 160 32 T 240 32 T 320 32' fill='none' stroke='%235eead4' stroke-width='0.9' stroke-opacity='0.35'/%3E%3Cpath d='M0 76 Q 40 92, 80 76 T 160 76 T 240 76 T 320 76' fill='none' stroke='%2367e8f9' stroke-width='0.8' stroke-opacity='0.28'/%3E%3Cpath d='M0 124 Q 40 108, 80 124 T 160 124 T 240 124 T 320 124' fill='none' stroke='%2393c5fd' stroke-width='0.75' stroke-opacity='0.24'/%3E%3Cpath d='M0 162 Q 40 174, 80 162 T 160 162 T 240 162 T 320 162' fill='none' stroke='%235eead4' stroke-width='0.65' stroke-opacity='0.2'/%3E%3C/svg%3E");
            background-size: 320px 180px;
        }
        .underwater-section__waves {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            width: 100%;
            height: 88px;
            z-index: 1;
            pointer-events: none;
        }
        .underwater-section__waves .wave-back { fill: rgba(20, 184, 166, 0.035); }
        .underwater-section__waves .wave-front { fill: rgba(6, 182, 212, 0.022); }
        .underwater-section__content { position: relative; z-index: 2; }

        .underwater-surface {
            background:
                radial-gradient(ellipse 75% 50% at 18% 0%, rgba(20, 184, 166, 0.045) 0%, transparent 65%),
                radial-gradient(ellipse 65% 45% at 85% 15%, rgba(30, 107, 184, 0.035) 0%, transparent 60%),
                linear-gradient(180deg, #f4f8fc 0%, #ebf3f9 52%, #f2f7fb 100%);
        }
        .underwater-surface .underwater-section__rays {
            background-image:
                linear-gradient(142deg, rgba(20, 184, 166, 0.03) 0%, rgba(6, 182, 212, 0.015) 30%, transparent 56%),
                linear-gradient(156deg, transparent 22%, rgba(46, 134, 222, 0.025) 40%, transparent 72%);
        }
        .underwater-surface .underwater-section__texture {
            opacity: 0.075;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='320' height='180' viewBox='0 0 320 180'%3E%3Cpath d='M0 32 Q 40 16, 80 32 T 160 32 T 240 32 T 320 32' fill='none' stroke='%230d9488' stroke-width='0.9' stroke-opacity='0.26'/%3E%3Cpath d='M0 76 Q 40 92, 80 76 T 160 76 T 240 76 T 320 76' fill='none' stroke='%230284c7' stroke-width='0.8' stroke-opacity='0.2'/%3E%3Cpath d='M0 124 Q 40 108, 80 124 T 160 124 T 240 124 T 320 124' fill='none' stroke='%231e6bb8' stroke-width='0.75' stroke-opacity='0.18'/%3E%3Cpath d='M0 162 Q 40 174, 80 162 T 160 162 T 240 162 T 320 162' fill='none' stroke='%230d9488' stroke-width='0.65' stroke-opacity='0.16'/%3E%3C/svg%3E");
        }
        .underwater-surface .underwater-section__waves .wave-back { fill: rgba(20, 184, 166, 0.04); }
        .underwater-surface .underwater-section__waves .wave-front { fill: rgba(14, 116, 144, 0.025); }

        [data-theme="dark"] .underwater-surface {
            background:
                radial-gradient(ellipse 75% 50% at 18% 0%, rgba(20, 184, 166, 0.045) 0%, transparent 65%),
                radial-gradient(ellipse 65% 45% at 85% 15%, rgba(6, 182, 212, 0.035) 0%, transparent 60%),
                linear-gradient(180deg, #0e1b2d 0%, #0c1828 52%, #0a1422 100%);
        }
        [data-theme="dark"] .underwater-surface .underwater-section__texture {
            opacity: 0.045;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='320' height='180' viewBox='0 0 320 180'%3E%3Cpath d='M0 32 Q 40 16, 80 32 T 160 32 T 240 32 T 320 32' fill='none' stroke='%235eead4' stroke-width='0.9' stroke-opacity='0.35'/%3E%3Cpath d='M0 76 Q 40 92, 80 76 T 160 76 T 240 76 T 320 76' fill='none' stroke='%2367e8f9' stroke-width='0.8' stroke-opacity='0.28'/%3E%3Cpath d='M0 124 Q 40 108, 80 124 T 160 124 T 240 124 T 320 124' fill='none' stroke='%2393c5fd' stroke-width='0.75' stroke-opacity='0.24'/%3E%3Cpath d='M0 162 Q 40 174, 80 162 T 160 162 T 240 162 T 320 162' fill='none' stroke='%235eead4' stroke-width='0.65' stroke-opacity='0.2'/%3E%3C/svg%3E");
        }
        [data-theme="dark"] .underwater-surface .underwater-section__waves .wave-back { fill: rgba(20, 184, 166, 0.035); }
        [data-theme="dark"] .underwater-surface .underwater-section__waves .wave-front { fill: rgba(6, 182, 212, 0.02); }
        [data-theme="dark"] .underwater-surface .card-modern {
            background: rgba(17, 24, 39, 0.8);
            border-color: rgba(148, 163, 184, 0.16);
        }
        @media (max-width: 767.98px) {
            .underwater-section__waves { height: 54px; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- GLOBAL LOADING OVERLAY --}}
<div id="loading-overlay" aria-live="polite" aria-busy="true">
    <div class="spinner-border spinner-custom" role="status"></div>
    <div class="loading-text" id="loadingOverlayText">MEMPROSES DATA...</div>
</div>

{{-- NAVBAR --}}
@include('public.partials.navbar')

{{-- CONTENT --}}
@yield('content')

{{-- FOOTER --}}
@include('public.partials.footer')

{{-- WHATSAPP FLOAT --}}
@if($profil->whatsapp)
<a href="https://wa.me/{{ $profil->whatsapp_url_number }}" target="_blank" class="wa-float" title="Hubungi via WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
@endif

<!-- Bootstrap JS & SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
        const isDark = document.documentElement.dataset.theme === 'dark';
        return Swal.fire({
            icon: 'success',
            title: title || 'Berhasil!',
            text: text || '',
            width: 480,
            padding: '2rem',
            confirmButtonText: 'OK',
            confirmButtonColor: '#14B8A6',
            background: isDark ? '#111827' : '#ffffff',
            color: isDark ? '#F1F5F9' : '#0F172A'
        });
    };

    window.showCenterError = function(title, text) {
        if (typeof Swal === 'undefined') return Promise.resolve();
        const isDark = document.documentElement.dataset.theme === 'dark';
        return Swal.fire({
            icon: 'error',
            title: title || 'Gagal!',
            text: text || '',
            width: 480,
            padding: '2rem',
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#EF4444',
            background: isDark ? '#111827' : '#ffffff',
            color: isDark ? '#F1F5F9' : '#0F172A'
        });
    };

    // Global form submit guard (cegah double click + tampilkan loading)
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!form || form.tagName !== 'FORM' || form.hasAttribute('data-no-loading')) return;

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
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(btn => {
                btn.disabled = false;
            });
        });
    });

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
</script>

<!-- 1. LIBRARY ANIMASI -->
<script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/motion@10.16.2/dist/motion.min.js"></script>

<script>
    // ==========================================
    // 1. SETUP LENIS (Smooth Scroll)
    // ==========================================
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // ==========================================
    // 2. SETUP GSAP (Judul Muncul Per Kata)
    // ==========================================
    gsap.registerPlugin(ScrollTrigger);

    document.addEventListener("DOMContentLoaded", function() {
        const textElements = document.querySelectorAll('.animate-text');
        
        textElements.forEach((element) => {
            const text = element.innerText.trim();
            
            element.innerHTML = text.split(/\s+/).map(word => 
                `<span class="gsap-word" style="display:inline-block; opacity:0; transform:translateY(30px);">${word}&nbsp;</span>`
            ).join('');

            gsap.to(element.querySelectorAll('.gsap-word'), {
                scrollTrigger: {
                    trigger: element,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                },
                opacity: 1,
                y: 0,
                duration: 0.8,
                stagger: 0.1,
                ease: "back.out(1.5)"
            });
        });
    });

    // ==========================================
    // 3. SETUP MOTION (Animasi Card & Hover)
    // ==========================================
    document.addEventListener("DOMContentLoaded", function() {
        const { animate, inView } = Motion;

        inView(".animate-card", (info) => {
            animate(
                info.target,
                { opacity: [0, 1], y: [40, 0] },
                { duration: 0.8, easing: [0.17, 0.55, 0.55, 1] }
            );
        });

        document.querySelectorAll('.card-modern, .stat-card, .product-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                animate(card, { scale: 1.03 }, { duration: 0.3 });
            });
            card.addEventListener('mouseleave', () => {
                animate(card, { scale: 1 }, { duration: 0.3 });
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
