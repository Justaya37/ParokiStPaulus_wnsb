<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Paroki Santo Paulus Wonosobo') - Keuskupan Purwokerto</title>
    <meta name="description" content="@yield('meta_description', 'Website Resmi Paroki Santo Paulus Wonosobo - Gereja Katolik berarsitektur Joglo Pangrawit Ceblokan dan spiritualitas Goa Garba di Wonosobo.')">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-paroki.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="{{ asset('js/theme-toggle.js') }}?v={{ file_exists(public_path('js/theme-toggle.js')) ? filemtime(public_path('js/theme-toggle.js')) : time() }}"></script>
    <link rel="stylesheet" href="{{ asset('css/paroki-theme.css') }}?v={{ file_exists(public_path('css/paroki-theme.css')) ? filemtime(public_path('css/paroki-theme.css')) : time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @if(!config('services.google_maps.key'))
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="" defer></script>
    @endif
    <script src="{{ asset('js/paroki-ui.js') }}?v={{ file_exists(public_path('js/paroki-ui.js')) ? filemtime(public_path('js/paroki-ui.js')) : time() }}" defer></script>
    @stack('styles')
</head>
<body>
    <!-- Top Bar -->
    @php
        $waDisplay = $profilParoki?->whatsapp ?? '0812-3456-7890';
        $waLink = $profilParoki?->whatsapp_link ?? 'https://wa.me/6281234567890?text=' . urlencode('Halo Sekretariat Paroki Santo Paulus Wonosobo, saya ingin bertanya...');
    @endphp
    <div class="paroki-topbar">
        <div class="container topbar-container">
            <div class="topbar-contacts">
                <span class="topbar-phone">
                    <i class="fa-solid fa-phone" style="margin-right: 0.35rem; color: var(--color-accent);"></i>
                    {{ $profilParoki?->telepon ?? '(0286) 321xxx' }}
                </span>
                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="topbar-wa topbar-wa-link" title="Hubungi Sekretariat via WhatsApp">
                    <i class="fa-brands fa-whatsapp" style="color: #4ADE80;"></i> {{ $waDisplay }}
                </a>
                <span class="topbar-address">
                    <i class="fa-solid fa-location-dot" style="margin-right: 0.35rem; color: var(--color-accent);"></i>
                    {{ $profilParoki?->alamat_singkat ?? 'Jl. Pemuda No. 10, Wonosobo Timur' }}
                </span>
            </div>
            <div class="topbar-auth">
                @auth
                    <a href="{{ route('dashboard.index') }}">
                        <i class="fa-solid fa-gauge-high"></i> Dashboard ({{ auth()->user()->role->display_name ?? 'Staf' }})
                    </a>
                @else
                    <a href="{{ route('login') }}">
                        <i class="fa-solid fa-lock"></i> Masuk Staf / Romo
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="paroki-navbar">
        <div class="container navbar-container">
            <!-- Brand / Logo -->
            <a href="{{ route('public.index') }}" class="navbar-brand">
                <img src="{{ asset('images/logo-paroki.png') }}" alt="Logo Paroki Santo Paulus Wonosobo" class="brand-logo rounded-full object-cover">
                <img src="{{ asset('images/logo-omk.png') }}" alt="Logo OMK Wonosobo" class="brand-logo brand-logo-omk">
                <div class="brand-text">
                    <div class="brand-title">PAROKI SANTO PAULUS</div>
                    <div class="brand-subtitle">WONOSOBO</div>
                </div>
            </a>

            <!-- Desktop / Mobile Nav Links -->
            <nav id="mainNav" class="navbar-nav" aria-label="Navigasi Utama">
                <a href="{{ route('public.index') }}" class="nav-link {{ request()->routeIs('public.index') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('public.profil') }}" class="nav-link {{ request()->routeIs('public.profil') ? 'active' : '' }}">Profil &amp; Sejarah</a>
                <a href="{{ route('public.pastor') }}" class="nav-link {{ request()->routeIs('public.pastor') ? 'active' : '' }}">Pastor</a>
                <a href="{{ route('public.jadwal') }}" class="nav-link {{ request()->routeIs('public.jadwal') ? 'active' : '' }}">Jadwal Misa</a>
                <a href="{{ route('public.agenda') }}" class="nav-link {{ request()->routeIs('public.agenda*') ? 'active' : '' }}">Agenda</a>
                <a href="{{ route('public.berita') }}" class="nav-link {{ request()->routeIs('public.berita*') ? 'active' : '' }}">Berita</a>
                <a href="{{ route('public.renungan') }}" class="nav-link {{ request()->routeIs('public.renungan*') ? 'active' : '' }}">Renungan</a>
                <a href="{{ route('public.galeri') }}" class="nav-link {{ request()->routeIs('public.galeri*') ? 'active' : '' }}">Galeri</a>

                <!-- Akses Cepat Dropdown -->
                <div class="nav-dropdown" id="quickAccessDropdown">
                    <button type="button" class="nav-dropdown-toggle {{ request()->routeIs('public.warta*', 'public.arsitektur*', 'public.sakramen*', 'public.lingkungan_stasi*') ? 'active' : '' }}" id="quickAccessBtn" aria-haspopup="true" aria-expanded="false">
                        <i class="fa-solid fa-compass" style="color: var(--color-accent); font-size: 0.85rem;"></i>
                        <span>Akses Cepat</span>
                        <i class="fa-solid fa-chevron-down chevron-icon"></i>
                    </button>
                    <div class="nav-dropdown-menu" id="quickAccessMenu">
                        <div class="dropdown-header-paroki">Akses Cepat Informasi</div>
                        <a href="{{ route('public.jadwal') }}" class="dropdown-item-paroki {{ request()->routeIs('public.jadwal*') ? 'active' : '' }}">
                            <i class="fa-regular fa-calendar-check"></i>
                            <span>Jadwal Perayaan Ekaristi</span>
                        </a>
                        <a href="{{ route('public.warta') }}" class="dropdown-item-paroki {{ request()->routeIs('public.warta*') ? 'active' : '' }}">
                            <i class="fa-regular fa-file-pdf"></i>
                            <span>Lembar Warta Paroki (PDF)</span>
                        </a>
                        <a href="{{ route('public.arsitektur') }}" class="dropdown-item-paroki {{ request()->routeIs('public.arsitektur*') ? 'active' : '' }}">
                            <i class="fa-solid fa-landmark"></i>
                            <span>20 Simbol Arsitektur Joglo</span>
                        </a>
                        <a href="{{ route('public.sakramen') }}" class="dropdown-item-paroki {{ request()->routeIs('public.sakramen*') ? 'active' : '' }}">
                            <i class="fa-solid fa-book-bible"></i>
                            <span>Persyaratan &amp; Panduan Sakramen</span>
                        </a>
                        <a href="{{ route('public.lingkungan_stasi') }}" class="dropdown-item-paroki {{ request()->routeIs('public.lingkungan_stasi*') ? 'active' : '' }}">
                            <i class="fa-solid fa-sitemap"></i>
                            <span>14 Lingkungan &amp; 7 Stasi</span>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Navbar Right Actions: Theme Toggle & Mobile Menu -->
            <div class="navbar-actions">
                <button type="button" class="theme-toggle-btn" data-theme-toggle aria-label="Beralih ke Dark Mode" aria-pressed="false" title="Ubah Tema Tampilan">
                    <i class="fa-solid fa-moon theme-icon-moon" data-theme-icon></i>
                    <span data-theme-label>Dark</span>
                </button>

                <button type="button" id="mobileMenuBtn" class="mobile-menu-toggle" aria-label="Buka Menu" aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Body Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="paroki-footer">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 2.5rem; margin-bottom: 2.5rem;">
                <!-- Col 1: About Paroki -->
                <div>
                    <h4 style="font-size: 1.2rem;">Paroki Santo Paulus Wonosobo</h4>
                    <p style="font-size: 0.9rem; line-height: 1.65; margin-bottom: 1rem; color: #E8E2DA;">
                        Gereja Katolik di tanah Wonosobo dengan warisan arsitektur Joglo Pangrawit Ceblokan dan spiritualitas Goa Garba. Rumah ibadat inklusif, hangat, dan berakar pada budaya lokal.
                    </p>
                    <p style="font-size: 0.85rem; color: #C7BBB0;">
                        Pelindung: <strong style="color: #FCFBF8;">Santo Paulus Rasul</strong><br>
                        Keuskupan: <strong style="color: #FCFBF8;">Keuskupan Purwokerto</strong>
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 style="font-size: 1.125rem;">Akses Cepat Informasi</h4>
                    <ul style="list-style: none; font-size: 0.9rem; line-height: 2.05;">
                        <li><a href="{{ route('public.jadwal') }}"><i class="fa-solid fa-chevron-right" style="font-size: 0.72rem; color: var(--color-accent); margin-right: 0.35rem;"></i> Jadwal Perayaan Ekaristi</a></li>
                        <li><a href="{{ route('public.warta') }}"><i class="fa-solid fa-chevron-right" style="font-size: 0.72rem; color: var(--color-accent); margin-right: 0.35rem;"></i> Lembar Warta Paroki (PDF)</a></li>
                        <li><a href="{{ route('public.arsitektur') }}"><i class="fa-solid fa-chevron-right" style="font-size: 0.72rem; color: var(--color-accent); margin-right: 0.35rem;"></i> 20 Simbol Arsitektur Joglo</a></li>
                        <li><a href="{{ route('public.sakramen') }}"><i class="fa-solid fa-chevron-right" style="font-size: 0.72rem; color: var(--color-accent); margin-right: 0.35rem;"></i> Persyaratan &amp; Panduan Sakramen</a></li>
                        <li><a href="{{ route('public.lingkungan_stasi') }}"><i class="fa-solid fa-chevron-right" style="font-size: 0.72rem; color: var(--color-accent); margin-right: 0.35rem;"></i> 14 Lingkungan &amp; 7 Stasi</a></li>
                    </ul>
                </div>

                <!-- Col 3: Contact & Sekretariat -->
                <div>
                    <h4 style="font-size: 1.125rem;">Sekretariat Paroki</h4>
                    <p style="font-size: 0.9rem; line-height: 1.7; color: #E8E2DA;">
                        <i class="fa-solid fa-location-dot" style="color: var(--color-accent); margin-right: 0.5rem;"></i> {{ $profilParoki?->alamat ?? 'Jl. Pemuda No.10, RW.04, Wonosobo Timur, Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311 (sekitar 500 meter di utara Alun-Alun Wonosobo)' }}<br>
                        <i class="fa-solid fa-phone" style="color: var(--color-accent); margin-right: 0.5rem;"></i> {{ $profilParoki?->telepon ?? '(0286) 321xxx' }}<br>
                        <i class="fa-solid fa-envelope" style="color: var(--color-accent); margin-right: 0.5rem;"></i> {{ $profilParoki?->email ?? 'sekretariat@parokiwonosobo.org' }}<br>
                        <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="footer-wa-link" title="Hubungi Sekretariat Paroki via WhatsApp">
                            <i class="fa-brands fa-whatsapp" style="color: #4ADE80;"></i> {{ $waDisplay }}
                        </a>
                    </p>
                    <div style="margin-top: 0.85rem; font-size: 0.825rem; color: #C7BBB0;">
                        Jam Layanan Sekretariat:<br>
                        Senin - Sabtu: 08.00 - 14.00 WIB | Minggu: 08.00 - 12.00 WIB
                    </div>

                    <!-- Peta Interaktif -->
                    <div style="margin-top: 1rem;">
                        <div style="font-size: 0.825rem; font-weight: 600; color: var(--color-accent); margin-bottom: 0.35rem;">
                            <i class="fa-solid fa-location-dot"></i> Peta Lokasi Gereja:
                        </div>
                        <div class="footer-map-box">
                            <div id="footerMap"
                                 data-lat="{{ (float) ($profilParoki?->latitude ?? -7.35649) }}"
                                 data-lng="{{ (float) ($profilParoki?->longitude ?? 109.90331) }}"
                                 data-provider="{{ config('services.google_maps.key') ? 'google' : 'leaflet' }}"
                                 style="height: 160px; width: 100%;"></div>
                        </div>
                        <div style="margin-top: 0.65rem;">
                            <a href="https://www.google.com/maps/search/?api=1&query=Gereja+Katolik+Santo+Paulus+Wonosobo+Jl.+Pemuda+No.10+Wonosobo" target="_blank" rel="noopener noreferrer" class="btn-paroki btn-footer-cta btn-sm">
                                <i class="fa-solid fa-map-location-dot"></i> Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid rgba(252, 251, 248, 0.12); padding-top: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; font-size: 0.825rem; color: #C7BBB0;">
                <div>
                    &copy; {{ date('Y') }} Paroki Santo Paulus Wonosobo - Keuskupan Purwokerto. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
    @if(config('services.google_maps.key'))
        <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initParokiMaps"></script>
    @endif
</body>
</html>
