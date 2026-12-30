<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Berita;
use App\Models\JadwalEkaristi;
use App\Models\KategoriBerita;
use App\Models\ProfilParoki;
use App\Models\Renungan;
use App\Models\Role;
use App\Models\User;
use Tests\TestCase;

class ParokiSystemTest extends TestCase
{
    public function test_public_pages_return_successful_response(): void
    {
        $routes = [
            '/',
            '/profil-dan-sejarah',
            '/filosofi-arsitektur-dan-simbol',
            '/pastor',
            '/lingkungan-dan-stasi',
            '/jadwal-ekaristi',
            '/agenda-kegiatan',
            '/berita',
            '/renungan-gembala',
            '/warta-paroki',
            '/galeri',
            '/informasi-sakramen',
            '/login',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }

        $homeResponse = $this->get('/');
        $homeResponse->assertSee('images/logo-paroki.png');
        $homeResponse->assertSee('images/logo-omk.png');
        $homeResponse->assertSee('images/gereja-tampak-depan.jpg');
        $homeResponse->assertSee('rel="icon" type="image/png"', false);
        $homeResponse->assertSee('rel="shortcut icon"', false);
        $homeResponse->assertSee('mobile-menu-toggle');
        $homeResponse->assertSee('navbar-container');
        $homeResponse->assertSee('navbar-nav');
        $homeResponse->assertSee('topbar-container');
        $homeResponse->assertSee('PAROKI SANTO PAULUS');
        $homeResponse->assertSee('WONOSOBO');
        $homeResponse->assertSee('Akses Cepat');
        $homeResponse->assertSee('fa-chevron-down');
        $homeResponse->assertSee('Lembar Warta Paroki (PDF)');
        $homeResponse->assertSee('20 Simbol Arsitektur Joglo');
        $homeResponse->assertSee('Jl. Pemuda No. 10, Wonosobo Timur');
        $homeResponse->assertSee('Jl. Pemuda No.10, RW.04, Wonosobo Timur');
        $homeResponse->assertSee('https://wa.me/62', false);
        $homeResponse->assertSee('footerMap');
        $homeResponse->assertSee('-7.35649');
        $homeResponse->assertSee('109.90331');
        $homeResponse->assertSee('https://www.google.com/maps/search/?api=1&query=Gereja+Katolik+Santo+Paulus+Wonosobo+Jl.+Pemuda+No.10+Wonosobo', false);

        $profilResponse = $this->get('/profil-dan-sejarah');
        $profilResponse->assertStatus(200);
        $profilResponse->assertSee('profilMap');
        $profilResponse->assertSee('-7.35649');
        $profilResponse->assertSee('109.90331');
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_admin_modules(): void
    {
        $superAdmin = User::whereHas('role', fn($q) => $q->where('name', 'super_admin'))->first();
        $admin = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->assertNotNull($superAdmin);
        $this->assertNotNull($admin);

        $dashboard = $this->actingAs($admin)->get('/dashboard');
        $dashboard->assertStatus(200);
        $dashboard->assertSee('images/logo-paroki.png');
        $dashboard->assertSee('images/logo-omk.png');
        $dashboard->assertSee('rel="icon" type="image/png"', false);
        $dashboard->assertSee('rel="shortcut icon"', false);
        $dashboard->assertSee('ST. PAULUS');
        $dashboard->assertSee('WONOSOBO ADMIN');
        $dashboard->assertDontSee('Manajemen Pengguna');
        $dashboard->assertDontSee('Audit &amp; Error Log', false);

        // Sekretariat bisa akses modul operasional
        $this->actingAs($admin)->get('/dashboard/admin/jadwal-ekaristi')->assertStatus(200);
        $this->actingAs($admin)->get('/dashboard/master-data/profil-paroki')->assertStatus(200);

        // Sekretariat dilarang akses Manajemen Pengguna & Audit Log (eksklusif Super Admin)
        $this->actingAs($admin)->get('/dashboard/admin/manajemen-pengguna')->assertStatus(403);
        $this->actingAs($admin)->get('/dashboard/admin/audit-logs')->assertStatus(403);

        // Super Admin memiliki akses penuh ke Sistem & Monitoring serta seluruh modul operasional
        $superDash = $this->actingAs($superAdmin)->get('/dashboard');
        $superDash->assertStatus(200);
        $superDash->assertSee('Sistem &amp; Monitoring', false);
        $superDash->assertSee('Operasional Paroki');
        $this->actingAs($superAdmin)->get('/dashboard/admin/manajemen-pengguna')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/dashboard/admin/audit-logs')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/dashboard/admin/jadwal-ekaristi')->assertStatus(200);
    }

