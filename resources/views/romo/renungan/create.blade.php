@extends('layouts.dashboard')

@section('title', 'Tulis Renungan Gembala Baru')

@section('content')
<div class="module-header">
    <div>
        <a href="{{ route('romo.renungan.index') }}" style="color: var(--color-link); font-size: 0.875rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.4rem; margin-bottom: 0.5rem;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Renungan
        </a>
        <h1 class="module-title">Tulis Sapaan Gembala Baru</h1>
    </div>
</div>

<div class="card-static" style="max-width: 860px; padding: 2rem;">
    <form action="{{ route('romo.renungan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label" for="judul">Judul Renungan *</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required placeholder="Contoh: Berakar dan Berbuah di Dalam Kristus">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label class="form-label" for="ayat_bacaan">Ayat / Perikop Kitab Suci</label>
                <input type="text" name="ayat_bacaan" id="ayat_bacaan" class="form-control" value="{{ old('ayat_bacaan') }}" placeholder="Contoh: Mat 5:1-12 atau Yoh 15:1-8">
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal_renungan">Tanggal Liturgi Renungan *</label>
                <input type="date" name="tanggal_renungan" id="tanggal_renungan" class="form-control" value="{{ old('tanggal_renungan', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="isi">Isi Lengkap Renungan *</label>
            <textarea name="isi" id="isi" class="form-control" rows="12" required placeholder="Tuliskan refleksi iman, katekese, atau sapaan pastoral Romo...">{{ old('isi') }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="status">Pilihan Publikasi *</label>
            <select name="status" id="status" class="form-control" required>
                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan sebagai Arsip / Draft</option>
                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Langsung Diterbitkan (Published)</option>
            </select>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--color-border);">
            <a href="{{ route('romo.renungan.index') }}" class="btn-paroki btn-secondary">Batal</a>
            <button type="submit" class="btn-paroki btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Naskah Renungan
            </button>
        </div>
    </form>
</div>
@endsection
