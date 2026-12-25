@extends('layouts.dashboard')

@section('title', 'Data Master: 14 Lingkungan Paroki')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Data Master: 14 Lingkungan Paroki</h1>
        <p class="module-subtitle">
            Kelola informasi ketua lingkungan, kontak, dan wilayah 14 lingkungan Paroki Santo Paulus Wonosobo.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr)); gap: 1.25rem;">
    @foreach($lingkungans as $l)
        <div class="card-static">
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
        </div>
    @endforeach
</div>
@endsection
