<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AgendaKegiatan;
use App\Models\GaleriAlbum;
use App\Models\KategoriBerita;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    protected ?User $superAdmin = null;
    protected ?User $admin = null;
    protected ?User $komsos = null;
    protected string $defaultPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->first();
        $this->admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->komsos = User::whereHas('role', fn ($q) => $q->where('name', 'tim_komsos'))->first();
        $this->defaultPassword = env('INITIAL_APP_PASSWORD', 'ParokiWonosobo2026!');
    }

    public function test_login_rate_limiter_blocks_after_five_failed_attempts(): void
    {
        $testEmail = 'ratelimit.' . Str::random(6) . '@parokiwonosobo.org';
        $throttleKey = Str::transliterate(Str::lower($testEmail) . '|127.0.0.1');
        RateLimiter::clear($throttleKey);

        try {
            for ($i = 0; $i < 5; $i++) {
                $res = $this->post('/login', [
                    'email' => $testEmail,
                    'password' => 'SalahTotal123!',
                ]);
                $res->assertSessionHasErrors('email');
            }

            $blockedRes = $this->post('/login', [
                'email' => $testEmail,
                'password' => 'SalahTotal123!',
            ]);
            $blockedRes->assertSessionHasErrors('email');
            $this->assertStringContainsString(
                'Terlalu banyak percobaan login yang gagal',
                session('errors')->first('email')
            );
        } finally {
            RateLimiter::clear($throttleKey);
            ActivityLog::where('user_name', $testEmail)->delete();
        }
    }

    public function test_login_rate_limiter_clears_on_successful_login(): void
    {
        $this->assertNotNull($this->admin);
        $throttleKey = Str::transliterate(Str::lower($this->admin->email) . '|127.0.0.1');
        RateLimiter::clear($throttleKey);

        try {
            for ($i = 0; $i < 2; $i++) {
                $this->post('/login', [
                    'email' => $this->admin->email,
                    'password' => 'PasswordSalah!',
                ])->assertSessionHasErrors('email');
            }

            $this->assertSame(2, RateLimiter::attempts($throttleKey));

            $loginRes = $this->post('/login', [
                'email' => $this->admin->email,
                'password' => $this->defaultPassword,
            ]);
            $loginRes->assertRedirect(route('dashboard.index'));
            $this->assertSame(0, RateLimiter::attempts($throttleKey));
        } finally {
            RateLimiter::clear($throttleKey);
        }
    }

    public function test_session_encryption_is_enabled_and_production_env_example_exists(): void
    {
        $this->assertTrue((bool) config('session.encrypt'));

        $prodExamplePath = base_path('.env.production.example');
        $this->assertFileExists($prodExamplePath);

        $contents = file_get_contents($prodExamplePath);
        $this->assertStringContainsString('APP_ENV=production', $contents);
        $this->assertStringContainsString('APP_DEBUG=false', $contents);
        $this->assertStringContainsString('LOG_LEVEL=warning', $contents);
        $this->assertStringContainsString('SESSION_ENCRYPT=true', $contents);
        $this->assertStringContainsString('SESSION_SECURE_COOKIE=true', $contents);
    }

    public function test_security_headers_middleware_applies_headers_on_web_responses(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertNotNull($csp);
        $this->assertStringContainsString('tile.openstreetmap.org', $csp);
        $this->assertStringContainsString('maps.googleapis.com', $csp);
        $this->assertStringContainsString('cdnjs.cloudflare.com', $csp);
        $this->assertStringContainsString('fonts.googleapis.com', $csp);
    }

    public function test_inactive_agenda_detail_returns_404(): void
    {
        $slug = 'agenda-nonaktif-' . Str::random(8);
        $agenda = AgendaKegiatan::create([
            'nama_kegiatan' => 'Agenda Nonaktif Uji',
            'slug' => $slug,
            'kategori_kegiatan' => 'Pastoral',
            'tanggal_mulai' => now()->toDateString(),
            'lokasi' => 'Aula Paroki',
            'deskripsi' => 'Deskripsi agenda nonaktif.',
            'penyelenggara' => 'Sekretariat',
            'is_aktif' => false,
            'created_by' => $this->admin?->id,
        ]);

        try {
            $this->get('/agenda-kegiatan/' . $slug)->assertStatus(404);
        } finally {
            $agenda->delete();
        }
    }

    public function test_galeri_detail_uses_data_attributes_without_inline_onclick(): void
    {
        $album = GaleriAlbum::where('status', 'published')->has('fotos')->first();
        $createdTemp = false;
        $hasExistingFile = $album && $album->fotos->contains(fn ($f) => Storage::disk('public')->exists($f->file_path));

        if (!$album || !$hasExistingFile) {
            Storage::fake('public');
            Storage::disk('public')->put('galeri/contoh-hardening.jpg', 'dummy-image-content');

            $album = GaleriAlbum::create([
                'judul' => 'Album Uji Hardening ' . Str::random(5),
                'slug' => 'album-uji-hardening-' . Str::random(5),
                'status' => 'published',
                'user_id' => $this->komsos?->id ?? $this->admin?->id,
            ]);
            $album->fotos()->create([
                'file_path' => 'galeri/contoh-hardening.jpg',
                'caption' => 'Uji caption aman',
                'urutan' => 1,
            ]);
            $createdTemp = true;
        }

        try {
            $res = $this->get('/galeri/' . $album->slug);
            $res->assertStatus(200);
            $res->assertSee('js-lightbox-trigger', false);
            $res->assertSee('data-src=', false);
            $res->assertSee('data-caption=', false);
            $res->assertDontSee('onclick="openLightbox', false);
        } finally {
            if ($createdTemp) {
                $album->fotos()->delete();
                $album->delete();
            }
        }
    }

    public function test_berita_create_escapes_old_isi_in_textarea(): void
    {
        $this->assertNotNull($this->komsos);
        $kategori = KategoriBerita::first();
        $this->assertNotNull($kategori);

        $payload = '</textarea><script>window.__xssTest=1;</script>';

        $res = $this->actingAs($this->komsos)
            ->from(route('komsos.berita.create'))
            ->followingRedirects()
            ->post(route('komsos.berita.store'), [
                'judul' => '',
                'kategori_berita_id' => $kategori->id,
                'status' => 'draft',
                'isi' => $payload,
            ]);

        $res->assertStatus(200);
        $res->assertDontSee($payload, false);
        $res->assertSee('&lt;/textarea&gt;&lt;script&gt;', false);
    }

    public function test_simulate_error_is_forbidden_in_production_environment(): void
    {
        $this->assertNotNull($this->superAdmin);

        try {
            app()->detectEnvironment(fn () => 'production');
            $res = $this->withSession(['_token' => 'csrf-test-token'])
                ->actingAs($this->superAdmin)
                ->post(route('admin.audit_logs.simulate_error'), ['_token' => 'csrf-test-token']);
            $res->assertStatus(403);
        } finally {
            app()->detectEnvironment(fn () => 'testing');
        }
    }

    public function test_user_mass_assignment_protects_role_id_and_status_aktif(): void
    {
        $fillable = (new User())->getFillable();
        $this->assertNotContains('role_id', $fillable);
        $this->assertNotContains('status_aktif', $fillable);

        $this->assertNotNull($this->superAdmin);
        $komsosRole = Role::where('name', 'tim_komsos')->first();
        $this->assertNotNull($komsosRole);

        $testEmail = 'user.hardening.' . Str::random(6) . '@parokiwonosobo.org';

        try {
            $res = $this->actingAs($this->superAdmin)->post(route('admin.users.store'), [
                'role_id' => $komsosRole->id,
                'name' => 'Pengguna Uji Hardening',
                'email' => $testEmail,
                'password' => 'PasswordKuat2026!',
                'status_aktif' => '1',
            ]);
            $res->assertRedirect(route('admin.users.index'));

            $created = User::where('email', $testEmail)->first();
            $this->assertNotNull($created);
            $this->assertSame($komsosRole->id, $created->role_id);
            $this->assertTrue($created->status_aktif);
        } finally {
            $created = User::where('email', $testEmail)->first();
            if ($created) {
                $created->delete();
            }
            ActivityLog::where('description', 'like', "%{$testEmail}%")->delete();
        }
    }

    public function test_upload_image_validation_returns_custom_indonesian_error_message(): void
    {
        Storage::fake('public');
        $this->assertNotNull($this->komsos);

        $kategori = KategoriBerita::first();
        $this->assertNotNull($kategori);

        $nonImage = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $beritaRes = $this->actingAs($this->komsos)->post(route('komsos.berita.store'), [
            'judul' => 'Berita Uji Pesan Validasi',
            'kategori_berita_id' => $kategori->id,
            'isi' => 'Konten berita uji pesan validasi gambar.',
            'status' => 'draft',
            'gambar_sampul' => $nonImage,
        ]);
        $beritaRes->assertSessionHasErrors('gambar_sampul');
        $beritaError = session('errors')->first('gambar_sampul');
        $this->assertNotSame('validation.image', $beritaError);
        $this->assertStringContainsString('harus berupa gambar yang valid', $beritaError);

        $album = GaleriAlbum::first();
        $createdTempAlbum = false;
        if (!$album) {
            $album = GaleriAlbum::create([
                'judul' => 'Album Validasi ' . Str::random(5),
                'slug' => 'album-validasi-' . Str::random(5),
                'status' => 'draft',
                'user_id' => $this->komsos->id,
            ]);
            $createdTempAlbum = true;
        }

        try {
            $galeriRes = $this->actingAs($this->komsos)->post(route('komsos.galeri.upload', $album->id), [
                'foto' => $nonImage,
                'caption' => 'Uji validasi',
            ]);
            $galeriRes->assertSessionHasErrors('foto');
            $galeriError = session('errors')->first('foto');
            $this->assertNotSame('validation.image', $galeriError);
            $this->assertStringContainsString('harus berupa gambar yang valid', $galeriError);
        } finally {
            if ($createdTempAlbum) {
                $album->delete();
            }
        }
    }

    public function test_error_report_webhook_is_configured_via_config_services(): void
    {
        $this->assertArrayHasKey('error_report', config('services'));
        $this->assertArrayHasKey('webhook_url', config('services.error_report'));
    }

    public function test_komsos_can_archive_and_publish_galeri_album_and_archived_is_hidden_from_public(): void
    {
        $this->assertNotNull($this->komsos);

        $slug = 'album-arsip-uji-' . Str::random(6);
        $album = GaleriAlbum::create([
            'judul' => 'Album Arsip Uji',
            'slug' => $slug,
            'status' => 'published',
            'user_id' => $this->komsos->id,
        ]);

        try {
            $this->get('/galeri/' . $slug)->assertStatus(200);

            $archiveRes = $this->actingAs($this->komsos)
                ->from(route('komsos.galeri.index'))
                ->patch(route('komsos.galeri.toggle_status', $album->id));
            $archiveRes->assertRedirect(route('komsos.galeri.index'));
            $archiveRes->assertSessionHas('success');

            $this->assertSame('draft', $album->fresh()->status);
            $this->get('/galeri/' . $slug)->assertStatus(404);
            $this->get('/galeri')->assertDontSee($slug);

            $publishRes = $this->actingAs($this->komsos)
                ->from(route('komsos.galeri.show', $album->id))
                ->patch(route('komsos.galeri.toggle_status', $album->id));
            $publishRes->assertRedirect(route('komsos.galeri.show', $album->id));
            $publishRes->assertSessionHas('success');

            $this->assertSame('published', $album->fresh()->status);
            $this->get('/galeri/' . $slug)->assertStatus(200);
        } finally {
            $album->delete();
        }
    }

    public function test_komsos_can_delete_galeri_foto_and_removes_physical_file(): void
    {
        Storage::fake('public');
        $this->assertNotNull($this->komsos);

        $album = GaleriAlbum::create([
            'judul' => 'Album Hapus Foto ' . Str::random(5),
            'slug' => 'album-hapus-foto-' . Str::random(5),
            'status' => 'draft',
            'user_id' => $this->komsos->id,
        ]);

        Storage::disk('public')->put('galeri/foto-satuan.jpg', 'img-data');
        $foto = $album->fotos()->create([
            'file_path' => 'galeri/foto-satuan.jpg',
            'caption' => 'Foto yang akan dihapus',
            'urutan' => 1,
        ]);

        try {
            Storage::disk('public')->assertExists('galeri/foto-satuan.jpg');

            $res = $this->actingAs($this->komsos)
                ->delete(route('komsos.galeri.foto.destroy', $foto->id));
            $res->assertRedirect(route('komsos.galeri.show', $album->id));
            $res->assertSessionHas('success');

            $this->assertDatabaseMissing('galeri_fotos', ['id' => $foto->id]);
            Storage::disk('public')->assertMissing('galeri/foto-satuan.jpg');
        } finally {
            $album->fotos()->delete();
            $album->delete();
        }
    }

    public function test_komsos_can_delete_galeri_album_and_removes_all_physical_files(): void
    {
        Storage::fake('public');
        $this->assertNotNull($this->komsos);

        Storage::disk('public')->put('galeri/cover-album.jpg', 'cover-data');
        Storage::disk('public')->put('galeri/foto-1.jpg', 'foto-1-data');
        Storage::disk('public')->put('galeri/foto-2.jpg', 'foto-2-data');

        $album = GaleriAlbum::create([
            'judul' => 'Album Hapus Lengkap ' . Str::random(5),
            'slug' => 'album-hapus-lengkap-' . Str::random(5),
            'cover_foto' => 'galeri/cover-album.jpg',
            'status' => 'published',
            'user_id' => $this->komsos->id,
        ]);

        $foto1 = $album->fotos()->create(['file_path' => 'galeri/foto-1.jpg', 'urutan' => 1]);
        $foto2 = $album->fotos()->create(['file_path' => 'galeri/foto-2.jpg', 'urutan' => 2]);

        $res = $this->actingAs($this->komsos)
            ->delete(route('komsos.galeri.destroy', $album->id));
        $res->assertRedirect(route('komsos.galeri.index'));
        $res->assertSessionHas('success');

        $this->assertDatabaseMissing('galeri_albums', ['id' => $album->id]);
        $this->assertDatabaseMissing('galeri_fotos', ['id' => $foto1->id]);
        $this->assertDatabaseMissing('galeri_fotos', ['id' => $foto2->id]);
        Storage::disk('public')->assertMissing('galeri/cover-album.jpg');
        Storage::disk('public')->assertMissing('galeri/foto-1.jpg');
        Storage::disk('public')->assertMissing('galeri/foto-2.jpg');
    }

    public function test_komsos_galeri_views_avoid_inline_js_and_enforce_rbac(): void
    {
        $this->assertNotNull($this->komsos);
        $this->assertNotNull($this->admin);

        $album = GaleriAlbum::create([
            'judul' => 'Album CSP & RBAC ' . Str::random(5),
            'slug' => 'album-csp-rbac-' . Str::random(5),
            'status' => 'published',
            'user_id' => $this->komsos->id,
        ]);

        try {
            // RBAC: guest cannot toggle or delete
            $this->patch(route('komsos.galeri.toggle_status', $album->id))->assertRedirect(route('login'));
            $this->delete(route('komsos.galeri.destroy', $album->id))->assertRedirect(route('login'));

            $indexRes = $this->actingAs($this->komsos)->get(route('komsos.galeri.index'));
            $indexRes->assertStatus(200);
            $indexRes->assertSee('data-confirm=', false);
            $indexRes->assertDontSee('onclick=', false);
            $indexRes->assertDontSee('onsubmit=', false);

            $showRes = $this->actingAs($this->komsos)->get(route('komsos.galeri.show', $album->id));
            $showRes->assertStatus(200);
            $showRes->assertSee('data-confirm=', false);
            $showRes->assertDontSee('onclick=', false);
            $showRes->assertDontSee('onsubmit=', false);

            // RBAC: non-komsos role cannot toggle or delete
            $this->actingAs($this->admin)->patch(route('komsos.galeri.toggle_status', $album->id))->assertStatus(403);
            $this->actingAs($this->admin)->delete(route('komsos.galeri.destroy', $album->id))->assertStatus(403);
        } finally {
            $album->delete();
        }
    }
}
