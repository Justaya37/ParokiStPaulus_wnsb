@extends('layouts.dashboard')

@section('title', 'Kelola Agenda Kegiatan')

@php($canEditOperasional = auth()->user()->canManageOperasional())

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Agenda Kegiatan Pastoral</h1>
        <p class="module-subtitle">
            Kalender acara retret, rapat dewan pastoral, perayaan sakramental, dan kegiatan umum paroki.
        </p>
    </div>
    @if($canEditOperasional)
        <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahAgenda">
            <i class="fa-solid fa-plus"></i> Tambah Agenda
        </button>
    @else
        <span class="badge-paroki badge-stasi" style="padding: 0.4rem 0.75rem;">
            <i class="fa-solid fa-eye"></i> Mode Pantauan (Read-Only)
        </span>
    @endif
</div>

<!-- Tabel Agenda -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Kategori</th>
                    <th>Tanggal Pelaksanaan</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Penyelenggara</th>
                    <th>Status</th>
                    @if($canEditOperasional)
                        <th style="text-align: right;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($agendas as $ag)
                    <tr>
                        <td><strong style="color: var(--color-heading);">{{ $ag->nama_kegiatan }}</strong></td>
                        <td><span class="badge-paroki badge-stasi">{{ $ag->kategori_kegiatan }}</span></td>
                        <td style="white-space: nowrap;">
                            {{ $ag->tanggal_mulai ? $ag->tanggal_mulai->format('d/m/Y') : '-' }}
                            @if($ag->tanggal_selesai && $ag->tanggal_selesai != $ag->tanggal_mulai)
                                &ndash; {{ $ag->tanggal_selesai->format('d/m/Y') }}
                            @endif
                        </td>
                        <td style="white-space: nowrap;">{{ $ag->waktu_mulai ? date('H:i', strtotime($ag->waktu_mulai)) . ' WIB' : '-' }}</td>
                        <td>{{ $ag->lokasi }}</td>
                        <td>{{ $ag->penyelenggara }}</td>
                        <td>
                            @if($ag->is_aktif)
                                <span class="badge-paroki badge-published">Aktif</span>
                            @else
                                <span class="badge-paroki badge-neutral">Non-Aktif</span>
                            @endif
                        </td>
                        @if($canEditOperasional)
                            <td style="text-align: right;">
                                <div class="table-actions-cell">
                                    <button type="button"
                                        class="btn-paroki btn-secondary btn-xs js-edit-modal-btn"
                                        data-modal-target="modalEditAgenda"
                                        data-form-id="formEditAgenda"
                                        data-action="{{ route('admin.agenda.update', $ag->id) }}"
                                        data-payload="{{ json_encode([
                                            'nama_kegiatan' => $ag->nama_kegiatan,
                                            'kategori_kegiatan' => $ag->kategori_kegiatan,
                                            'penyelenggara' => $ag->penyelenggara,
                                            'tanggal_mulai' => $ag->tanggal_mulai ? $ag->tanggal_mulai->format('Y-m-d') : '',
                                            'tanggal_selesai' => $ag->tanggal_selesai ? $ag->tanggal_selesai->format('Y-m-d') : '',
                                            'waktu_mulai' => $ag->waktu_mulai ? date('H:i', strtotime($ag->waktu_mulai)) : '',
                                            'lokasi' => $ag->lokasi,
                                            'deskripsi' => $ag->deskripsi,
                                            'kontak_person' => $ag->kontak_person ?? '',
                                            'is_aktif' => (bool) $ag->is_aktif,
                                        ]) }}">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.agenda.destroy', $ag->id) }}" method="POST" data-confirm="Hapus agenda ini?" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $canEditOperasional ? 8 : 7 }}" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada agenda kegiatan yang dicatat. Klik "Tambah Agenda" untuk membuat baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $agendas->links('vendor.pagination.paroki') }}
</div>

@if($canEditOperasional)
<!-- Modal Tambah Agenda -->
<div id="modalTambahAgenda" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleTambahAgenda">
        <div class="modal-header-paroki">
            <h3 id="titleTambahAgenda" class="modal-title-paroki">Tambah Agenda Kegiatan</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahAgenda" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('admin.agenda.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama_kegiatan">Nama Kegiatan *</label>
                <input type="text" name="nama_kegiatan" id="nama_kegiatan" class="form-control" required placeholder="Contoh: Rekoleksi Adven Dewan Paroki">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="kategori_kegiatan">Kategori *</label>
                    <input type="text" name="kategori_kegiatan" id="kategori_kegiatan" class="form-control" value="Pastoral" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="penyelenggara">Penyelenggara *</label>
                    <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" required placeholder="Contoh: Panitia Natal / OMK">
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal_mulai">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="tanggal_selesai">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="waktu_mulai">Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="lokasi">Lokasi Kegiatan *</label>
                    <input type="text" name="lokasi" id="lokasi" class="form-control" required placeholder="Contoh: Gedung Pertemuan Paroki">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="deskripsi">Deskripsi Lengkap *</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required placeholder="Uraian agenda kegiatan..."></textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="kontak_person">Narahubung (Kontak Person)</label>
                <input type="text" name="kontak_person" id="kontak_person" class="form-control" placeholder="08xxxxxxxxxx">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_aktif" value="1" checked>
                    <span style="font-size: 0.875rem; font-weight: 600;">Aktifkan Publikasi Agenda</span>
                </label>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahAgenda">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Agenda</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Agenda -->
<div id="modalEditAgenda" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleEditAgenda">
        <div class="modal-header-paroki">
            <h3 id="titleEditAgenda" class="modal-title-paroki">Edit Agenda Kegiatan</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditAgenda" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditAgenda" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label" for="edit_agenda_nama_kegiatan">Nama Kegiatan *</label>
                <input type="text" name="nama_kegiatan" id="edit_agenda_nama_kegiatan" class="form-control" required>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_agenda_kategori_kegiatan">Kategori *</label>
                    <input type="text" name="kategori_kegiatan" id="edit_agenda_kategori_kegiatan" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_agenda_penyelenggara">Penyelenggara *</label>
                    <input type="text" name="penyelenggara" id="edit_agenda_penyelenggara" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_agenda_tanggal_mulai">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" id="edit_agenda_tanggal_mulai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_agenda_tanggal_selesai">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="tanggal_selesai" id="edit_agenda_tanggal_selesai" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_agenda_waktu_mulai">Waktu Mulai</label>
                    <input type="time" name="waktu_mulai" id="edit_agenda_waktu_mulai" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_agenda_lokasi">Lokasi Kegiatan *</label>
                    <input type="text" name="lokasi" id="edit_agenda_lokasi" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_agenda_deskripsi">Deskripsi Lengkap *</label>
                <textarea name="deskripsi" id="edit_agenda_deskripsi" class="form-control" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_agenda_kontak_person">Narahubung (Kontak Person)</label>
                <input type="text" name="kontak_person" id="edit_agenda_kontak_person" class="form-control">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_aktif" value="1">
                    <span style="font-size: 0.875rem; font-weight: 600;">Aktifkan Publikasi Agenda</span>
                </label>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditAgenda">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
