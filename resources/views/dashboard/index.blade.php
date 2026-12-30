@extends('layouts.dashboard')

@section('title', 'Dashboard Utama')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Selamat Datang, {{ auth()->user()->name }}</h1>
        <p class="module-subtitle">
            Peran: <strong>{{ auth()->user()->role->display_name }}</strong> &bull; Sistem Informasi &amp; Profil Paroki Santo Paulus Wonosobo
        </p>
    </div>
</div>

<!-- Statistik Ringkas Berdasarkan Wewenang (Tanpa Kalender Liturgi) -->
<div class="stat-grid">
    @if(auth()->user()->canManageOperasional())
        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Jadwal Misa Aktif</div>
                <div class="stat-card-value">{{ $stats['total_jadwal'] }}</div>
                <a href="{{ route('admin.jadwal.index') }}" class="stat-card-link">Kelola Jadwal &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Lingkungan / Stasi</div>
                <div class="stat-card-value">{{ $stats['total_lingkungan'] }} / {{ $stats['total_stasi'] }}</div>
                <a href="{{ route('master.lingkungan.index') }}" class="stat-card-link">Data Master &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-map-location-dot"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Warta Paroki Terbit</div>
                <div class="stat-card-value">{{ $stats['total_warta'] }}</div>
                <a href="{{ route('admin.warta.index') }}" class="stat-card-link">Kelola Berkas PDF &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-file-pdf"></i>
            </div>
        </div>

        @if(auth()->user()->canManageSystem())
            <div class="stat-card">
                <div class="stat-card-body">
                    <div class="stat-card-label">Pengguna Sistem</div>
                    <div class="stat-card-value">{{ $stats['total_users'] }}</div>
                    <a href="{{ route('admin.users.index') }}" class="stat-card-link">Manajemen Akun &rarr;</a>
                </div>
                <div class="stat-icon-box" aria-hidden="true">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
            </div>
        @else
            <div class="stat-card">
                <div class="stat-card-body">
                    <div class="stat-card-label">Agenda Kegiatan Aktif</div>
                    <div class="stat-card-value">{{ $stats['total_agenda'] }}</div>
                    <a href="{{ route('admin.agenda.index') }}" class="stat-card-link">Kelola Agenda &rarr;</a>
                </div>
                <div class="stat-icon-box" aria-hidden="true">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
            </div>
        @endif
    @endif

    @if(auth()->user()->canManageKomsos())
        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Total Berita</div>
                <div class="stat-card-value">{{ $stats['total_berita'] }}</div>
                <a href="{{ route('komsos.berita.index') }}" class="stat-card-link">Buka Berita &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-newspaper"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Arsip / Draft Berita</div>
                <div class="stat-card-value">{{ $stats['total_berita_draft'] }}</div>
                <a href="{{ route('komsos.berita.index') }}" class="stat-card-link">Tinjau Draft &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-box-archive"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Album Galeri</div>
                <div class="stat-card-value">{{ $stats['total_galeri'] }}</div>
                <a href="{{ route('komsos.galeri.index') }}" class="stat-card-link">Kelola Foto &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-images"></i>
            </div>
        </div>
    @endif

    @if(auth()->user()->isSuperAdmin())
        <div class="stat-card">
            <div class="stat-card-body">
                <div class="stat-card-label">Renungan Gembala</div>
                <div class="stat-card-value">{{ $stats['total_renungan'] }}</div>
                <a href="{{ route('romo.renungan.index') }}" class="stat-card-link">Lihat Renungan &rarr;</a>
            </div>
            <div class="stat-icon-box" aria-hidden="true">
                <i class="fa-solid fa-book-bible"></i>
            </div>
        </div>
    @endif
</div>