    public function test_komsos_cannot_access_admin_or_master_data(): void
    {
        $komsos = User::whereHas('role', fn($q) => $q->where('name', 'tim_komsos'))->first();
        $this->assertNotNull($komsos);

        $response = $this->actingAs($komsos)->get('/dashboard/admin/jadwal-ekaristi');
        $response->assertStatus(403);

        $response = $this->actingAs($komsos)->get('/dashboard/master-data/profil-paroki');
        $response->assertStatus(403);

        $response = $this->actingAs($komsos)->get('/dashboard/komsos/berita');
        $response->assertStatus(200);
    }

    public function test_romo_access_is_restricted_to_renungan_only(): void
    {
        $romo = User::whereHas('role', fn($q) => $q->where('name', 'romo_paroki'))->first();
        $this->assertNotNull($romo);

        // Romo can access Renungan module
        $response = $this->actingAs($romo)->get('/dashboard/romo/renungan');
        $response->assertStatus(200);

        // Sidebar for Romo displays Renungan + Pantauan Paroki (Read-Only) and hides other modules
        $response->assertSee('Rubrik Renungan &amp; Sapaan Gembala', false);
        $response->assertSee('Renungan Gembala');
        $response->assertSee('Pantauan Paroki (Read-Only)');
        $response->assertSee('Agenda Kegiatan');
        $response->assertSee('14 Lingkungan');
        $response->assertSee('7 Stasi');
        $response->assertSee('Warta Paroki');
        $response->assertDontSee('Dashboard Utama');
        $response->assertDontSee('Jadwal Ekaristi');
        $response->assertDontSee('Manajemen Pengguna');
        $response->assertDontSee('Audit &amp; Error Log', false);
        $response->assertDontSee('Berita Paroki');

        // Accessing general dashboard redirects Romo directly to Renungan
        $dashResponse = $this->actingAs($romo)->get('/dashboard');
        $dashResponse->assertRedirect('/dashboard/romo/renungan');

        // Romo cannot access master data (restricted to admin_sekretariat)
        $masterResponse = $this->actingAs($romo)->get('/dashboard/master-data/profil-paroki');
        $masterResponse->assertStatus(403);

        // Romo cannot access admin modules
        $adminResponse = $this->actingAs($romo)->get('/dashboard/admin/manajemen-pengguna');
        $adminResponse->assertStatus(403);
    }

    public function test_admin_can_create_and_delete_jadwal_ekaristi(): void
    {
        $admin = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();

        $response = $this->actingAs($admin)->post('/dashboard/admin/jadwal-ekaristi', [
            'nama_perayaan' => 'Misa Uji Coba Otomatis',
            'tipe_perayaan' => 'mingguan',
            'stasi_id' => null, // Gereja Utama
            'hari' => 'Minggu',
            'waktu_mulai' => '07:00',
            'bahasa' => 'Bahasa Indonesia',
            'is_aktif' => '1',
        ]);

        $response->assertRedirect('/dashboard/admin/jadwal-ekaristi');
        $this->assertDatabaseHas('jadwal_ekaristis', [
            'nama_perayaan' => 'Misa Uji Coba Otomatis',
            'stasi_id' => null,
        ]);

        $jadwal = JadwalEkaristi::where('nama_perayaan', 'Misa Uji Coba Otomatis')->first();
        $deleteResponse = $this->actingAs($admin)->delete('/dashboard/admin/jadwal-ekaristi/' . $jadwal->id);
        $deleteResponse->assertRedirect('/dashboard/admin/jadwal-ekaristi');
        $this->assertDatabaseMissing('jadwal_ekaristis', ['id' => $jadwal->id]);
    }

    public function test_romo_can_create_renungan(): void
    {
        $romo = User::whereHas('role', fn($q) => $q->where('name', 'romo_paroki'))->first();

        $response = $this->actingAs($romo)->post('/dashboard/romo/renungan', [
            'judul' => 'Kasih yang Menghidupkan',
            'ayat_bacaan' => '1 Korintus 13:1-13',
            'tanggal_renungan' => date('Y-m-d'),
            'isi' => 'Kasih itu sabar, kasih itu murah hati; ia tidak cemburu...',
            'status' => 'published',
        ]);

        $response->assertRedirect('/dashboard/romo/renungan');
        $this->assertDatabaseHas('renungans', [
            'judul' => 'Kasih yang Menghidupkan',
            'status' => 'published',
        ]);
    }

