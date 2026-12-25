@extends('layouts.public')

@section('title', 'Lingkungan & Stasi - Paroki Santo Paulus Wonosobo')

@section('content')
<!-- Header -->
<div class="public-page-header">
    <div class="container">
        <span class="public-header-badge">Wilayah Pastoral</span>
        <h1>14 Lingkungan &amp; 7 Stasi</h1>
        <p>
            Persekutuan paguyuban umat beriman basis di wilayah kota dan stasi-stasi pegunungan Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<div class="container section-py">
    <!-- Tab Controls (CSP-Safe External Handler) -->
    <div style="display: flex; gap: 0.75rem; margin-bottom: 2.5rem; justify-content: center; flex-wrap: wrap;" role="tablist">
        <button type="button" id="btnLingkunganTab" class="btn-paroki btn-primary" data-tab-group="wilayah" data-tab-target="tabLingkungan" role="tab" aria-selected="true">
            <i class="fa-solid fa-users"></i> 14 Lingkungan Paroki
        </button>
        <button type="button" id="btnStasiTab" class="btn-paroki btn-secondary" data-tab-group="wilayah" data-tab-target="tabStasi" role="tab" aria-selected="false">
            <i class="fa-solid fa-church"></i> 7 Stasi Paroki
        </button>
    </div>

    <!-- Section 14 Lingkungan -->
    <div id="tabLingkungan" data-tab-panel="wilayah">
        <div style="text-align: center; max-width: 650px; margin: 0 auto 2.25rem auto;">
            <h2 style="font-size: 1.85rem;">14 Lingkungan Umat Basis</h2>
            <p style="color: var(--color-text-secondary);">Paguyuban keluarga kristiani yang tersebar di wilayah pastoral Wonosobo.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 1.5rem;">
            @foreach($lingkungans as $ling)
                <div class="card-paroki">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <span class="badge-paroki badge-utama">{{ $ling->nomor_lingkungan }}</span>
                        <span style="font-size: 0.8rem; color: var(--color-text-secondary);"><i class="fa-solid fa-map-pin"></i> {{ $ling->wilayah ?? 'Wonosobo' }}</span>
                    </div>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.35rem; color: var(--color-heading);">{{ $ling->nama_lingkungan }}</h3>
                    <div style="font-size: 0.85rem; font-weight: 600; color: var(--color-accent); margin-bottom: 0.75rem;">
                        Pelindung: {{ $ling->nama_pelindung }}
                    </div>
                    <div style="font-size: 0.875rem; color: var(--color-text-secondary); line-height: 1.6; border-top: 1px solid var(--color-border); padding-top: 0.75rem;">
                        @if($ling->ketua_lingkungan)
                            <div><strong>Ketua:</strong> {{ $ling->ketua_lingkungan }}</div>
                        @endif
                        @if($ling->kontak)
                            <div><strong>Kontak:</strong> {{ $ling->kontak }}</div>
                        @endif
                        @if($ling->keterangan)
                            <div style="margin-top: 0.25rem;">{{ $ling->keterangan }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Section 7 Stasi -->
    <div id="tabStasi" data-tab-panel="wilayah" style="display: none;">
        <div style="text-align: center; max-width: 650px; margin: 0 auto 2.25rem auto;">
            <h2 style="font-size: 1.85rem;">7 Stasi Wilayah Luar</h2>
            <p style="color: var(--color-text-secondary);">Gereja dan kapel stasi di luar pusat paroki yang tetap bersatu dalam perayaan iman.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: 1.5rem;">
            @foreach($stasis as $st)
                <div class="card-paroki" style="border-top: 3px solid var(--color-primary);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <span class="badge-paroki badge-stasi">Stasi Paroki</span>
                        @if($st->jarak_dari_pusat_km)
                            <span style="font-size: 0.8rem; color: var(--color-text-secondary);"><i class="fa-solid fa-route"></i> {{ $st->jarak_dari_pusat_km }} km dari Paroki</span>
                        @endif
                    </div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.35rem; color: var(--color-heading);">{{ $st->nama_stasi }}</h3>
                    <div style="font-size: 0.875rem; font-weight: 600; color: var(--color-accent); margin-bottom: 0.75rem;">
                        Pelindung: {{ $st->nama_pelindung }}
                    </div>
                    <div style="font-size: 0.9rem; color: var(--color-text-primary); line-height: 1.7; border-top: 1px solid var(--color-border); padding-top: 0.75rem;">
                        <div><i class="fa-solid fa-location-dot" style="color: var(--color-accent); margin-right: 0.35rem;"></i> {{ $st->lokasi_desa_kecamatan }}</div>
                        @if($st->kapasitas_umat)
                            <div><i class="fa-solid fa-users" style="color: var(--color-accent); margin-right: 0.35rem;"></i> Daya Tampung: &plusmn; {{ $st->kapasitas_umat }} Umat</div>
                        @endif
                        @if($st->ketua_stasi)
                            <div><i class="fa-solid fa-user" style="color: var(--color-accent); margin-right: 0.35rem;"></i> Ketua Stasi: {{ $st->ketua_stasi }}</div>
                        @endif
                    </div>
                    <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px dashed var(--color-border);">
                        <a href="{{ route('public.jadwal', ['stasi_id' => $st->id]) }}" class="btn-paroki btn-secondary btn-sm" style="width: 100%;">
                            <i class="fa-solid fa-calendar-check"></i> Cek Jadwal Misa Stasi Ini
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
