@extends('layouts.dashboard')

@section('title', 'Data Master: 7 Stasi Paroki')

@php($canEditOperasional = auth()->user()->canManageOperasional())

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Data Master: 7 Stasi Paroki</h1>
        <p class="module-subtitle">
            @if($canEditOperasional)
                Kelola informasi gereja stasi, lokasi desa/kecamatan, jarak tempuh, dan kapasitas umat 7 Stasi Paroki.
            @else
                Pantauan data 7 stasi paroki, pelindung, lokasi, dan kapasitas umat.
            @endif
        </p>
    </div>
    @unless($canEditOperasional)
        <span class="badge-paroki badge-stasi" style="padding: 0.4rem 0.75rem;">
            <i class="fa-solid fa-eye"></i> Mode Pantauan (Read-Only)
        </span>
    @endunless
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)); gap: 1.25rem;">
    @foreach($stasis as $s)
        <div class="card-static">
            @if($canEditOperasional)
                <form action="{{ route('master.stasi.update', $s->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="badge-paroki badge-stasi" style="font-size: 0.825rem;">Stasi Paroki</span>
                        <button type="submit" class="btn-paroki btn-secondary btn-xs">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan
                        </button>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Stasi *</label>
                        <input type="text" name="nama_stasi" class="form-control" value="{{ $s->nama_stasi }}" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Pelindung *</label>
                            <input type="text" name="nama_pelindung" class="form-control" value="{{ $s->nama_pelindung }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Jarak dari Paroki (km)</label>
                            <input type="number" step="0.1" name="jarak_dari_pusat_km" class="form-control" value="{{ $s->jarak_dari_pusat_km }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Lokasi Desa &amp; Kecamatan *</label>
                        <input type="text" name="lokasi_desa_kecamatan" class="form-control" value="{{ $s->lokasi_desa_kecamatan }}" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Nama Ketua Stasi</label>
                            <input type="text" name="ketua_stasi" class="form-control" value="{{ $s->ketua_stasi }}">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Kapasitas Umat</label>
                            <input type="number" name="kapasitas_umat" class="form-control" value="{{ $s->kapasitas_umat }}">
                        </div>
                    </div>
                </form>
            @else
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; gap: 0.5rem;">
                    <span class="badge-paroki badge-stasi" style="font-size: 0.825rem;">Stasi Paroki</span>
                    @if($s->jarak_dari_pusat_km)
                        <span style="font-size: 0.8rem; color: var(--color-text-secondary);">{{ $s->jarak_dari_pusat_km }} km dari Paroki</span>
                    @endif
                </div>
                <h3 style="font-size: 1.125rem; margin-bottom: 0.25rem;">{{ $s->nama_stasi }}</h3>
                <div style="font-size: 0.85rem; font-weight: 600; color: var(--color-accent); margin-bottom: 0.75rem;">
                    Pelindung: {{ $s->nama_pelindung }}
                </div>
                <div style="font-size: 0.875rem; color: var(--color-text-secondary); line-height: 1.65; border-top: 1px solid var(--color-border); padding-top: 0.75rem;">
                    <div><strong>Lokasi:</strong> {{ $s->lokasi_desa_kecamatan }}</div>
                    <div><strong>Ketua Stasi:</strong> {{ $s->ketua_stasi ?: '-' }}</div>
                    <div><strong>Kapasitas Umat:</strong> {{ $s->kapasitas_umat ? $s->kapasitas_umat . ' umat' : '-' }}</div>
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
