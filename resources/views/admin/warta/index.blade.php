@extends('layouts.dashboard')

@section('title', 'Kelola Warta Paroki')

@php($canEditOperasional = auth()->user()->canManageOperasional())

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Warta Paroki Digital (PDF)</h1>
        <p class="module-subtitle">
            @if($canEditOperasional)
                Unggah dan kelola publikasi berkas digital Warta Paroki mingguan untuk umat.
            @else
                Pantauan dan arsip unduhan berkas digital Warta Paroki mingguan.
            @endif
        </p>
    </div>
    @if($canEditOperasional)
        <button type="button" class="btn-paroki btn-primary" data-modal-open="modalUnggahWarta">
            <i class="fa-solid fa-cloud-arrow-up"></i> Unggah Warta Paroki
        </button>
    @else
        <span class="badge-paroki badge-stasi" style="padding: 0.4rem 0.75rem;">
            <i class="fa-solid fa-eye"></i> Mode Pantauan (Read-Only)
        </span>
    @endif
</div>

<!-- Tabel Warta -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Judul Warta</th>
                    <th>Edisi</th>
                    <th>Tanggal Terbit</th>
                    <th>Ukuran File</th>
                    <th>Total Unduhan</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wartas as $w)
                    <tr>
                        <td>
                            <strong style="color: var(--color-heading);">{{ $w->judul }}</strong>
                            @if($w->deskripsi)
                                <div style="font-size: 0.775rem; color: var(--color-text-secondary);">{{ Str::limit($w->deskripsi, 60) }}</div>
                            @endif
                        </td>
                        <td><span class="badge-paroki badge-utama">{{ $w->edisi }}</span></td>
                        <td style="white-space: nowrap;">{{ $w->tanggal_terbit ? $w->tanggal_terbit->format('d/m/Y') : '-' }}</td>
                        <td>{{ $w->formatted_file_size }}</td>
                        <td>{{ number_format($w->download_count) }} kali</td>
                        <td>
                            @if($w->status === 'published')
                                <span class="badge-paroki badge-published">Diterbitkan</span>
                            @else
                                <span class="badge-paroki badge-draft">Arsip</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <a href="{{ route('public.warta.download', $w->id) }}" class="btn-paroki btn-secondary btn-xs" title="Unduh File">
                                    <i class="fa-solid fa-download"></i> Unduh
                                </a>
                                @if($canEditOperasional)
                                    <button type="button"
                                        class="btn-paroki btn-secondary btn-xs js-edit-modal-btn"
                                        data-modal-target="modalEditWarta"
                                        data-form-id="formEditWarta"
                                        data-action="{{ route('admin.warta.update', $w->id) }}"
                                        data-payload="{{ json_encode([
                                            'judul' => $w->judul,
                                            'edisi' => $w->edisi,
                                            'tanggal_terbit' => $w->tanggal_terbit ? $w->tanggal_terbit->format('Y-m-d') : '',
                                            'deskripsi' => $w->deskripsi ?? '',
                                            'status' => $w->status,
                                            'current_file' => $w->file_path ? basename($w->file_path) : '-',
                                        ]) }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.warta.destroy', $w->id) }}" method="POST" data-confirm="Hapus berkas warta paroki ini?" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada berkas warta paroki yang diunggah. Klik "Unggah Warta Paroki".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $wartas->links('vendor.pagination.paroki') }}
</div>

@if($canEditOperasional)
<!-- Modal Unggah Warta -->
<div id="modalUnggahWarta" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleUnggahWarta">
        <div class="modal-header-paroki">
            <h3 id="titleUnggahWarta" class="modal-title-paroki">Unggah Warta Paroki Baru</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalUnggahWarta" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('admin.warta.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label" for="judul">Judul Warta *</label>
                <input type="text" name="judul" id="judul" class="form-control" required placeholder="Contoh: Warta Paroki Santo Paulus Wonosobo">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edisi">Edisi / Minggu Liturgi *</label>
                    <input type="text" name="edisi" id="edisi" class="form-control" required placeholder="Contoh: Minggu Biasa XXXII - Th. B">
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_terbit">Tanggal Terbit *</label>
                    <input type="date" name="tanggal_terbit" id="tanggal_terbit" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="file_pdf">Pilih Berkas PDF Warta * (Maks 15 MB)</label>
                <input type="file" name="file_pdf" id="file_pdf" class="form-control" accept="application/pdf" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi Singkat / Catatan Edisi</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" placeholder="Rangkuman pengumuman utama edisi ini..."></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="status">Status Publikasi *</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="published">Langsung Terbitkan (Published)</option>
                    <option value="draft">Simpan Draft Terlebih Dahulu</option>
                </select>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalUnggahWarta">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Unggah &amp; Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Warta Paroki -->
<div id="modalEditWarta" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleEditWarta">
        <div class="modal-header-paroki">
            <h3 id="titleEditWarta" class="modal-title-paroki">Edit Warta Paroki</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditWarta" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditWarta" action="#" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label" for="edit_warta_judul">Judul Warta *</label>
                <input type="text" name="judul" id="edit_warta_judul" class="form-control" required>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_warta_edisi">Edisi / Minggu Liturgi *</label>
                    <input type="text" name="edisi" id="edit_warta_edisi" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_warta_tanggal_terbit">Tanggal Terbit *</label>
                    <input type="date" name="tanggal_terbit" id="edit_warta_tanggal_terbit" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_warta_file_pdf">Ganti Berkas PDF (Opsional, Maks 15 MB)</label>
                <input type="file" name="file_pdf" id="edit_warta_file_pdf" class="form-control" accept="application/pdf">
                <div style="font-size: 0.775rem; color: var(--color-text-secondary); margin-top: 0.35rem;">
                    Berkas saat ini: <strong data-edit-text="current_file">-</strong>. Kosongkan jika tetap memakai berkas lama.
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_warta_deskripsi">Deskripsi Singkat / Catatan Edisi</label>
                <textarea name="deskripsi" id="edit_warta_deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="edit_warta_status">Status Publikasi *</label>
                <select name="status" id="edit_warta_status" class="form-control" required>
                    <option value="published">Langsung Terbitkan (Published)</option>
                    <option value="draft">Simpan Draft / Arsip</option>
                </select>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditWarta">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
