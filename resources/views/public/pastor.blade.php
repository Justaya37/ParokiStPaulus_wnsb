@extends('layouts.public')

@section('title', 'Daftar Pastor Paroki - Paroki Santo Paulus Wonosobo')

@section('content')
<!-- Header -->
<div class="public-page-header">
    <div class="container">
        <span class="public-header-badge">Pelayan Altar</span>
        <h1>Daftar Pastor Paroki</h1>
        <p>
            Para gembala yang melayani dan pernah berkarya menggembalakan kawanan domba Kristus di Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<div class="container section-py">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: 1.75rem;">
        @forelse($pastors as $p)
            <div class="card-paroki" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <div style="display: flex; gap: 1.15rem; align-items: flex-start; margin-bottom: 1.25rem;">
                        <div style="width: 64px; height: 64px; border-radius: var(--radius-lg); background-color: var(--color-surface-subtle); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; color: var(--color-accent); border: 1px solid var(--color-border); flex-shrink: 0;">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            @if($p->isMasihMenjabat())
                                <span class="badge-paroki badge-blush" style="margin-bottom: 0.4rem;">
                                    <i class="fa-solid fa-circle-check" style="font-size: 0.7rem;"></i>
                                    Masa Pelayanan: {{ $p->periode_pelayanan }}
                                </span>
                            @else
                                <span class="badge-paroki badge-neutral" style="margin-bottom: 0.4rem;">
                                    Masa Pelayanan: {{ $p->periode_pelayanan }}
                                </span>
                            @endif
                            <h3 style="font-size: 1.25rem; margin: 0; color: var(--color-heading);">{{ $p->nama_lengkap }}</h3>
                            <div style="font-size: 0.85rem; color: var(--color-text-secondary); margin-top: 0.2rem;">
                                {{ $p->gelar_sebutan ?? 'Romo' }}
                            </div>
                        </div>
                    </div>

                    @if($p->keterangan)
                        <p style="font-size: 0.9rem; color: var(--color-text-secondary); line-height: 1.6; margin-bottom: 1.25rem;">
                            {{ $p->keterangan }}
                        </p>
                    @endif

                    <!-- Riwayat Periode Penugasan -->
                    <div style="border-top: 1px solid var(--color-border); padding-top: 1rem;">
                        <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--color-text-secondary); letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                            Riwayat Periode Pelayanan:
                        </div>
                        <ul style="list-style: none; font-size: 0.875rem; line-height: 1.8;">
                            @forelse($p->pelayanans as $pel)
                                <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--color-border); padding: 0.25rem 0;">
                                    <span style="font-weight: 600; color: var(--color-heading);">{{ $pel->jabatan }}</span>
                                    <span style="color: var(--color-text-secondary);">
                                        {{ $pel->tahun_mulai }} &ndash; {{ $pel->tahun_selesai ?? 'Sekarang' }}
                                    </span>
                                </li>
                            @empty
                                <li style="color: var(--color-text-secondary); font-style: italic;">Riwayat masa bakti sedang diverifikasi sekretariat.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @empty
            <div class="card-surface" style="grid-column: 1/-1; padding: 2.5rem; text-align: center;">
                <p style="color: var(--color-text-secondary); margin: 0;">Data pastor paroki sedang disiapkan oleh sekretariat.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