    public function test_komsos_can_create_berita(): void
    {
        $komsos = User::whereHas('role', fn($q) => $q->where('name', 'tim_komsos'))->first();
        $kategori = KategoriBerita::first();

        $response = $this->actingAs($komsos)->post('/dashboard/komsos/berita', [
            'judul' => 'Liputan Kegiatan Rekoleksi Pemuda Paroki',
            'kategori_berita_id' => $kategori->id,
            'ringkasan' => 'Kegiatan berlangsung penuh semangat sukacita.',
            'isi' => 'Seluruh orang muda katolik berkumpul bersama memuji Tuhan...',
            'status' => 'published',
        ]);

        $response->assertRedirect('/dashboard/komsos/berita');
        $this->assertDatabaseHas('beritas', [
            'judul' => 'Liputan Kegiatan Rekoleksi Pemuda Paroki',
            'status' => 'published',
        ]);
    }

    public function test_audit_log_records_master_data_changes(): void
    {
        $admin = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();
        
        $initialAuditCount = AuditLog::count();

        $this->actingAs($admin)->put('/dashboard/master-data/profil-paroki', [
            'nama_paroki' => 'Paroki Santo Paulus Wonosobo',
            'keuskupan' => 'Keuskupan Purwokerto',
            'pelindung' => 'Santo Paulus Rasul',
            'pesta_nama' => '29 Juni',
            'alamat' => 'Jl. Pemuda No.10, RW.04, Wonosobo Timur, Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311 (sekitar 500 meter di utara Alun-Alun Wonosobo)',
            'telepon' => '(0286) 321xxx',
            'email' => 'sekretariat@parokiwonosobo.org',
            'whatsapp' => '081234567890',
            'deskripsi_singkat' => 'Gereja Paroki Santo Paulus Wonosobo berakar kuat dalam iman dan budaya.',
        ]);

        $this->assertGreaterThan($initialAuditCount, AuditLog::count());
    }

    public function test_galeri_thumbnails_and_proportions_render_properly(): void
    {
        $album = \App\Models\GaleriAlbum::with('fotos')->where('status', 'published')->first();
        $expectedImage = ($album && $album->fotos->isNotEmpty())
            ? 'storage/' . $album->fotos->first()->file_path
            : 'storage/galeri/XSiAMxeYfmh2nyUcJNDB96bvGauticAIdQCLUiC2.jpg';

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('galeri-grid-3');
        $homeResponse->assertSee('aspect-4-3');
        $homeResponse->assertSee($expectedImage);

        $galeriList = $this->get('/galeri');
        $galeriList->assertStatus(200);
        $galeriList->assertSee('galeri-grid-3');
        $galeriList->assertSee('aspect-4-3');
        $galeriList->assertSee($expectedImage);

        if ($album) {
            $detailResponse = $this->get('/galeri/' . $album->slug);
            $detailResponse->assertStatus(200);
            $detailResponse->assertSee($expectedImage);
            $detailResponse->assertSee('galeriLightbox');
        }
    }

    public function test_berita_pagination_renders_custom_paroki_template(): void
    {
        $response = $this->get('/berita?page=1');
        $response->assertStatus(200);
        $response->assertSee('paroki-pagination-container');
        $response->assertSee('Menampilkan');
        $response->assertSee('dari');
        $response->assertSee('data');
        $response->assertSee('Sebelumnya');
        $response->assertSee('Berikutnya');
        $response->assertSee('fa-chevron-left');
        $response->assertSee('fa-chevron-right');
        $response->assertDontSee('pagination.previous');
        $response->assertDontSee('pagination.next');
        $response->assertDontSee('Showing 1 to');
    }

