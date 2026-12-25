@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna Sistem')

@section('content')
<div class="module-header">
    <div>
        <h1 class="module-title">Manajemen Akun Pengguna</h1>
        <p class="module-subtitle">
            Kelola akun pengelola sistem: Admin Sekretariat, Romo Paroki, dan Tim Komsos / OMK.
        </p>
    </div>
    <button type="button" class="btn-paroki btn-primary" data-modal-open="modalTambahUser">
        <i class="fa-solid fa-user-plus"></i> Tambah Pengguna Baru
    </button>
</div>

<!-- Tabel Pengguna -->
<div class="card-static" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="table-paroki">
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Alamat Email</th>
                    <th>Peran (Role)</th>
                    <th>No. Telepon / WA</th>
                    <th>Status Akun</th>
                    <th>Terdaftar Sejak</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>
                            <strong style="color: var(--color-heading);">{{ $u->name }}</strong>
                            @if($u->id === auth()->id())
                                <span class="badge-paroki badge-stasi" style="font-size: 0.65rem; margin-left: 0.35rem;">Akun Anda</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge-paroki badge-utama">{{ $u->role->display_name ?? '-' }}</span>
                        </td>
                        <td>{{ $u->no_hp ?? '-' }}</td>
                        <td>
                            @if($u->status_aktif)
                                <span class="badge-paroki badge-published">Aktif</span>
                            @else
                                <span class="badge-paroki badge-neutral">Dinonaktifkan</span>
                            @endif
                        </td>
                        <td style="white-space: nowrap;">{{ $u->created_at ? $u->created_at->format('d/m/Y') : '-' }}</td>
                        <td style="text-align: right;">
                            @if($u->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    <button type="submit" class="btn-paroki btn-secondary btn-xs" title="Ubah Status Aktif/Non-aktif">
                                        <i class="fa-solid fa-power-off"></i> {{ $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @else
                                <span style="font-size: 0.78rem; color: var(--color-text-secondary);">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.25rem;">
    {{ $users->links('vendor.pagination.paroki') }}
</div>

<!-- Modal Tambah Pengguna -->
<div id="modalTambahUser" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki modal-sm" role="dialog" aria-modal="true" aria-labelledby="titleTambahUser">
        <div class="modal-header-paroki">
            <h3 id="titleTambahUser" class="modal-title-paroki">Tambah Akun Pengguna</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalTambahUser" aria-label="Tutup">&times;</button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="role_id">Peran Otorisasi (Role) *</label>
                <select name="role_id" id="role_id" class="form-control" required>
                    <option value="">-- Pilih Peran Pengguna --</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->display_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap Pengguna *</label>
                <input type="text" name="name" id="name" class="form-control" required placeholder="Contoh: Tim Sekretariat Paroki">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email Login *</label>
                <input type="email" name="email" id="email" class="form-control" required placeholder="nama@parokiwonosobo.org">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi Awal * (Min 8)</label>
                    <input type="password" name="password" id="password" class="form-control" required minlength="8" placeholder="••••••••">
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="status_aktif" value="1" checked>
                    <span style="font-size: 0.875rem; font-weight: 600;">Status Akun Aktif (Dapat Login)</span>
                </label>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalTambahUser">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Daftarkan Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection
