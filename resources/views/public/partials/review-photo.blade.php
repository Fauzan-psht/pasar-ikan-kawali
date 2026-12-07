@if($rating->foto)
    <img
        src="{{ asset('storage/'.$rating->foto) }}"
        alt="Foto ulasan dari {{ $rating->nama }}"
        class="review-photo {{ $photoClass }}"
        loading="lazy"
    >
@else
    <img
        src="{{ asset('images/fish-fallback/gurame.jpg') }}"
        alt="Foto sementara ikan air tawar untuk ulasan dari {{ $rating->nama }}"
        class="review-photo {{ $photoClass }}"
        loading="lazy"
    >
    <small class="review-photo-credit">
        <a
            href="https://commons.wikimedia.org/wiki/File:Osphronemus_goramy_2008_G1.jpg"
            target="_blank"
            rel="noopener noreferrer"
        >
            Foto sementara: George Chernilevsky / Wikimedia Commons (Public domain)
        </a>
    </small>
@endif
