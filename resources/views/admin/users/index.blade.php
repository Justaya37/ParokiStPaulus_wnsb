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
                            <div class="table-actions-cell">
                                <button type="button"
                                    class="btn-paroki btn-secondary btn-xs js-edit-modal-btn"
                                    data-modal-target="modalEditUser"
                                    data-form-id="formEditUser"
                                    data-action="{{ route('admin.users.update', $u->id) }}"
                                    data-payload="{{ json_encode([
                                        'role_id' => (string) $u->role_id,
                                        'name' => $u->name,
                                        'email' => $u->email,
                                        'no_hp' => $u->no_hp ?? '',
                                        'status_aktif' => (bool) $u->status_aktif,
                                        'is_self' => $u->id === auth()->id(),
                                    ]) }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        <button type="submit" class="btn-paroki btn-secondary btn-xs" title="Ubah Status Aktif/Non-aktif">
                                            <i class="fa-solid fa-power-off"></i> {{ $u->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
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
                    <div class="password-input-wrap">
                        <input type="password" name="password" id="password" class="form-control" required minlength="8" placeholder="••••••••" autocomplete="new-password">
                        <button type="button" class="password-toggle-btn" data-password-toggle data-target="password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan / Sembunyikan Kata Sandi">
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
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

<!-- Modal Edit Pengguna -->
<div id="modalEditUser" class="modal-backdrop-paroki" aria-hidden="true">
    <div class="modal-card-paroki modal-sm" role="dialog" aria-modal="true" aria-labelledby="titleEditUser">
        <div class="modal-header-paroki">
            <h3 id="titleEditUser" class="modal-title-paroki">Edit Akun Pengguna</h3>
            <button type="button" class="modal-close-btn" data-modal-close="modalEditUser" aria-label="Tutup">&times;</button>
        </div>

        <form id="formEditUser" action="#" method="POST">
            @csrf
            @method('PUT')

            <div data-self-protected-notice style="display: none; font-size: 0.8rem; padding: 0.6rem 0.75rem; margin-bottom: 0.85rem; border-radius: var(--radius-md); background-color: var(--color-surface-subtle); border: 1px solid var(--color-border); color: var(--color-text-secondary);">
                <i class="fa-solid fa-shield-halved" style="color: var(--color-accent);"></i>
                Anda sedang mengedit akun sendiri. Peran Admin dan status aktif akun sendiri tetap dilindungi.
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_user_role_id">Peran Otorisasi (Role) *</label>
                <select name="role_id" id="edit_user_role_id" class="form-control" required>
                    <option value="">-- Pilih Peran Pengguna --</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}">{{ $r->display_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_user_name">Nama Lengkap Pengguna *</label>
                <input type="text" name="name" id="edit_user_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit_user_email">Alamat Email Login *</label>
                <input type="email" name="email" id="edit_user_email" class="form-control" required>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="edit_user_password">Kata Sandi Baru (Opsional)</label>
                    <div class="password-input-wrap">
                        <input type="password" name="password" id="edit_user_password" class="form-control" minlength="8" placeholder="Kosongkan jika tetap" autocomplete="new-password">
                        <button type="button" class="password-toggle-btn" data-password-toggle data-target="edit_user_password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan / Sembunyikan Kata Sandi">
                            <i class="fa-regular fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_user_no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="edit_user_no_hp" class="form-control">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="status_aktif" value="1">
                    <span style="font-size: 0.875rem; font-weight: 600;">Status Akun Aktif (Dapat Login)</span>
                </label>
            </div>

            <div class="modal-footer-paroki">
                <button type="button" class="btn-paroki btn-secondary" data-modal-close="modalEditUser">Batal</button>
                <button type="submit" class="btn-paroki btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
