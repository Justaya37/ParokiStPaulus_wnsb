@extends('layouts.dashboard')

@section('title', 'Data Master: Sejarah Paroki')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Data Master: Sejarah Paroki</h1>
        <p class="module-subtitle">
            Kelola peristiwa dan tonggak linimasa sejarah berdirinya Paroki Santo Paulus Wonosobo.
        </p>
    </div>
    <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahSejarah">
        <i class="fa-solid fa-plus"></i> Tambah Peristiwa Sejarah
    </button>
</div>

<!-- Tabel Linimasa Sejarah -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 120px;">Tahun</th>
                    <th>Judul Peristiwa</th>
                    <th>Uraian Deskripsi</th>
                    <th style="width: 80px;">Urutan</th>
                    <th style="text-align: right; width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sejarahs as $s)
                    <tr>
                        <td style="font-weight: 700; color: var(--color-accent);">{{ $s->tahun }}</td>
                        <td><strong style="color: var(--color-heading);">{{ $s->judul_peristiwa }}</strong></td>
                        <td style="font-size: 0.875rem;">{{ $s->deskripsi }}</td>
                        <td>{{ $s->urutan }}</td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <button type="button"
                                    class="btn-paroki btn-secondary btn-xs js-edit-modal-btn"
                                    data-modal-target="modalEditSejarah"
                                    data-form-id="formEditSejarah"
                                    data-action="{{ route('master.sejarah.update', $s->id) }}"
                                    data-payload="{{ json_encode([
                                        'tahun' => $s->tahun,
                                        'urutan' => $s->urutan ?? 0,
                                        'judul_peristiwa' => $s->judul_peristiwa,
                                        'deskripsi' => $s->deskripsi,
                                    ]) }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('master.sejarah.destroy', $s->id) }}" method="POST" data-confirm="Hapus peristiwa sejarah ini?" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada catatan linimasa sejarah yang ditambahkan. Klik "Tambah Peristiwa Sejarah".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Sejarah -->
<div id="modalTambahSejarah" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki modal-sm" role="dialog" aria-modal="true" aria-labelledby="titleTambahSejarah">
        <div class="modal-header-paroki">
            <h3 id="titleTambahSejarah" class="modal-title-paroki">Tambah Peristiwa Sejarah</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahSejarah" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('master.sejarah.store') }}" method="POST">
            @csrf
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="tahun">Tahun / Periode *</label>
                    <input type="text" name="tahun" id="tahun" class="form-control" required placeholder="Contoh: 1965">
                </div>
                <div class="form-group">
                    <label class="form-label" for="urutan">Nomor Urutan</label>
                    <input type="number" name="urutan" id="urutan" class="form-control" value="0">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="judul_peristiwa">Judul Peristiwa *</label>
                <input type="text" name="judul_peristiwa" id="judul_peristiwa" class="form-control" required placeholder="Contoh: Pemberkatan Gereja Joglo St. Paulus">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="deskripsi">Uraian Sejarah *</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required placeholder="Penjelasan peristiwa sejarah paroki..."></textarea>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahSejarah">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Sejarah</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Sejarah -->
<div id="modalEditSejarah" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki modal-sm" role="dialog" aria-modal="true" aria-labelledby="titleEditSejarah">
        <div class="modal-header-paroki">
            <h3 id="titleEditSejarah" class="modal-title-paroki">Edit Peristiwa Sejarah</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditSejarah" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditSejarah" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_sejarah_tahun">Tahun / Periode *</label>
                    <input type="text" name="tahun" id="edit_sejarah_tahun" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_sejarah_urutan">Nomor Urutan</label>
                    <input type="number" name="urutan" id="edit_sejarah_urutan" class="form-control" value="0">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_sejarah_judul_peristiwa">Judul Peristiwa *</label>
                <input type="text" name="judul_peristiwa" id="edit_sejarah_judul_peristiwa" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="edit_sejarah_deskripsi">Uraian Sejarah *</label>
                <textarea name="deskripsi" id="edit_sejarah_deskripsi" class="form-control" rows="4" required></textarea>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditSejarah">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
