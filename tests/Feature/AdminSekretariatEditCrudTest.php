<?php

namespace Tests\Feature;

use App\Models\AgendaKegiatan;
use App\Models\AuditLog;
use App\Models\JadwalEkaristi;
use App\Models\JadwalPetugasLiturgi;
use App\Models\LiturgiPeran;
use App\Models\Role;
use App\Models\SejarahParoki;
use App\Models\User;
use App\Models\WartaParoki;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminSekretariatEditCrudTest extends TestCase
{
    protected ?User $superAdmin = null;
    protected ?User $admin = null;
    protected ?User $komsos = null;
    protected ?User $romo = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->first();
        $this->admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->komsos = User::whereHas('role', fn ($q) => $q->where('name', 'tim_komsos'))->first();
        $this->romo = User::whereHas('role', fn ($q) => $q->where('name', 'romo_paroki'))->first();
    }

    public function test_komsos_berita_search_bar_has_nowrap_search_button_and_csp_compliance(): void
    {
        $this->assertNotNull($this->komsos);

        $response = $this->actingAs($this->komsos)->get(route('komsos.berita.index'));
        $response->assertStatus(200);
        $response->assertSee('class="search-form-bar"', false);
        $response->assertSee('class="search-input-wrap"', false);
        $response->assertSee('class="btn-paroki btn-secondary btn-sm search-submit-btn"', false);
        $response->assertDontSee('onclick=', false);
    }

    public function test_admin_can_update_jadwal_and_sees_edit_modal_in_view(): void
    {
        $this->assertNotNull($this->admin);
        $jadwal = null;

        try {
            $jadwal = JadwalEkaristi::create([
                'nama_perayaan' => 'Misa Awal Uji ' . Str::random(5),
                'tipe_perayaan' => 'harian',
                'hari' => 'Senin',
                'waktu_mulai' => '05:30:00',
                'bahasa' => 'Bahasa Indonesia',
                'is_aktif' => true,
                'created_by' => $this->admin->id,
            ]);

            $indexRes = $this->actingAs($this->admin)->get(route('admin.jadwal.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('modalEditJadwal', false);
            $indexRes->assertSee(route('admin.jadwal.update', $jadwal->id), false);

            $updatedTitle = 'Misa Terbarui Uji ' . Str::random(5);
            $updateRes = $this->actingAs($this->admin)->put(route('admin.jadwal.update', $jadwal->id), [
                'nama_perayaan' => $updatedTitle,
                'tipe_perayaan' => 'mingguan',
                'stasi_id' => '',
                'hari' => 'Minggu',
                'tanggal' => '',
                'waktu_mulai' => '08:00',
                'bahasa' => 'Bahasa Jawa',
                'keterangan' => 'Keterangan terbarui',
            ]);

            $updateRes->assertRedirect(route('admin.jadwal.index'));
            $updateRes->assertSessionHas('success');

            $jadwal->refresh();
            $this->assertSame($updatedTitle, $jadwal->nama_perayaan);
            $this->assertSame('mingguan', $jadwal->tipe_perayaan);
            $this->assertSame('Bahasa Jawa', $jadwal->bahasa);
            $this->assertFalse((bool) $jadwal->is_aktif);

            $this->assertDatabaseHas('audit_logs', [
                'aksi' => 'UPDATE',
                'entitas' => 'JadwalEkaristi',
                'entitas_id' => $jadwal->id,
            ]);
        } finally {
            if ($jadwal) {
                AuditLog::where('entitas', 'JadwalEkaristi')->where('entitas_id', $jadwal->id)->delete();
                $jadwal->delete();
            }
        }
    }

    public function test_admin_can_update_petugas_liturgi(): void
    {
        $this->assertNotNull($this->admin);
        $jadwal = JadwalEkaristi::first();
        $peran = LiturgiPeran::first();
        $this->assertNotNull($jadwal);
        $this->assertNotNull($peran);

        $petugas = null;

        try {
            $petugas = JadwalPetugasLiturgi::create([
                'jadwal_ekaristi_id' => $jadwal->id,
                'liturgi_peran_id' => $peran->id,
                'nama_petugas' => 'Petugas Awal ' . Str::random(4),
                'kontak' => '08111111111',
                'catatan' => 'Catatan awal',
            ]);

            $indexRes = $this->actingAs($this->admin)->get(route('admin.petugas.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('modalEditPetugas', false);
            $indexRes->assertSee(route('admin.petugas.update', $petugas->id), false);

            $newName = 'Tim Koor Terbarui ' . Str::random(4);
            $updateRes = $this->actingAs($this->admin)->put(route('admin.petugas.update', $petugas->id), [
                'jadwal_ekaristi_id' => $jadwal->id,
                'liturgi_peran_id' => $peran->id,
                'lingkungan_id' => '',
                'nama_petugas' => $newName,
                'kontak' => '08222222222',
                'catatan' => 'Seragam putih',
            ]);

            $updateRes->assertRedirect(route('admin.petugas.index'));
            $updateRes->assertSessionHas('success');

            $petugas->refresh();
            $this->assertSame($newName, $petugas->nama_petugas);
            $this->assertSame('08222222222', $petugas->kontak);
            $this->assertSame('Seragam putih', $petugas->catatan);

            $this->assertDatabaseHas('audit_logs', [
                'aksi' => 'UPDATE',
                'entitas' => 'JadwalPetugasLiturgi',
                'entitas_id' => $petugas->id,
            ]);
        } finally {
            if ($petugas) {
                AuditLog::where('entitas', 'JadwalPetugasLiturgi')->where('entitas_id', $petugas->id)->delete();
                $petugas->delete();
            }
        }
    }

    public function test_admin_can_update_agenda_kegiatan(): void
    {
        $this->assertNotNull($this->admin);
        $agenda = null;

        try {
            $agenda = AgendaKegiatan::create([
                'nama_kegiatan' => 'Agenda Awal Uji ' . Str::random(5),
                'slug' => 'agenda-awal-uji-' . Str::random(5),
                'kategori_kegiatan' => 'Pastoral',
                'tanggal_mulai' => '2026-12-26',
                'lokasi' => 'Aula Paroki',
                'deskripsi' => 'Deskripsi awal agenda.',
                'penyelenggara' => 'DPP',
                'is_aktif' => true,
                'created_by' => $this->admin->id,
            ]);

            $indexRes = $this->actingAs($this->admin)->get(route('admin.agenda.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('modalEditAgenda', false);
            $indexRes->assertSee(route('admin.agenda.update', $agenda->id), false);

            $updatedName = 'Agenda Terbarui ' . Str::random(5);
            $updateRes = $this->actingAs($this->admin)->put(route('admin.agenda.update', $agenda->id), [
                'nama_kegiatan' => $updatedName,
                'kategori_kegiatan' => 'Liturgi',
                'penyelenggara' => 'Seksi Liturgi',
                'tanggal_mulai' => '2026-12-27',
                'tanggal_selesai' => '2026-12-28',
                'waktu_mulai' => '17:30',
                'lokasi' => 'Gereja Utama',
                'deskripsi' => 'Deskripsi terbarui agenda.',
                'kontak_person' => '08123450000',
                'is_aktif' => '1',
            ]);

            $updateRes->assertRedirect(route('admin.agenda.index'));
            $updateRes->assertSessionHas('success');

            $agenda->refresh();
            $this->assertSame($updatedName, $agenda->nama_kegiatan);
            $this->assertSame('Liturgi', $agenda->kategori_kegiatan);
            $this->assertSame('Gereja Utama', $agenda->lokasi);

            $this->assertDatabaseHas('audit_logs', [
                'aksi' => 'UPDATE',
                'entitas' => 'AgendaKegiatan',
                'entitas_id' => $agenda->id,
            ]);
        } finally {
            if ($agenda) {
                AuditLog::where('entitas', 'AgendaKegiatan')->where('entitas_id', $agenda->id)->delete();
                $agenda->delete();
            }
        }
    }

    public function test_admin_can_update_warta_with_optional_pdf(): void
    {
        $this->assertNotNull($this->admin);
        $warta = null;
        $initialPath = 'warta-paroki/test-initial-' . Str::random(8) . '.pdf';
        $replacedPath = null;

        try {
            Storage::disk('public')->put($initialPath, '%PDF-1.4 initial test content');

            $warta = WartaParoki::create([
                'user_id' => $this->admin->id,
                'judul' => 'Warta Awal ' . Str::random(4),
                'edisi' => 'Edisi Awal',
                'tanggal_terbit' => '2026-12-20',
                'deskripsi' => 'Catatan awal',
                'file_path' => $initialPath,
                'file_size_bytes' => 1024,
                'status' => 'draft',
            ]);

            $indexRes = $this->actingAs($this->admin)->get(route('admin.warta.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('modalEditWarta', false);
            $indexRes->assertSee(route('admin.warta.update', $warta->id), false);

            // 1. Update metadata without uploading new PDF (file must be preserved)
            $resNoFile = $this->actingAs($this->admin)->put(route('admin.warta.update', $warta->id), [
                'judul' => 'Warta Tanpa Ganti PDF',
                'edisi' => 'Edisi Revisi 1',
                'tanggal_terbit' => '2026-12-21',
                'deskripsi' => 'Deskripsi diperbarui',
                'status' => 'published',
            ]);
            $resNoFile->assertRedirect(route('admin.warta.index'));
            $resNoFile->assertSessionHas('success');

            $warta->refresh();
            $this->assertSame('Warta Tanpa Ganti PDF', $warta->judul);
            $this->assertSame($initialPath, $warta->file_path);
            $this->assertTrue(Storage::disk('public')->exists($initialPath));
            $this->assertNotNull($warta->published_at);

            // 2. Update metadata AND replace PDF
            $newPdf = UploadedFile::fake()->create('warta-baru.pdf', 120, 'application/pdf');
            $resWithFile = $this->actingAs($this->admin)->put(route('admin.warta.update', $warta->id), [
                'judul' => 'Warta PDF Baru',
                'edisi' => 'Edisi Revisi 2',
                'tanggal_terbit' => '2026-12-22',
                'deskripsi' => 'Dengan file PDF baru',
                'status' => 'published',
                'file_pdf' => $newPdf,
            ]);
            $resWithFile->assertRedirect(route('admin.warta.index'));

            $warta->refresh();
            $replacedPath = $warta->file_path;
            $this->assertNotSame($initialPath, $replacedPath);
            $this->assertTrue(Storage::disk('public')->exists($replacedPath));
            $this->assertFalse(Storage::disk('public')->exists($initialPath));

            $this->assertDatabaseHas('audit_logs', [
                'aksi' => 'UPDATE',
                'entitas' => 'WartaParoki',
                'entitas_id' => $warta->id,
            ]);
        } finally {
            if ($warta) {
                AuditLog::where('entitas', 'WartaParoki')->where('entitas_id', $warta->id)->delete();
                $warta->delete();
            }
            if (Storage::disk('public')->exists($initialPath)) {
                Storage::disk('public')->delete($initialPath);
            }
            if ($replacedPath && Storage::disk('public')->exists($replacedPath)) {
                Storage::disk('public')->delete($replacedPath);
            }
        }
    }

    public function test_super_admin_can_update_user_with_optional_password_and_self_protection(): void
    {
        $this->assertNotNull($this->superAdmin);
        $komsosRole = Role::where('name', 'tim_komsos')->first();
        $romoRole = Role::where('name', 'romo_paroki')->first();
        $this->assertNotNull($komsosRole);
        $this->assertNotNull($romoRole);

        $managedUser = null;

        try {
            $initialPassword = 'PasswordAwal123!';
            $managedUser = new User([
                'name' => 'Akun Uji Edit',
                'email' => 'uji.edit.' . Str::random(6) . '@parokiwonosobo.org',
                'password' => Hash::make($initialPassword),
                'no_hp' => '0811111222',
            ]);
            $managedUser->role_id = $komsosRole->id;
            $managedUser->status_aktif = true;
            $managedUser->save();

            $originalHash = $managedUser->password;

            $indexRes = $this->actingAs($this->superAdmin)->get(route('admin.users.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('modalEditUser', false);
            $indexRes->assertSee(route('admin.users.update', $managedUser->id), false);

            // 1. Update without password -> password hash must remain unchanged
            $resKeepPass = $this->actingAs($this->superAdmin)->put(route('admin.users.update', $managedUser->id), [
                'role_id' => $romoRole->id,
                'name' => 'Akun Uji Terbarui',
                'email' => $managedUser->email,
                'password' => '',
                'no_hp' => '0899999888',
                'status_aktif' => '1',
            ]);
            $resKeepPass->assertRedirect(route('admin.users.index'));
            $resKeepPass->assertSessionHas('success');

            $managedUser->refresh();
            $this->assertSame('Akun Uji Terbarui', $managedUser->name);
            $this->assertSame($romoRole->id, $managedUser->role_id);
            $this->assertSame('0899999888', $managedUser->no_hp);
            $this->assertSame($originalHash, $managedUser->password);

            // 2. Update with new password -> password hash changes
            $resNewPass = $this->actingAs($this->superAdmin)->put(route('admin.users.update', $managedUser->id), [
                'role_id' => $romoRole->id,
                'name' => 'Akun Uji Terbarui',
                'email' => $managedUser->email,
                'password' => 'PasswordBaru987!',
                'no_hp' => '0899999888',
            ]);
            $resNewPass->assertRedirect(route('admin.users.index'));

            $managedUser->refresh();
            $this->assertFalse((bool) $managedUser->status_aktif);
            $this->assertTrue(Hash::check('PasswordBaru987!', $managedUser->password));

            // 3. Self-protection: super admin cannot deactivate or change own role
            $selfDeactivate = $this->actingAs($this->superAdmin)->put(route('admin.users.update', $this->superAdmin->id), [
                'role_id' => $this->superAdmin->role_id,
                'name' => $this->superAdmin->name,
                'email' => $this->superAdmin->email,
                'password' => '',
                'no_hp' => $this->superAdmin->no_hp ?? '',
            ]);
            $selfDeactivate->assertSessionHas('error');

            $selfDemote = $this->actingAs($this->superAdmin)->put(route('admin.users.update', $this->superAdmin->id), [
                'role_id' => $komsosRole->id,
                'name' => $this->superAdmin->name,
                'email' => $this->superAdmin->email,
                'password' => '',
                'status_aktif' => '1',
            ]);
            $selfDemote->assertSessionHas('error');

            $this->superAdmin->refresh();
            $this->assertTrue((bool) $this->superAdmin->status_aktif);
            $this->assertSame('super_admin', $this->superAdmin->role->name);
        } finally {
            if ($managedUser) {
                AuditLog::where('entitas', 'User')->where('entitas_id', $managedUser->id)->delete();
                $managedUser->delete();
            }
        }
    }

    public function test_admin_can_update_sejarah_paroki(): void
    {
        $this->assertNotNull($this->admin);
        $sejarah = null;

        try {
            $sejarah = SejarahParoki::create([
                'tahun' => '1999',
                'judul_peristiwa' => 'Peristiwa Awal Uji ' . Str::random(4),
                'deskripsi' => 'Uraian awal sejarah.',
                'urutan' => 99,
            ]);

            $indexRes = $this->actingAs($this->admin)->get(route('master.sejarah.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('modalEditSejarah', false);
            $indexRes->assertSee(route('master.sejarah.update', $sejarah->id), false);

            $updateRes = $this->actingAs($this->admin)->put(route('master.sejarah.update', $sejarah->id), [
                'tahun' => '2001',
                'judul_peristiwa' => 'Peristiwa Terbarui Uji',
                'deskripsi' => 'Uraian terbarui sejarah.',
                'urutan' => 100,
            ]);

            $updateRes->assertRedirect(route('master.sejarah.index'));
            $updateRes->assertSessionHas('success');

            $sejarah->refresh();
            $this->assertSame('2001', $sejarah->tahun);
            $this->assertSame('Peristiwa Terbarui Uji', $sejarah->judul_peristiwa);
            $this->assertSame(100, $sejarah->urutan);

            $this->assertDatabaseHas('audit_logs', [
                'aksi' => 'UPDATE',
                'entitas' => 'SejarahParoki',
                'entitas_id' => $sejarah->id,
            ]);
        } finally {
            if ($sejarah) {
                AuditLog::where('entitas', 'SejarahParoki')->where('entitas_id', $sejarah->id)->delete();
                $sejarah->delete();
            }
        }
    }

    public function test_non_admin_roles_cannot_call_admin_update_endpoints(): void
    {
        $this->assertNotNull($this->komsos);
        $this->assertNotNull($this->romo);

        $endpoints = [
            route('admin.petugas.update', 1),
            route('admin.agenda.update', 1),
            route('admin.warta.update', 1),
            route('admin.users.update', 1),
            route('master.sejarah.update', 1),
        ];

        foreach ($endpoints as $url) {
            $this->actingAs($this->komsos)->put($url, [])->assertStatus(403);
            $this->actingAs($this->romo)->put($url, [])->assertStatus(403);
        }
    }
}
