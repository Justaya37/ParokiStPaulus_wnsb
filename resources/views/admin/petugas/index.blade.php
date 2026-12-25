@extends('layouts.dashboard')

@section('title', 'Kelola Petugas Liturgi')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Petugas Pelayanan Liturgi</h1>
        <p class="module-subtitle">
            Atur penugasan lektor, pemazmur, misdinar, organis, koor, dan prodiakon untuk jadwal misa.
        </p>
    </div>
    <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahPetugas">
        <i class="fa-solid fa-plus"></i> Tambah Penugasan
    </button>
</div>

<!-- Tabel Penugasan -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Sesi Perayaan Ekaristi</th>
                    <th>Peran Liturgi</th>
                    <th>Nama Petugas / Tim</th>
                    <th>Kelompok Lingkungan</th>
                    <th>Kontak</th>
                    <th>Catatan</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $p)
                    <tr>
                        <td>
                            <strong style="color: var(--color-heading);">{{ $p->jadwalEkaristi->nama_perayaan ?? '-' }}</strong>
                            <div style="font-size: 0.775rem; color: var(--color-text-secondary);">
                                {{ $p->jadwalEkaristi->stasi ? $p->jadwalEkaristi->stasi->nama_stasi : 'Gereja Utama' }}
                                &bull; {{ $p->jadwalEkaristi->hari ?? '' }} ({{ date('H:i', strtotime($p->jadwalEkaristi->waktu_mulai ?? '00:00')) }} WIB)
                            </div>
                        </td>
                        <td>
                            <span class="badge-paroki badge-stasi">{{ $p->peran->nama_peran ?? '-' }}</span>
                        </td>
                        <td style="font-weight: 600;">{{ $p->nama_petugas }}</td>
                        <td>{{ $p->lingkungan->nama_lingkungan ?? '-' }}</td>
                        <td>{{ $p->kontak ?? '-' }}</td>
                        <td>{{ $p->catatan ?? '-' }}</td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <button type="button"
                                    class="btn-paroki btn-secondary btn-xs js-edit-modal-btn"
                                    data-modal-target="modalEditPetugas"
                                    data-form-id="formEditPetugas"
                                    data-action="{{ route('admin.petugas.update', $p->id) }}"
                                    data-payload="{{ json_encode([
                                        'jadwal_ekaristi_id' => (string) $p->jadwal_ekaristi_id,
                                        'liturgi_peran_id' => (string) $p->liturgi_peran_id,
                                        'lingkungan_id' => $p->lingkungan_id ? (string) $p->lingkungan_id : '',
                                        'nama_petugas' => $p->nama_petugas,
                                        'kontak' => $p->kontak ?? '',
                                        'catatan' => $p->catatan ?? '',
                                    ]) }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.petugas.destroy', $p->id) }}" method="POST" data-confirm="Hapus penugasan petugas ini?" style="display: inline-block;">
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
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada penugasan petugas liturgi yang dicatat. Silakan klik "Tambah Penugasan".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $petugas->links('vendor.pagination.paroki') }}
</div>

<!-- Modal Tambah Petugas -->
<div id="modalTambahPetugas" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleTambahPetugas">
        <div class="modal-header-paroki">
            <h3 id="titleTambahPetugas" class="modal-title-paroki">Tambah Penugasan Liturgi</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahPetugas" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="jadwal_ekaristi_id">Pilih Sesi Misa *</label>
                <select name="jadwal_ekaristi_id" id="jadwal_ekaristi_id" class="form-control" required>
                    <option value="">-- Pilih Sesi Perayaan Ekaristi --</option>
                    @foreach($jadwals as $jw)
                        <option value="{{ $jw->id }}">
                            {{ $jw->nama_perayaan }} &bull; {{ $jw->stasi ? $jw->stasi->nama_stasi : 'Gereja Utama' }} ({{ $jw->hari ?? $jw->tanggal?->format('d/m') }} {{ date('H:i', strtotime($jw->waktu_mulai)) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="liturgi_peran_id">Peran Pelayanan Liturgi *</label>
                    <select name="liturgi_peran_id" id="liturgi_peran_id" class="form-control" required>
                        <option value="">-- Pilih Jenis Tugas --</option>
                        @foreach($perans as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->nama_peran }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="lingkungan_id">Asal Lingkungan</label>
                    <select name="lingkungan_id" id="lingkungan_id" class="form-control">
                        <option value="">-- Tidak Terikat Lingkungan --</option>
                        @foreach($lingkungans as $l)
                            <option value="{{ $l->id }}">{{ $l->nomor_lingkungan }} - {{ $l->nama_lingkungan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="nama_petugas">Nama Petugas / Tim Koor *</label>
                <input type="text" name="nama_petugas" id="nama_petugas" class="form-control" required placeholder="Contoh: Koor Lingkungan St. Ignatius / Bpk. Markus">
            </div>

            <div class="form-grid-2">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="kontak">Kontak Narahubung</label>
                    <input type="text" name="kontak" id="kontak" class="form-control" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="catatan">Catatan / Seragam</label>
                    <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Contoh: Seragam Batik">
                </div>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahPetugas">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Penugasan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Petugas -->
<div id="modalEditPetugas" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleEditPetugas">
        <div class="modal-header-paroki">
            <h3 id="titleEditPetugas" class="modal-title-paroki">Edit Penugasan Liturgi</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditPetugas" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditPetugas" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label" for="edit_petugas_jadwal_ekaristi_id">Pilih Sesi Misa *</label>
                <select name="jadwal_ekaristi_id" id="edit_petugas_jadwal_ekaristi_id" class="form-control" required>
                    <option value="">-- Pilih Sesi Perayaan Ekaristi --</option>
                    @foreach($jadwals as $jw)
                        <option value="{{ $jw->id }}">
                            {{ $jw->nama_perayaan }} &bull; {{ $jw->stasi ? $jw->stasi->nama_stasi : 'Gereja Utama' }} ({{ $jw->hari ?? $jw->tanggal?->format('d/m') }} {{ date('H:i', strtotime($jw->waktu_mulai)) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_petugas_liturgi_peran_id">Peran Pelayanan Liturgi *</label>
                    <select name="liturgi_peran_id" id="edit_petugas_liturgi_peran_id" class="form-control" required>
                        <option value="">-- Pilih Jenis Tugas --</option>
                        @foreach($perans as $pr)
                            <option value="{{ $pr->id }}">{{ $pr->nama_peran }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_petugas_lingkungan_id">Asal Lingkungan</label>
                    <select name="lingkungan_id" id="edit_petugas_lingkungan_id" class="form-control">
                        <option value="">-- Tidak Terikat Lingkungan --</option>
                        @foreach($lingkungans as $l)
                            <option value="{{ $l->id }}">{{ $l->nomor_lingkungan }} - {{ $l->nama_lingkungan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_petugas_nama_petugas">Nama Petugas / Tim Koor *</label>
                <input type="text" name="nama_petugas" id="edit_petugas_nama_petugas" class="form-control" required>
            </div>

            <div class="form-grid-2">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="edit_petugas_kontak">Kontak Narahubung</label>
                    <input type="text" name="kontak" id="edit_petugas_kontak" class="form-control">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="edit_petugas_catatan">Catatan / Seragam</label>
                    <input type="text" name="catatan" id="edit_petugas_catatan" class="form-control">
                </div>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditPetugas">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
