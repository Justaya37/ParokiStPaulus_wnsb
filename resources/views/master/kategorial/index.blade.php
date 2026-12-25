@extends('layouts.dashboard')

@section('title', 'Data Master: Organisasi Kategorial')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Data Master: Organisasi Kategorial</h1>
        <p class="module-subtitle">
            Kelola profil 7 kelompok kategorial resmi: OMK, WKRI, PWK Santa Monika, Legio Mariae, PDPKK, CFM, dan ME.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: 1.25rem;">
    @foreach($kategorials as $k)
        <div class="card-static">
            <form action="{{ route('master.kategorial.update', $k->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <span class="badge-paroki badge-utama" style="font-size: 0.825rem;">{{ $k->kode_organisasi }}</span>
                    <button type="submit" class="btn-paroki btn-secondary btn-xs">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap Organisasi *</label>
                    <input type="text" name="nama_organisasi" class="form-control" value="{{ $k->nama_organisasi }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Pelayanan *</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required>{{ $k->deskripsi }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Visi &amp; Misi Kategorial</label>
                    <textarea name="visi_misi" class="form-control" rows="2">{{ $k->visi_misi }}</textarea>
                </div>

                <div class="form-grid-2">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Ketua / Koordinator</label>
                        <input type="text" name="ketua" class="form-control" value="{{ $k->ketua }}">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Kontak / Narahubung</label>
                        <input type="text" name="kontak" class="form-control" value="{{ $k->kontak }}">
                    </div>
                </div>
            </form>
        </div>
    @endforeach
</div>
@endsection
