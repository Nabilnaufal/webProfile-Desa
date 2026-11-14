@php
    $type = $type ?? 'full';
    $socialLinks = array_values(
        array_filter(
            [
                ['label' => 'TikTok', 'icon' => 'fa-tiktok', 'url' => $appSettings->tiktok_url],
                ['label' => 'Facebook', 'icon' => 'fa-facebook-f', 'url' => $appSettings->facebook_url],
                ['label' => 'Instagram', 'icon' => 'fa-instagram', 'url' => $appSettings->instagram_url],
            ],
            fn($social) => filled($social['url']),
        ),
    );
@endphp

<footer class="footer">
    <div class="container">
        @if ($type === 'compact')
            <div
                class="footer-bottom mt-0! flex justify-between gap-5 pt-5 mt-10.5 border-t border-white/12 text-[0.82rem] max-[640px]:block max-[640px]:mt-7 max-[640px]:[&_p+p]:mt-2">
                <p>© 2026 Pemerintah {{ $appSettings->nama_desa }}</p>
                <p><a href="{{ $link ?? route('home') }}">{{ $label ?? 'Kembali ke beranda' }}</a></p>
            </div>
        @elseif ($type === 'simple')
            <div
                class="footer-grid grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-[1.4fr_1fr_1fr_1fr] gap-6.5 min-[641px]:gap-9.5">
                <div>
                    <a class="brand" href="{{ route('home') }}">
                        @if ($appSettings->logo)
                            <img class="brand-logo" src="{{ asset('images/' . $appSettings->logo) }}"
                                alt="Logo {{ $appSettings->nama_desa }}">
                        @else
                            <span class="brand-mark">DS</span>
                        @endif
                        <span>{{ $appSettings->nama_desa }}</span>
                    </a>
                    <p class="mt-4.5">{{ $appSettings->alamat }}</p>
                    <div class="mt-5 flex items-center gap-2.5">
                        @foreach ($socialLinks as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                aria-label="{{ $social['label'] }} {{ $appSettings->nama_desa }}"
                                title="{{ $social['label'] }}"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:border-white/50 hover:bg-white/10">
                                <i class="fa-brands {{ $social['icon'] }}" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3>Jelajah</h3>
                    <ul>
                        <li><a href="{{ route('profile') }}">Profil Desa</a></li>
                        <li><a href="{{ route('units.index') }}">Lembaga Desa</a></li>
                        <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Potensi</h3>
                    <ul>
                        <li><a href="{{ route('gallery') }}">Galeri</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Hubungi</h3>
                    <ul>
                        <li><a href="{{ route('contact') }}">(0265) 123-456</a></li>
                        <li><a href="">halo@desamarindal2.id</a></li>

                    </ul>
                </div>
            </div>
            <div
                class="footer-bottom flex justify-between gap-5 pt-5 mt-10.5 border-t border-white/12 text-[0.82rem] max-[640px]:block max-[640px]:mt-7 max-[640px]:[&_p+p]:mt-2">
                <p>© 2026 Pemerintah {{ $appSettings->nama_desa }}</p>
                <p>Website Profil Desa</p>
            </div>



            {{-- ========= ELSE ======== --}}
        @else
            <div
                class="footer-grid grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-[1.4fr_1fr_1fr_1fr] gap-6.5 min-[641px]:gap-9.5">
                <div>
                    <a class="brand" href="{{ route('home') }}">
                        @if ($appSettings->logo)
                            <img class="brand-logo" src="{{ asset('images/' . $appSettings->logo) }}"
                                alt="Logo {{ $appSettings->nama_desa }}">
                        @else
                            <span class="brand-mark">DS</span>
                        @endif
                        <span>{{ $appSettings->nama_desa }}<small>Kabupaten Deli Serdang</small></span>
                    </a>
                    <p class="mt-4.5">{{ $appSettings->alamat }}</p>
                    <div class="mt-5 flex items-center gap-2.5">
                        @foreach ($socialLinks as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                aria-label="{{ $social['label'] }} {{ $appSettings->nama_desa }}"
                                title="{{ $social['label'] }}"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 text-white transition hover:border-white/50 hover:bg-white/10">
                                <i class="fa-brands {{ $social['icon'] }}" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h3>Jelajah</h3>
                    <ul>
                        <li><a href="{{ route('profile') }}">Profil Desa</a></li>
                        <li><a href="{{ route('units.index') }}">Lembaga Desa</a></li>
                        <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
                        <li><a href="{{ route('news') }}">Berita</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Informasi</h3>
                    <ul>
                        <li><a href="{{ route('gallery') }}">Galeri</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Terhubung</h3>
                    <ul>
                        <li><a href="">halo@desamarindal2.id</a></li>
                        <li><a href="{{ route('contact') }}">Kontak Kami</a></li>

                    </ul>
                </div>
            </div>
            <div
                class="footer-bottom flex justify-between gap-5 pt-5 mt-10.5 border-t border-white/12 text-[0.82rem] max-[640px]:block max-[640px]:mt-7 max-[640px]:[&_p+p]:mt-2">
                <p>© 2026 Pemerintah {{ $appSettings->nama_desa }}.</p>
                <p>Website Desa Marindal II · Transparan & Terbuka</p>
            </div>
        @endif
    </div>
</footer>
