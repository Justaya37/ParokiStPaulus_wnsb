@extends('layouts.dashboard')

@section('title', 'Data Master: 14 Lingkungan Paroki')

@php($canEditOperasional = auth()->user()->canManageOperasional())

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Data Master: 14 Lingkungan Paroki</h1>
        <p class="module-subtitle">
            @if($canEditOperasional)
                Kelola informasi ketua lingkungan, kontak, dan wilayah 14 lingkungan Paroki Santo Paulus Wonosobo.
            @else
                Pantauan data 14 lingkungan, pelindung, ketua, dan wilayah Paroki Santo Paulus Wonosobo.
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
    @foreach($lingkungans as $l)
        <div class="card-static">
            @if($canEditOperasional)
                <form action="{{ route('master.lingkungan.update', $l->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span class="badge-paroki badge-utama" style="font-size: 0.825rem;">{{ $l->nomor_lingkungan }}</span>
                        <button type="submit" class="btn-paroki btn-secondary btn-xs">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan
                        </button>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nama Lingkungan *</label>
                        <input type="text" name="nama_lingkungan" class="form-control" value="{{ $l->nama_lingkungan }}" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Pelindung *</label>
                            <input type="text" name="nama_pelindung" class="form-control" value="{{ $l->nama_pelindung }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Wilayah Pastoral</label>
                            <input type="text" name="wilayah" class="form-control" value="{{ $l->wilayah }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ketua Lingkungan</label>
                            <input type="text" name="ketua_lingkungan" class="form-control" value="{{ $l->ketua_lingkungan }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kontak / WhatsApp</label>
                            <input type="text" name="kontak" class="form-control" value="{{ $l->kontak }}">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Cakupan Wilayah / Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ $l->keterangan }}">
                    </div>
                </form>
            @else
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; gap: 0.5rem;">
                    <span class="badge-paroki badge-utama" style="font-size: 0.825rem;">{{ $l->nomor_lingkungan }}</span>
                    <span style="font-size: 0.8rem; color: var(--color-text-secondary);">{{ $l->wilayah ?? 'Wonosobo' }}</span>
                </div>
                <h3 style="font-size: 1.125rem; margin-bottom: 0.25rem;">{{ $l->nama_lingkungan }}</h3>
                <div style="font-size: 0.85rem; font-weight: 600; color: var(--color-accent); margin-bottom: 0.75rem;">
                    Pelindung: {{ $l->nama_pelindung }}
                </div>
                <div style="font-size: 0.875rem; color: var(--color-text-secondary); line-height: 1.65; border-top: 1px solid var(--color-border); padding-top: 0.75rem;">
                    <div><strong>Ketua Lingkungan:</strong> {{ $l->ketua_lingkungan ?: '-' }}</div>
                    <div><strong>Kontak / WA:</strong> {{ $l->kontak ?: '-' }}</div>
                    @if($l->keterangan)
                        <div style="margin-top: 0.25rem;"><strong>Cakupan Wilayah:</strong> {{ $l->keterangan }}</div>
                    @endif
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
