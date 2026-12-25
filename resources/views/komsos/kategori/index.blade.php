@extends('layouts.dashboard')

@section('title', 'Kategori Berita')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Kategori Berita Paroki</h1>
        <p class="module-subtitle">
            Kelola taksonomi pengelompokan artikel warta dan kegiatan.
        </p>
    </div>
    <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahKategori">
        <i class="fa-solid fa-plus"></i> Tambah Kategori
    </button>
</div>

<!-- Tabel Kategori -->
<div class="card-static" style="padding: 0; overflow: hidden; max-width: 860px;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug URL</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Berita</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                    <tr>
                        <td><strong style="color: var(--color-heading);">{{ $k->nama_kategori }}</strong></td>
                        <td><code class="code-inline-paroki">{{ $k->slug }}</code></td>
                        <td>{{ $k->deskripsi ?? '-' }}</td>
                        <td><span class="badge-paroki badge-stasi">{{ $k->beritas_count }} Artikel</span></td>
                        <td style="text-align: right;">
                            <form action="{{ route('komsos.kategori.destroy', $k->id) }}" method="POST" data-confirm="Hapus kategori '{{ $k->nama_kategori }}'?" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: var(--color-text-secondary);">
                            Belum ada kategori yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="modalTambahKategori" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki modal-sm" role="dialog" aria-modal="true" aria-labelledby="titleTambahKategori">
        <div class="modal-header-paroki">
            <h3 id="titleTambahKategori" class="modal-title-paroki">Tambah Kategori Berita</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahKategori" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('komsos.kategori.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama_kategori">Nama Kategori *</label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required placeholder="Contoh: Liputan OMK">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="deskripsi">Deskripsi Singkat</label>
                <input type="text" name="deskripsi" id="deskripsi" class="form-control" placeholder="Penjelasan lingkup artikel...">
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahKategori">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
