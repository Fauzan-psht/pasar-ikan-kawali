@php $profil ??= \App\Models\ProfilPasar::current(); @endphp
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5>{{ $profil->nama }}</h5>
                @if($profil->deskripsi)
                <p style="font-size:0.92rem;line-height:1.7;color:rgba(255,255,255,0.78);margin-bottom:0.75rem;">
                    {{ $profil->deskripsi }}
                </p>
                @endif
                <div class="footer-social-links" aria-label="Media sosial pasar">
                    <a href="{{ $profil->facebook ?: '#' }}" @if($profil->facebook) target="_blank" rel="noopener noreferrer" @else aria-disabled="true" @endif class="footer-social-icon facebook {{ $profil->facebook ? '' : 'is-disabled' }}" aria-label="Facebook" title="{{ $profil->facebook ? 'Facebook' : 'Facebook belum diatur' }}"><i class="bi bi-facebook"></i></a>
                    <a href="{{ $profil->instagram ?: '#' }}" @if($profil->instagram) target="_blank" rel="noopener noreferrer" @else aria-disabled="true" @endif class="footer-social-icon instagram {{ $profil->instagram ? '' : 'is-disabled' }}" aria-label="Instagram" title="{{ $profil->instagram ? 'Instagram' : 'Instagram belum diatur' }}"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $profil->tiktok ?: '#' }}" @if($profil->tiktok) target="_blank" rel="noopener noreferrer" @else aria-disabled="true" @endif class="footer-social-icon tiktok {{ $profil->tiktok ? '' : 'is-disabled' }}" aria-label="TikTok" title="{{ $profil->tiktok ? 'TikTok' : 'TikTok belum diatur' }}"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5>Menu</h5>
                <a href="{{ route('public.home') }}">Beranda</a>
                <a href="{{ route('public.profil') }}">Profil</a>
                <a href="{{ route('public.katalog') }}">Katalog</a>
                <a href="{{ route('public.ulasan') }}">Ulasan</a>
                <a href="{{ route('public.kontak') }}">Kontak</a>
            </div>
            <div class="col-lg-3 col-md-4">
                <h5>Kontak</h5>
                @if($profil->alamat)<p style="font-size:0.9rem;"><i class="bi bi-geo-alt me-2"></i>{{ $profil->alamat }}</p>@endif
                @if($profil->telepon)<p style="font-size:0.9rem;"><i class="bi bi-telephone me-2"></i>{{ $profil->telepon }}</p>@endif
                @if($profil->email)<p style="font-size:0.9rem;"><i class="bi bi-envelope me-2"></i>{{ $profil->email }}</p>@endif
                @if($profil->whatsapp)<p style="font-size:0.9rem;"><a href="https://wa.me/{{ $profil->whatsapp_url_number }}" target="_blank"><i class="bi bi-whatsapp me-2"></i>Hubungi WhatsApp</a></p>@endif
                @if($profil->jam_buka)<p style="font-size:0.9rem;"><i class="bi bi-clock me-2"></i>{{ $profil->jam_buka }}</p>@endif
            </div>
            <div class="col-lg-3 col-md-4">
                <h5>Lokasi</h5>
                <p style="font-size:0.9rem;">Kunjungi pasar kami melalui Google Maps.</p>
                @if($profil->maps_url)
                <a href="{{ $profil->maps_url }}" target="_blank" class="btn btn-sm" style="background:linear-gradient(135deg,var(--accent-teal),var(--accent-cyan));color:#fff;border:none;padding:0.5rem 1rem;border-radius:8px;margin-top:0.5rem;">
                    <i class="bi bi-geo-alt-fill me-1"></i> Buka Google Maps
                </a>
                @endif
            </div>
        </div>
        <div class="footer-bottom text-center">
            &copy; {{ date('Y') }} {{ $profil->nama }}. All rights reserved. | Dibuat dengan <i class="bi bi-heart-fill" style="color:var(--accent-teal);"></i> untuk masyarakat Kawali.
        </div>
    </div>
</footer>
