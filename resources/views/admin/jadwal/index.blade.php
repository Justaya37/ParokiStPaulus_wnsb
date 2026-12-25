@extends('layouts.dashboard')

@section('title', 'Kelola Jadwal Ekaristi')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Jadwal Perayaan Ekaristi</h1>
        <p class="module-subtitle">
            Kelola jadwal misa harian, mingguan, dan hari raya untuk Gereja Utama dan 7 Stasi.
        </p>
    </div>
    <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahJadwal">
        <i class="fa-solid fa-plus"></i> Tambah Jadwal Misa
    </button>
</div>

<!-- Tabel Jadwal -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Lokasi</th>
                    <th>Nama Perayaan</th>
                    <th>Tipe</th>
                    <th>Hari / Tanggal</th>
                    <th>Waktu Mulai</th>
                    <th>Bahasa</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $j)
                    <tr>
                        <td>
                            @if($j->stasi_id && $j->stasi)
                                <span class="badge-paroki badge-stasi">{{ $j->stasi->nama_stasi }}</span>
                            @else
                                <span class="badge-paroki badge-utama">Gereja Utama</span>
                            @endif
                        </td>
                        <td>
                            <strong style="color: var(--color-heading);">{{ $j->nama_perayaan }}</strong>
                            @if($j->keterangan)
                                <div style="font-size: 0.775rem; color: var(--color-text-secondary);">{{ $j->keterangan }}</div>
                            @endif
                        </td>
                        <td style="text-transform: capitalize;">{{ str_replace('_', ' ', $j->tipe_perayaan) }}</td>
                        <td>{{ $j->hari ?? ($j->tanggal ? $j->tanggal->format('d/m/Y') : '-') }}</td>
                        <td style="font-weight: 600; white-space: nowrap;">{{ date('H:i', strtotime($j->waktu_mulai)) }} WIB</td>
                        <td>{{ $j->bahasa }}</td>
                        <td>
                            @if($j->is_aktif)
                                <span class="badge-paroki badge-published">Aktif</span>
                            @else
                                <span class="badge-paroki badge-neutral">Non-Aktif</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <div class="table-actions-cell">
                                <button type="button"
                                    class="btn-paroki btn-secondary btn-xs js-edit-modal-btn"
                                    data-modal-target="modalEditJadwal"
                                    data-form-id="formEditJadwal"
                                    data-action="{{ route('admin.jadwal.update', $j->id) }}"
                                    data-payload="{{ json_encode([
                                        'nama_perayaan' => $j->nama_perayaan,
                                        'tipe_perayaan' => $j->tipe_perayaan,
                                        'stasi_id' => $j->stasi_id ? (string) $j->stasi_id : '',
                                        'hari' => $j->hari ?? '',
                                        'tanggal' => $j->tanggal ? $j->tanggal->format('Y-m-d') : '',
                                        'waktu_mulai' => $j->waktu_mulai ? date('H:i', strtotime($j->waktu_mulai)) : '',
                                        'bahasa' => $j->bahasa,
                                        'keterangan' => $j->keterangan ?? '',
                                        'is_aktif' => (bool) $j->is_aktif,
                                    ]) }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus jadwal misa ini? Seluruh penugasan petugas pada sesi ini juga akan terhapus." style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-paroki btn-ghost-danger btn-xs" title="Hapus Jadwal">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2.5rem; color: var(--color-text-secondary);">
                            Belum ada jadwal Ekaristi yang ditambahkan. Silakan klik tombol "Tambah Jadwal Misa".
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $jadwals->links('vendor.pagination.paroki') }}
</div>

<!-- Modal Tambah Jadwal -->
<div id="modalTambahJadwal" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleTambahJadwal">
        <div class="modal-header-paroki">
            <h3 id="titleTambahJadwal" class="modal-title-paroki">Tambah Jadwal Ekaristi</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahJadwal" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama_perayaan">Nama Perayaan Misa *</label>
                <input type="text" name="nama_perayaan" id="nama_perayaan" class="form-control" required placeholder="Contoh: Misa Mingguan Pagi">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="tipe_perayaan">Tipe Perayaan *</label>
                    <select name="tipe_perayaan" id="tipe_perayaan" class="form-control" required>
                        <option value="mingguan">Mingguan</option>
                        <option value="harian">Harian</option>
                        <option value="hari_raya">Hari Raya</option>
                        <option value="khusus">Khusus</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="stasi_id">Lokasi Gereja / Stasi</label>
                    <select name="stasi_id" id="stasi_id" class="form-control">
                        <option value="">Gereja Utama Santo Paulus Wonosobo</option>
                        @foreach($stasis as $st)
                            <option value="{{ $st->id }}">{{ $st->nama_stasi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="hari">Hari (Rutin Mingguan)</label>
                    <select name="hari" id="hari" class="form-control">
                        <option value="">-- Pilih Hari --</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="tanggal">Tanggal (Khusus / Hari Raya)</label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="waktu_mulai">Jam Mulai *</label>
                    <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="bahasa">Bahasa Pengantar *</label>
                    <input type="text" name="bahasa" id="bahasa" class="form-control" value="Bahasa Indonesia" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="keterangan">Keterangan Tambahan</label>
                <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Contoh: Misa Pertama Setiap Bulan / Misa Anak">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_aktif" value="1" checked>
                    <span style="font-size: 0.875rem; font-weight: 600;">Status Aktif (Tampilkan di Public Website)</span>
                </label>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahJadwal">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div id="modalEditJadwal" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki" role="dialog" aria-modal="true" aria-labelledby="titleEditJadwal">
        <div class="modal-header-paroki">
            <h3 id="titleEditJadwal" class="modal-title-paroki">Edit Jadwal Ekaristi</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditJadwal" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditJadwal" action="#" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label" for="edit_jadwal_nama_perayaan">Nama Perayaan Misa *</label>
                <input type="text" name="nama_perayaan" id="edit_jadwal_nama_perayaan" class="form-control" required>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_jadwal_tipe_perayaan">Tipe Perayaan *</label>
                    <select name="tipe_perayaan" id="edit_jadwal_tipe_perayaan" class="form-control" required>
                        <option value="mingguan">Mingguan</option>
                        <option value="harian">Harian</option>
                        <option value="hari_raya">Hari Raya</option>
                        <option value="khusus">Khusus</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_jadwal_stasi_id">Lokasi Gereja / Stasi</label>
                    <select name="stasi_id" id="edit_jadwal_stasi_id" class="form-control">
                        <option value="">Gereja Utama Santo Paulus Wonosobo</option>
                        @foreach($stasis as $st)
                            <option value="{{ $st->id }}">{{ $st->nama_stasi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_jadwal_hari">Hari (Rutin Mingguan)</label>
                    <select name="hari" id="edit_jadwal_hari" class="form-control">
                        <option value="">-- Pilih Hari --</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_jadwal_tanggal">Tanggal (Khusus / Hari Raya)</label>
                    <input type="date" name="tanggal" id="edit_jadwal_tanggal" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_jadwal_waktu_mulai">Jam Mulai *</label>
                    <input type="time" name="waktu_mulai" id="edit_jadwal_waktu_mulai" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_jadwal_bahasa">Bahasa Pengantar *</label>
                    <input type="text" name="bahasa" id="edit_jadwal_bahasa" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_jadwal_keterangan">Keterangan Tambahan</label>
                <input type="text" name="keterangan" id="edit_jadwal_keterangan" class="form-control">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_aktif" value="1">
                    <span style="font-size: 0.875rem; font-weight: 600;">Status Aktif (Tampilkan di Public Website)</span>
                </label>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditJadwal">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
