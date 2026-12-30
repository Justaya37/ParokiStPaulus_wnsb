<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Informasi Paroki Santo Paulus Wonosobo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-paroki.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <script src="{{ asset('js/theme-toggle.js') }}?v={{ file_exists(public_path('js/theme-toggle.js')) ? filemtime(public_path('js/theme-toggle.js')) : time() }}"></script>
    <link rel="stylesheet" href="{{ asset('css/paroki-theme.css') }}?v={{ file_exists(public_path('css/paroki-theme.css')) ? filemtime(public_path('css/paroki-theme.css')) : time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="{{ asset('js/paroki-ui.js') }}?v={{ file_exists(public_path('js/paroki-ui.js')) ? filemtime(public_path('js/paroki-ui.js')) : time() }}" defer></script>
    @stack('styles')
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="dashboard-sidebar" aria-label="Menu Dashboard">
            <div class="sidebar-header">
                <a href="{{ auth()->user()->isRomoParoki() ? route('romo.renungan.index') : route('dashboard.index') }}" class="sidebar-brand-link">
                    <div class="sidebar-logo-row">
                        <img src="{{ asset('images/logo-paroki.png') }}" alt="Logo Paroki Santo Paulus Wonosobo" class="rounded-full object-cover" style="height: 42px; width: 42px; flex-shrink: 0;">
                        <img src="{{ asset('images/logo-omk.png') }}" alt="Logo OMK Wonosobo" class="brand-logo-omk" style="height: 42px; width: 42px; flex-shrink: 0;">
                    </div>
                    <div>
                        <div class="sidebar-brand-title">ST. PAULUS</div>
                        <div class="sidebar-brand-subtitle">WONOSOBO ADMIN</div>
                    </div>
                </a>
                <div class="sidebar-user-box">
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()->role->display_name ?? 'Pengguna' }}</div>
                </div>
            </div>

            <!-- Role-Based Navigation Menu -->
            <ul class="sidebar-menu">
                @if(auth()->user()->isRomoParoki())
                    {{-- MENU KHUSUS ROMO PAROKI: RENUNGAN + PANTAUAN PAROKI READ-ONLY --}}
                    <li class="sidebar-section-label">
                        Rubrik Renungan &amp; Sapaan Gembala
                    </li>
                    <li>
                        <a href="{{ route('romo.renungan.index') }}" class="sidebar-link {{ request()->routeIs('romo.renungan*') ? 'active' : '' }}">
                            <i class="fa-solid fa-book-bible"></i>
                            <span>Renungan Gembala</span>
                        </a>
                    </li>

                    <li class="sidebar-section-label">
                        Pantauan Paroki (Read-Only)
                    </li>
                    <li>
                        <a href="{{ route('admin.agenda.index') }}" class="sidebar-link {{ request()->routeIs('admin.agenda*') ? 'active' : '' }}">
                            <i class="fa-solid fa-clipboard-list"></i>
                            <span>Agenda Kegiatan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('master.lingkungan.index') }}" class="sidebar-link {{ request()->routeIs('master.lingkungan*') ? 'active' : '' }}">
                            <i class="fa-solid fa-map-location-dot"></i>
                            <span>14 Lingkungan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('master.stasi.index') }}" class="sidebar-link {{ request()->routeIs('master.stasi*') ? 'active' : '' }}">
                            <i class="fa-solid fa-building-columns"></i>
                            <span>7 Stasi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.warta.index') }}" class="sidebar-link {{ request()->routeIs('admin.warta*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span>Warta Paroki</span>
                        </a>
                    </li>
                @else
                    <li>
                        <a href="{{ route('dashboard.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Dashboard Utama</span>
                        </a>
                    </li>

                    {{-- MENU SISTEM & MONITORING (EKSKLUSIF SUPER ADMIN) --}}
                    @if(auth()->user()->canManageSystem())
                        <li class="sidebar-section-label">
                            Sistem &amp; Monitoring
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-shield"></i>
                                <span>Manajemen Pengguna</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.audit_logs') }}" class="sidebar-link {{ request()->routeIs('admin.audit_logs*') ? 'active' : '' }}">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Audit &amp; Error Log</span>
                            </a>
                        </li>
                    @endif

                    {{-- MENU OPERASIONAL PAROKI (SUPER ADMIN & SEKRETARIAT) --}}
                    @if(auth()->user()->canManageOperasional())
                        <li class="sidebar-section-label">
                            Operasional Paroki
                        </li>
                        <li>
                            <a href="{{ route('admin.jadwal.index') }}" class="sidebar-link {{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
                                <i class="fa-solid fa-calendar-days"></i>
                                <span>Jadwal Ekaristi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.petugas.index') }}" class="sidebar-link {{ request()->routeIs('admin.petugas*') ? 'active' : '' }}">
                                <i class="fa-solid fa-users-gear"></i>
                                <span>Petugas Liturgi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.agenda.index') }}" class="sidebar-link {{ request()->routeIs('admin.agenda*') ? 'active' : '' }}">
                                <i class="fa-solid fa-clipboard-list"></i>
                                <span>Agenda Kegiatan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.warta.index') }}" class="sidebar-link {{ request()->routeIs('admin.warta*') ? 'active' : '' }}">
                                <i class="fa-solid fa-file-pdf"></i>
                                <span>Warta Paroki</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.profil') }}" class="sidebar-link {{ request()->routeIs('master.profil') ? 'active' : '' }}">
                                <i class="fa-solid fa-church"></i>
                                <span>Profil Paroki</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.sejarah.index') }}" class="sidebar-link {{ request()->routeIs('master.sejarah*') ? 'active' : '' }}">
                                <i class="fa-solid fa-timeline"></i>
                                <span>Sejarah Paroki</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.arsitektur') }}" class="sidebar-link {{ request()->routeIs('master.arsitektur*') ? 'active' : '' }}">
                                <i class="fa-solid fa-landmark"></i>
                                <span>Filosofi &amp; 20 Simbol</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.pastor.index') }}" class="sidebar-link {{ request()->routeIs('master.pastor*') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-tie"></i>
                                <span>Data Pastor</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.lingkungan.index') }}" class="sidebar-link {{ request()->routeIs('master.lingkungan*') ? 'active' : '' }}">
                                <i class="fa-solid fa-map-location-dot"></i>
                                <span>14 Lingkungan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.stasi.index') }}" class="sidebar-link {{ request()->routeIs('master.stasi*') ? 'active' : '' }}">
                                <i class="fa-solid fa-building-columns"></i>
                                <span>7 Stasi</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.kategorial.index') }}" class="sidebar-link {{ request()->routeIs('master.kategorial*') ? 'active' : '' }}">
                                <i class="fa-solid fa-people-group"></i>
                                <span>Organisasi Kategorial</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('master.sakramen.index') }}" class="sidebar-link {{ request()->routeIs('master.sakramen*') ? 'active' : '' }}">
                                <i class="fa-solid fa-hands-praying"></i>
                                <span>Informasi Sakramen</span>
                            </a>
                        </li>
                    @endif

                    {{-- OVERRIDE RENUNGAN UNTUK SUPER ADMIN --}}
                    @if(auth()->user()->isSuperAdmin())
                        <li class="sidebar-section-label">
                            Rubrik Renungan
                        </li>
                        <li>
                            <a href="{{ route('romo.renungan.index') }}" class="sidebar-link {{ request()->routeIs('romo.renungan*') ? 'active' : '' }}">
                                <i class="fa-solid fa-book-bible"></i>
                                <span>Renungan Gembala</span>
                            </a>
                        </li>
                    @endif

                    {{-- MENU TIM KOMSOS / OMK (+ OVERRIDE SUPER ADMIN) --}}
                    @if(auth()->user()->canManageKomsos())
                        <li class="sidebar-section-label">
                            Media Komsos &amp; OMK
                        </li>
                        <li>
                            <a href="{{ route('komsos.berita.index') }}" class="sidebar-link {{ request()->routeIs('komsos.berita*') ? 'active' : '' }}">
                                <i class="fa-solid fa-newspaper"></i>
                                <span>Berita Paroki</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('komsos.kategori.index') }}" class="sidebar-link {{ request()->routeIs('komsos.kategori*') ? 'active' : '' }}">
                                <i class="fa-solid fa-tags"></i>
                                <span>Kategori Berita</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('komsos.galeri.index') }}" class="sidebar-link {{ request()->routeIs('komsos.galeri*') ? 'active' : '' }}">
                                <i class="fa-solid fa-images"></i>
                                <span>Galeri &amp; Foto</span>
                            </a>
                        </li>
                    @endif
                @endif
            </ul>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-paroki btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Body -->
        <div class="dashboard-main">
            <!-- Topbar -->
            <header class="dashboard-topbar">
                <div class="topbar-left">
                    <button type="button" id="sidebarToggleBtn" class="mobile-menu-toggle" aria-label="Toggle Sidebar" aria-expanded="false">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="topbar-page-title">@yield('title', 'Dashboard')</div>
                    <a href="{{ route('public.index') }}" target="_blank" rel="noopener noreferrer" class="topbar-public-link">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Website Publik
                    </a>
                </div>

                <div class="topbar-right">
                    <button type="button" class="theme-toggle-btn" data-theme-toggle aria-label="Beralih ke Dark Mode" aria-pressed="false" title="Ubah Tema Tampilan">
                        <i class="fa-solid fa-moon theme-icon-moon" data-theme-icon></i>
                        <span data-theme-label>Dark</span>
                    </button>

                    <div class="topbar-user-info">
                        <div class="topbar-user-name">{{ auth()->user()->name }}</div>
                        <div class="topbar-user-role">{{ auth()->user()->role->display_name ?? 'User' }}</div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="dashboard-content">
                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="alert-paroki alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-paroki alert-danger">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-paroki alert-danger" style="display: block;">
                        <div style="font-weight: 600; margin-bottom: 0.35rem;"><i class="fa-solid fa-circle-exclamation"></i> Terdapat kesalahan pengisian data:</div>
                        <ul style="margin-left: 1.5rem; font-size: 0.85rem;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
