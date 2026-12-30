@extends('layouts.dashboard')

@section('title', 'Data Master: Pastor Paroki')

@php
    $currentYear = (int) date('Y');
    $years = range($currentYear, 1930);
@endphp

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Data Master: Pastor Paroki</h1>
        <p class="module-subtitle">
            Kelola data imam/pastor beserta rentang tahun masa pelayanan dan riwayat jabatan di Paroki Santo Paulus Wonosobo.
        </p>
    </div>
    <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahPastor">
        <i class="fa-solid fa-user-plus"></i> Tambah Data Pastor
    </button>
</div>

<!-- Tabel Daftar Pastor -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th style="width: 26%;">Nama Pastor &amp; Gelar</th>
                    <th style="width: 22%;">Masa Pelayanan</th>
                    <th style="width: 40%;">Riwayat Periode Jabatan (Opsional)</th>
                    <th style="width: 12%; text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pastors as $p)
                    <tr>
                        <td>
                            <strong style="color: var(--color-heading); font-size: 0.95rem;">{{ $p->nama_lengkap }}</strong>
                            <div style="font-size: 0.8rem; color: var(--color-text-secondary); margin-top: 0.15rem;">
                                Gelar: {{ $p->gelar_sebutan ?? 'Romo' }}
                            </div>
                            @if($p->keterangan)
                                <div style="font-size: 0.775rem; color: var(--color-text-secondary); margin-top: 0.35rem; line-height: 1.45;">
                                    {{ Str::limit($p->keterangan, 90) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($p->isMasihMenjabat())
                                <div style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap;">
                                    <span style="font-weight: 700; color: var(--color-heading); white-space: nowrap;">
                                        {{ $p->periode_pelayanan }}
                                    </span>
                                    <span class="badge-paroki badge-aktif">
                                        <i class="fa-solid fa-circle-check" style="font-size: 0.68rem;"></i> Aktif
                                    </span>
                                </div>
                            @else
                                <span class="badge-paroki badge-neutral">
                                    {{ $p->periode_pelayanan }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($p->pelayanans->isNotEmpty())
                                <ul style="list-style: none; padding: 0; margin: 0 0 0.7rem 0; font-size: 0.825rem; line-height: 1.6;">
                                    @foreach($p->pelayanans as $pel)
                                        <li style="display: flex; justify-content: space-between; gap: 0.5rem; border-bottom: 1px dashed var(--color-border); padding: 0.2rem 0;">
                                            <strong style="color: var(--color-heading);">{{ $pel->jabatan }}</strong>
                                            <span style="color: var(--color-text-secondary); white-space: nowrap;">{{ $pel->tahun_mulai }} &ndash; {{ $pel->tahun_selesai ?? 'Sekarang' }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div style="font-size: 0.8rem; color: var(--color-text-secondary); font-style: italic; margin-bottom: 0.55rem;">
                                    Belum ada riwayat jabatan spesifik.
                                </div>
                            @endif

                            <div style="font-size: 0.725rem; color: var(--color-text-secondary); margin-bottom: 0.35rem;">
                                Tambah Riwayat Periode Jabatan (Opsional):
                            </div>
                            <form action="{{ route('master.pastor.pelayanan.store', $p->id) }}" method="POST" style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 0.4rem; align-items: center;">
                                @csrf
                                <input type="text" name="jabatan" class="form-control" style="font-size: 0.78rem; padding: 0.35rem 0.55rem;" placeholder="Jabatan (cth: Pastor Kepala)" required>
                                <input type="number" name="tahun_mulai" class="form-control" style="font-size: 0.78rem; padding: 0.35rem 0.55rem;" placeholder="Mulai" min="1930" max="{{ $currentYear }}" required>
                                <input type="number" name="tahun_selesai" class="form-control" style="font-size: 0.78rem; padding: 0.35rem 0.55rem;" placeholder="Selesai" min="1930" max="{{ $currentYear }}">
                                <button type="submit" class="btn-paroki btn-secondary btn-xs" title="Tambah Riwayat Jabatan">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <button type="button"
                                    class="btn-paroki btn-secondary btn-xs js-edit-pastor-btn"
                                    data-action="{{ route('master.pastor.update', $p->id) }}"
                                    data-nama="{{ $p->nama_lengkap }}"
                                    data-gelar="{{ $p->gelar_sebutan ?? 'Romo' }}"
                                    data-tahun-mulai="{{ $p->tahun_mulai }}"
                                    data-tahun-selesai="{{ $p->tahun_selesai ?? '' }}"
                                    data-keterangan="{{ $p->keterangan ?? '' }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada data pastor yang tersimpan. Klik "Tambah Data Pastor".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Pastor (Grid 2 Kolom Lega) -->
<div id="modalTambahPastor" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleTambahPastor">
        <div class="modal-header-paroki">
            <h3 id="titleTambahPastor" class="modal-title-paroki">Tambah Data Pastor</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahPastor" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('master.pastor.store') }}" method="POST">
            @csrf
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="nama_lengkap">Nama Lengkap Imam *</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required placeholder="Contoh: Rm. Yohanes Pembaptis, Pr">
                </div>
                <div class="form-group">
                    <label class="form-label" for="gelar_sebutan">Gelar / Sapaan</label>
                    <input type="text" name="gelar_sebutan" id="gelar_sebutan" class="form-control" value="{{ old('gelar_sebutan', 'Romo') }}" placeholder="Contoh: Romo / RD">
                </div>

                <div class="form-group">
                    <label class="form-label" for="tahun_mulai">Tahun Mulai *</label>
                    <select name="tahun_mulai" id="tahun_mulai" class="form-control" required>
                        <option value="">-- Pilih Tahun Mulai --</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ (string) old('tahun_mulai', $currentYear) === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="tahun_selesai">Tahun Selesai</label>
                    <select name="tahun_selesai" id="tahun_selesai" class="form-control">
                        <option value="" {{ old('tahun_selesai') === null || old('tahun_selesai') === '' ? 'selected' : '' }}>Sekarang (Masih Menjabat)</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ (string) old('tahun_selesai') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group form-full" style="margin-bottom: 0;">
                    <label class="form-label" for="keterangan">Keterangan / Catatan</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Catatan karya pastoral...">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahPastor">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Pastor</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pastor (Grid 2 Kolom Lega) -->
<div id="modalEditPastor" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleEditPastor">
        <div class="modal-header-paroki">
            <h3 id="titleEditPastor" class="modal-title-paroki">Edit Data Pastor</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditPastor" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditPastor" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_nama_lengkap">Nama Lengkap Imam *</label>
                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_gelar_sebutan">Gelar / Sapaan</label>
                    <input type="text" name="gelar_sebutan" id="edit_gelar_sebutan" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_tahun_mulai">Tahun Mulai *</label>
                    <select name="tahun_mulai" id="edit_tahun_mulai" class="form-control" required>
                        <option value="">-- Pilih Tahun Mulai --</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_tahun_selesai">Tahun Selesai</label>
                    <select name="tahun_selesai" id="edit_tahun_selesai" class="form-control">
                        <option value="">Sekarang (Masih Menjabat)</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group form-full" style="margin-bottom: 0;">
                    <label class="form-label" for="edit_keterangan">Keterangan / Catatan</label>
                    <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditPastor">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