<!-- Ringkasan Data Aktual Paroki -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: 1.5rem;">
    <!-- Jadwal Terdaftar -->
    <div class="card-static">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
            <h2 style="font-size: 1.1rem; margin: 0;">Jadwal Misa Aktif Terbaru</h2>
            @if(auth()->user()->canManageOperasional())
                <a href="{{ route('admin.jadwal.index') }}" style="font-size: 0.8rem; font-weight: 600;">Semua Jadwal</a>
            @endif
        </div>
        <ul style="list-style: none; font-size: 0.875rem;">
            @forelse($recentJadwals as $rj)
                <li style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; border-bottom: 1px solid var(--color-border); padding: 0.65rem 0;">
                    <div>
                        <strong style="color: var(--color-heading);">{{ $rj->nama_perayaan }}</strong>
                        <div style="font-size: 0.78rem; color: var(--color-text-secondary); margin-top: 0.15rem;">
                            {{ $rj->stasi ? $rj->stasi->nama_stasi : 'Gereja Utama' }} &bull; {{ $rj->hari ?? $rj->tanggal?->format('d/m/Y') }}
                        </div>
                    </div>
                    <span class="badge-paroki badge-stasi">{{ date('H:i', strtotime($rj->waktu_mulai)) }} WIB</span>
                </li>
            @empty
                <li style="color: var(--color-text-secondary); padding: 0.5rem 0;">Belum ada jadwal yang dimasukkan.</li>
            @endforelse
        </ul>
    </div>

    <!-- Panel Sekunder Berdasarkan Role -->
    @if(auth()->user()->canManageSystem())
        <div class="card-static">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
                <h2 style="font-size: 1.1rem; margin: 0;">Catatan Aktivitas Terkini</h2>
                <a href="{{ route('admin.audit_logs') }}" style="font-size: 0.8rem; font-weight: 600;">Buka Log</a>
            </div>
            <ul style="list-style: none; font-size: 0.85rem;">
                @forelse($recentAudits as $ra)
                    <li style="border-bottom: 1px solid var(--color-border); padding: 0.65rem 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="badge-paroki {{ $ra->aksi === 'DELETE' ? 'badge-danger' : 'badge-utama' }}" style="font-size: 0.7rem;">
                                {{ $ra->aksi }}
                            </span>
                            <span style="font-size: 0.75rem; color: var(--color-text-secondary);">
                                {{ $ra->created_at ? $ra->created_at->diffForHumans() : '' }}
                            </span>
                        </div>
                        <div style="margin-top: 0.3rem; color: var(--color-text-primary);">
                            <strong>{{ $ra->entitas }}</strong> oleh <em>{{ $ra->user->name ?? 'Sistem' }}</em> ({{ $ra->role_name }})
                        </div>
                    </li>
                @empty
                    <li style="color: var(--color-text-secondary); padding: 0.5rem 0;">Belum ada catatan aktivitas di log audit.</li>
                @endforelse
            </ul>
        </div>
    @elseif(auth()->user()->isAdminSekretariat())
        <div class="card-static">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
                <h2 style="font-size: 1.1rem; margin: 0;">Agenda Kegiatan Terbaru</h2>
                <a href="{{ route('admin.agenda.index') }}" style="font-size: 0.8rem; font-weight: 600;">Kelola Agenda</a>
            </div>
            <ul style="list-style: none; font-size: 0.85rem;">
                @forelse($recentAgendas as $ag)
                    <li style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; border-bottom: 1px solid var(--color-border); padding: 0.65rem 0;">
                        <div style="min-width: 0;">
                            <strong style="color: var(--color-heading); display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $ag->nama_kegiatan }}</strong>
                            <span style="font-size: 0.75rem; color: var(--color-text-secondary);">
                                {{ $ag->lokasi }}
                            </span>
                        </div>
                        <span class="badge-paroki badge-stasi" style="flex-shrink: 0;">
                            {{ $ag->tanggal_mulai ? $ag->tanggal_mulai->format('d/m/Y') : '-' }}
                        </span>
                    </li>
                @empty
                    <li style="color: var(--color-text-secondary); padding: 0.5rem 0;">Belum ada agenda kegiatan aktif.</li>
                @endforelse
            </ul>
        </div>
    @endif

    @if(auth()->user()->canManageKomsos())
        <div class="card-static">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--color-border);">
                <h2 style="font-size: 1.1rem; margin: 0;">Publikasi Berita Terbaru</h2>
                <a href="{{ route('komsos.berita.index') }}" style="font-size: 0.8rem; font-weight: 600;">Kelola Berita</a>
            </div>
            <ul style="list-style: none; font-size: 0.85rem;">
                @forelse($recentBeritas as $rb)
                    <li style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; border-bottom: 1px solid var(--color-border); padding: 0.65rem 0;">
                        <div style="min-width: 0;">
                            <strong style="color: var(--color-heading); display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $rb->judul }}</strong>
                            <span style="font-size: 0.75rem; color: var(--color-text-secondary);">
                                {{ $rb->created_at ? $rb->created_at->format('d/m/Y') : '-' }}
                            </span>
                        </div>
                        <span class="badge-paroki {{ $rb->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                            {{ $rb->status === 'published' ? 'Diterbitkan' : 'Arsip' }}
                        </span>
                    </li>
                @empty
                    <li style="color: var(--color-text-secondary); padding: 0.5rem 0;">Belum ada artikel berita.</li>
                @endforelse
            </ul>
        </div>
    @endif
</div>
@endsection