    public function test_activity_logs_track_auth_and_crud_events(): void
    {
        $admin = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->assertNotNull($admin);
        $password = env('INITIAL_APP_PASSWORD', 'ParokiWonosobo2026!');

        // 1. Uji Login Berhasil
        $loginResponse = $this->post('/login', [
            'email' => $admin->email,
            'password' => $password,
        ]);
        $loginResponse->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'LOGIN',
            'module' => 'Auth',
        ]);

        // 2. Uji Login Gagal
        $failedResponse = $this->post('/login', [
            'email' => 'salah.email@parokiwonosobo.org',
            'password' => 'passwordsalah',
        ]);
        $failedResponse->assertSessionHasErrors('email');

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'LOGIN_FAILED',
            'module' => 'Auth',
        ]);

        // 3. Uji Mutasi Data (CREATE & DELETE Berita via Model / Controller)
        $kategori = \App\Models\KategoriBerita::first();

        $berita = \App\Models\Berita::create([
            'kategori_berita_id' => $kategori->id,
            'user_id' => $admin->id,
            'judul' => 'Uji Coba Activity Log ' . uniqid(),
            'slug' => 'uji-coba-activity-log-' . uniqid(),
            'isi' => 'Konten uji coba activity logging.',
            'status' => 'draft',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'CREATE',
            'module' => 'Berita',
        ]);

        $beritaId = $berita->id;
        $berita->delete();

        $this->assertDatabaseHas('activity_logs', [
            'event' => 'DELETE',
            'module' => 'Berita',
        ]);
    }

    public function test_error_reporting_service_and_dashboard_tabs(): void
    {
        $superAdmin = User::whereHas('role', fn($q) => $q->where('name', 'super_admin'))->first();
        $this->assertNotNull($superAdmin);

        // 1. Akses halaman monitoring 3 tab (Eksklusif Super Admin)
        $responseActivity = $this->actingAs($superAdmin)->get(route('admin.audit_logs', ['tab' => 'activity']));
        $responseActivity->assertStatus(200);
        $responseActivity->assertSee('Log Aktivitas');
        $responseActivity->assertSee('Error Reporting Server');
        $responseActivity->assertSee('Database Trigger Log');

        // 2. Uji Simulasi Error
        $simResponse = $this->actingAs($superAdmin)->post(route('admin.audit_logs.simulate_error'));
        $simResponse->assertRedirect(route('admin.audit_logs', ['tab' => 'errors']));

        $this->assertDatabaseHas('error_logs', [
            'level' => 'ERROR',
            'is_resolved' => false,
        ]);

        $errorLog = \App\Models\ErrorLog::where('is_resolved', false)->latest('id')->first();
        $this->assertNotNull($errorLog);

        // 3. Uji Tandai Selesai
        $resolveResponse = $this->actingAs($superAdmin)->post(route('admin.audit_logs.resolve_error', $errorLog->id));
        $resolveResponse->assertRedirect(route('admin.audit_logs', ['tab' => 'errors']));

        $this->assertDatabaseHas('error_logs', [
            'id' => $errorLog->id,
            'is_resolved' => true,
        ]);

        // 4. Pastikan Sekretariat, Romo Paroki, dan Tim Komsos mendapat 403 di audit logs
        $sekretariat = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();
        $romo = User::whereHas('role', fn($q) => $q->where('name', 'romo_paroki'))->first();
        $komsos = User::whereHas('role', fn($q) => $q->where('name', 'tim_komsos'))->first();

        $this->actingAs($sekretariat)->get(route('admin.audit_logs'))->assertStatus(403);
        $this->actingAs($romo)->get(route('admin.audit_logs'))->assertStatus(403);
        $this->actingAs($komsos)->get(route('admin.audit_logs'))->assertStatus(403);
    }

    public function test_mysql_triggers_record_database_changes(): void
    {
        if (\Illuminate\Support\Facades\DB::getDriverName() !== 'mysql') {
            $this->markTestSkipped('MySQL Triggers only testable on MySQL driver.');
        }

        $admin = User::whereHas('role', fn($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->assertNotNull($admin);

        // Uji trigger pada tabel jadwal_ekaristis
        $jadwal = \App\Models\JadwalEkaristi::create([
            'nama_perayaan' => 'Misa Trigger Test ' . uniqid(),
            'tipe_perayaan' => 'harian',
            'hari' => 'Senin',
            'waktu_mulai' => '05:30:00',
            'is_aktif' => true,
            'created_by' => $admin->id,
        ]);

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'jadwal_ekaristis',
            'record_id' => $jadwal->id,
            'action' => 'INSERT',
        ]);

        $jadwal->update(['nama_perayaan' => 'Misa Trigger Test Updated']);

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'jadwal_ekaristis',
            'record_id' => $jadwal->id,
            'action' => 'UPDATE',
        ]);

        $jadwalId = $jadwal->id;
        $jadwal->delete();

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'jadwal_ekaristis',
            'record_id' => $jadwalId,
            'action' => 'DELETE',
        ]);
    }
}
