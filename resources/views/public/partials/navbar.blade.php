<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('public.home') }}">
            @php $profilNav = \App\Models\ProfilPasar::current(); @endphp
            
            {{-- KUNCI UTAMA: Paksa gambar jadi 40px pakai !important --}}
            @if($profilNav->logo)
                <img src="{{ asset('storage/'.$profilNav->logo) }}" alt="Logo Pasar Ikan" style="height: 40px !important; width: auto !important; max-width: 100px !important; object-fit: contain !important; border-radius: 6px;">
            @else
                <span class="brand-icon"><i class="bi bi-fish"></i></span>
            @endif
            
            <span>Pasar Ikan <span style="color: var(--accent-teal);">Kawali</span></span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" style="color:#fff;">
            <i class="bi bi-list" style="font-size:1.6rem;"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.katalog*') ? 'active' : '' }}" href="{{ route('public.katalog') }}">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.profil') ? 'active' : '' }}" href="{{ route('public.profil') }}">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.galeri') ? 'active' : '' }}" href="{{ route('public.galeri') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.ulasan') ? 'active' : '' }}" href="{{ route('public.ulasan') }}">Ulasan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.kontak') ? 'active' : '' }}" href="{{ route('public.kontak') }}">Kontak</a>
                </li>
                
                {{-- MENU KERANJANG (Tambahan Baru) --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.cart') ? 'active' : '' }}" href="{{ route('public.cart') }}">
                        <i class="bi bi-cart3"></i> Keranjang 
                        @if(session('cart'))
                            <span class="badge bg-danger rounded-pill">{{ count(session('cart')) }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item public-header-column public-clock-column mt-2 mt-lg-0">
                    <span class="public-clock" id="publicClock" aria-live="polite"></span>
                </li>
                {{-- TOMBOL MODE GELAP/TERANG --}}
                <li class="nav-item public-header-column public-theme-column mt-2 mt-lg-0">
                    <button type="button" class="btn btn-sm btn-outline-light rounded-circle" id="publicThemeToggle" style="width: 36px; height: 36px; padding: 0;" title="Ganti Tema" aria-label="Gunakan tema gelap" aria-pressed="false">
                        <i class="bi bi-moon-stars theme-icon-moon" id="themeIcon" aria-hidden="true"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

@push('scripts')
<script>
    // SCRIPT UNTUK MODE GELAP/TERANG & JAM (Asli Punyamu)
    document.addEventListener('DOMContentLoaded', function() {
        const themeToggleBtn = document.getElementById('publicThemeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const htmlElement = document.documentElement;
        const publicClock = document.getElementById('publicClock');

        const updatePublicClock = () => {
            if (!publicClock) return;
            const now = new Date();
            publicClock.textContent = `${now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' })} • ${now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })}`;
        };

        updatePublicClock();
        window.setInterval(updatePublicClock, 1000);

        if (!themeToggleBtn) return;

        function applyTheme(theme) {
            const isDark = theme === 'dark';
            htmlElement.dataset.theme = theme;
            htmlElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('visitor-theme', theme);
            localStorage.setItem('theme', theme);

            themeToggleBtn.setAttribute('aria-pressed', String(isDark));
            themeToggleBtn.setAttribute('aria-label', isDark ? 'Gunakan tema terang' : 'Gunakan tema gelap');

            if (themeIcon) {
                themeIcon.classList.toggle('bi-sun', isDark);
                themeIcon.classList.toggle('bi-moon-stars', !isDark);
                themeIcon.classList.toggle('theme-icon-sun', isDark);
                themeIcon.classList.toggle('theme-icon-moon', !isDark);
            }
        }

        const savedTheme = localStorage.getItem('visitor-theme') || localStorage.getItem('theme');
        applyTheme(savedTheme === 'dark' ? 'dark' : 'light');

        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = htmlElement.dataset.theme === 'dark' ? 'dark' : 'light';
            applyTheme(currentTheme === 'light' ? 'dark' : 'light');
        });
    });
</script>
@endpush