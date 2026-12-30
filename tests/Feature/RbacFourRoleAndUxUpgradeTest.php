<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AgendaKegiatan;
use App\Models\AuditLog;
use App\Models\Berita;
use App\Models\KategoriBerita;
use App\Models\Lingkungan;
use App\Models\Pastor;
use App\Models\PastorPelayanan;
use App\Models\SejarahParoki;
use App\Models\Stasi;
use App\Models\User;
use App\Models\WartaParoki;
use Illuminate\Support\Str;
use Tests\TestCase;

class RbacFourRoleAndUxUpgradeTest extends TestCase
{
    protected ?User $superAdmin = null;
    protected ?User $sekretariat = null;
    protected ?User $romo = null;
    protected ?User $komsos = null;
    protected ?User $omk = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('email', 'superadmin@parokiwonosobo.org')->first();
        $this->sekretariat = User::whereHas('role', fn ($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->romo = User::whereHas('role', fn ($q) => $q->where('name', 'romo_paroki'))->first();
        $this->komsos = User::where('email', 'komsos@parokiwonosobo.org')->first();
        $this->omk = User::where('email', 'omk@parokiwonosobo.org')->first();
    }

    public function test_four_role_accounts_and_komsos_omk_separation_exist(): void
    {
        $this->assertNotNull($this->superAdmin);
        $this->assertSame('super_admin', $this->superAdmin->role->name);

        $this->assertNotNull($this->sekretariat);
        $this->assertSame('admin_sekretariat', $this->sekretariat->role->name);

        $this->assertNotNull($this->romo);
        $this->assertSame('romo_paroki', $this->romo->role->name);

        $this->assertNotNull($this->komsos);
        $this->assertSame('tim_komsos', $this->komsos->role->name);

        $this->assertNotNull($this->omk);
        $this->assertSame('tim_komsos', $this->omk->role->name);
        $this->assertNotSame($this->komsos->id, $this->omk->id);
    }

    public function test_sekretariat_is_forbidden_from_users_and_audit_logs(): void
    {
        $this->assertNotNull($this->sekretariat);

        $this->actingAs($this->sekretariat)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($this->sekretariat)->post(route('admin.users.store'), [])->assertStatus(403);
        $this->actingAs($this->sekretariat)->put(route('admin.users.update', 1), [])->assertStatus(403);
        $this->actingAs($this->sekretariat)->post(route('admin.users.toggle', 1))->assertStatus(403);

        $this->actingAs($this->sekretariat)->get(route('admin.audit_logs'))->assertStatus(403);
        $this->actingAs($this->sekretariat)->post(route('admin.audit_logs.resolve_error', 1))->assertStatus(403);
        $this->actingAs($this->sekretariat)->post(route('admin.audit_logs.simulate_error'))->assertStatus(403);
    }

    public function test_super_admin_has_exclusive_and_full_override_access(): void
    {
        $this->assertNotNull($this->superAdmin);

        $routes = [
            route('dashboard.index'),
            route('admin.users.index'),
            route('admin.audit_logs'),
            route('admin.jadwal.index'),
            route('admin.agenda.index'),
            route('admin.warta.index'),
            route('master.profil'),
            route('master.pastor.index'),
            route('master.kategorial.index'),
            route('romo.renungan.index'),
            route('komsos.berita.index'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($this->superAdmin)->get($url)->assertStatus(200);
        }
    }

    public function test_romo_has_read_only_access_on_pantauan_modules_and_403_on_writes(): void
    {
        $this->assertNotNull($this->romo);

        // Read-Only GET returns 200 and hides write buttons/modals
        $agendaRes = $this->actingAs($this->romo)->get(route('admin.agenda.index'));
        $agendaRes->assertStatus(200);
        $agendaRes->assertSee('Mode Pantauan (Read-Only)');
        $agendaRes->assertDontSee('Tambah Agenda');
        $agendaRes->assertDontSee('modalEditAgenda', false);

        $wartaRes = $this->actingAs($this->romo)->get(route('admin.warta.index'));
        $wartaRes->assertStatus(200);
        $wartaRes->assertSee('Mode Pantauan (Read-Only)');
        $wartaRes->assertDontSee('Unggah Warta Paroki');
        $wartaRes->assertDontSee('modalEditWarta', false);

        $lingRes = $this->actingAs($this->romo)->get(route('master.lingkungan.index'));
        $lingRes->assertStatus(200);
        $lingRes->assertSee('Mode Pantauan (Read-Only)');
        $lingRes->assertDontSee('Simpan', false);

        $stasiRes = $this->actingAs($this->romo)->get(route('master.stasi.index'));
        $stasiRes->assertStatus(200);
        $stasiRes->assertSee('Mode Pantauan (Read-Only)');
        $stasiRes->assertDontSee('Simpan', false);

        $agendaId = AgendaKegiatan::value('id') ?? 1;
        $wartaId = WartaParoki::value('id') ?? 1;
        $lingId = Lingkungan::value('id') ?? 1;
        $stasiId = Stasi::value('id') ?? 1;

        // Write operations MUST return 403 Forbidden for Romo
        $this->actingAs($this->romo)->post(route('admin.agenda.store'), [])->assertStatus(403);
        $this->actingAs($this->romo)->put(route('admin.agenda.update', $agendaId), [])->assertStatus(403);
        $this->actingAs($this->romo)->delete(route('admin.agenda.destroy', $agendaId))->assertStatus(403);

        $this->actingAs($this->romo)->post(route('admin.warta.store'), [])->assertStatus(403);
        $this->actingAs($this->romo)->put(route('admin.warta.update', $wartaId), [])->assertStatus(403);
        $this->actingAs($this->romo)->delete(route('admin.warta.destroy', $wartaId))->assertStatus(403);

        $this->actingAs($this->romo)->put(route('master.lingkungan.update', $lingId), [])->assertStatus(403);
        $this->actingAs($this->romo)->put(route('master.stasi.update', $stasiId), [])->assertStatus(403);
    }

    public function test_omk_and_komsos_accounts_log_distinct_user_identities(): void
    {
        $this->assertNotNull($this->omk);
        $kategori = KategoriBerita::first();
        $this->assertNotNull($kategori);

        $judul = 'Liputan OMK Terpisah ' . Str::random(6);
        $berita = null;

        try {
            $res = $this->actingAs($this->omk)->post(route('komsos.berita.store'), [
                'judul' => $judul,
                'kategori_berita_id' => $kategori->id,
                'ringkasan' => 'Ringkasan aktivitas OMK',
                'isi' => 'Isi berita dibuat oleh akun OMK terpisah.',
                'status' => 'draft',
            ]);
            $res->assertRedirect(route('komsos.berita.index'));

            $berita = Berita::where('judul', $judul)->first();
            $this->assertNotNull($berita);
            $this->assertSame($this->omk->id, $berita->user_id);

            $this->assertDatabaseHas('audit_logs', [
                'user_id' => $this->omk->id,
                'aksi' => 'CREATE',
                'entitas' => 'Berita',
                'entitas_id' => $berita->id,
            ]);

            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $this->omk->id,
                'user_name' => $this->omk->name,
                'event' => 'CREATE',
                'module' => 'Berita',
            ]);
        } finally {
            if ($berita) {
                AuditLog::where('entitas', 'Berita')->where('entitas_id', $berita->id)->delete();
                ActivityLog::where('user_id', $this->omk->id)->where('description', 'like', "%{$judul}%")->delete();
                $berita->delete();
            }
        }
    }

    public function test_organisasi_kategorial_displays_spaces_instead_of_underscores(): void
    {
        $this->assertNotNull($this->sekretariat);

        $dashRes = $this->actingAs($this->sekretariat)->get(route('master.kategorial.index'));
        $dashRes->assertStatus(200);
        $dashRes->assertSee('PWK SANTA MONIKA');
        $dashRes->assertSee('LEGIO MARIAE');
        $dashRes->assertDontSee('PWK_SANTA_MONIKA');
        $dashRes->assertDontSee('LEGIO_MARIAE');

        $pubRes = $this->get(route('public.profil'));
        $pubRes->assertStatus(200);
        $pubRes->assertSee('PWK SANTA MONIKA');
        $pubRes->assertSee('LEGIO MARIAE');
        $pubRes->assertDontSee('PWK_SANTA_MONIKA');
        $pubRes->assertDontSee('LEGIO_MARIAE');
    }

    public function test_public_pastor_hides_empty_service_history_and_renders_when_present(): void
    {
        $this->assertNotNull($this->sekretariat);

        $pastorNoHistory = null;
        $pastorWithHistory = null;

        try {
            $pastorNoHistory = Pastor::create([
                'nama_lengkap' => 'Rm. Tanpa Riwayat ' . Str::random(5),
                'gelar_sebutan' => 'Romo',
                'tahun_mulai' => 2024,
                'tahun_selesai' => null,
            ]);

            $pastorWithHistory = Pastor::create([
                'nama_lengkap' => 'Rm. Dengan Riwayat ' . Str::random(5),
                'gelar_sebutan' => 'Romo',
                'tahun_mulai' => 2020,
                'tahun_selesai' => null,
            ]);

            PastorPelayanan::create([
                'pastor_id' => $pastorWithHistory->id,
                'jabatan' => 'Pastor Kepala Paroki Uji',
                'tahun_mulai' => 2020,
                'tahun_selesai' => null,
            ]);

            $pubRes = $this->get(route('public.pastor'));
            $pubRes->assertStatus(200);
            $pubRes->assertSee($pastorNoHistory->nama_lengkap);
            $pubRes->assertSee($pastorWithHistory->nama_lengkap);
            $pubRes->assertSee('Pastor Kepala Paroki Uji');
            $pubRes->assertDontSee('Riwayat masa bakti sedang diverifikasi sekretariat.');

            $html = $pubRes->getContent();
            $posNoHistory = strpos($html, $pastorNoHistory->nama_lengkap);
            $posWithHistory = strpos($html, $pastorWithHistory->nama_lengkap);
            $this->assertNotFalse($posNoHistory);
            $this->assertNotFalse($posWithHistory);

            // Slice HTML of the first card (up to next card) and verify NO "Riwayat Periode Pelayanan:" appears in it
            $nextCardMarker = strpos($html, '<div class="card-paroki"', $posNoHistory);
            $noHistoryCardSlice = $nextCardMarker !== false
                ? substr($html, $posNoHistory, $nextCardMarker - $posNoHistory)
                : substr($html, $posNoHistory);
            $this->assertStringNotContainsString('Riwayat Periode Pelayanan:', $noHistoryCardSlice);

            $adminPastorRes = $this->actingAs($this->sekretariat)->get(route('master.pastor.index'));
            $adminPastorRes->assertStatus(200);
            $adminPastorRes->assertSee('Riwayat Periode Jabatan (Opsional)');
        } finally {
            if ($pastorWithHistory) {
                $pastorWithHistory->pelayanans()->delete();
                $pastorWithHistory->delete();
            }
            if ($pastorNoHistory) {
                $pastorNoHistory->delete();
            }
        }
    }

    public function test_password_eye_toggle_and_four_role_notice_render_without_inline_handlers(): void
    {
        $this->assertNotNull($this->superAdmin);

        $loginRes = $this->get(route('login'));
        $loginRes->assertStatus(200);
        $loginRes->assertSee('data-password-toggle', false);
        $loginRes->assertSee('fa-eye', false);
        $loginRes->assertSee('Super Admin, Sekretariat, Romo Paroki, dan Komsos / OMK');
        $loginRes->assertDontSee('onclick=', false);

        $usersRes = $this->actingAs($this->superAdmin)->get(route('admin.users.index'));
        $usersRes->assertStatus(200);
        $usersRes->assertSee('data-password-toggle', false);
        $usersRes->assertSee('data-target="password"', false);
        $usersRes->assertSee('data-target="edit_user_password"', false);
        $usersRes->assertDontSee('onclick=', false);
    }

    public function test_sejarah_timeline_and_48_pastors_are_seeded_accurately(): void
    {
        $sejarahs = SejarahParoki::orderBy('urutan', 'asc')->get();
        $this->assertCount(11, $sejarahs);
        $this->assertSame('9 Agustus 1932', $sejarahs->first()->tahun);
        $this->assertSame('Hari Jadi Paroki Wonosobo', $sejarahs->first()->judul_peristiwa);
        $this->assertSame('2003', $sejarahs->last()->tahun);
        $this->assertSame('Renovasi Pastoran & Aula Pertemuan', $sejarahs->last()->judul_peristiwa);

        $pastors = Pastor::ordered()->get();
        $this->assertCount(48, $pastors);

        $activeNames = Pastor::whereNull('tahun_selesai')
            ->orderBy('tahun_mulai', 'asc')
            ->pluck('nama_lengkap')
            ->all();
        $this->assertSame([
            'Rm. Matius Widyolestari, MSC',
            'Rm. Paulus Edi Nugroho, MSC',
        ], $activeNames);

        $this->assertTrue($pastors->every(fn ($p) => $p->gelar_sebutan === 'Romo'));
        $this->assertSame(0, PastorPelayanan::count());

        $pubPastor = $this->get(route('public.pastor'));
        $pubPastor->assertStatus(200);
        $pubPastor->assertSee('Rm. Paulus Edi Nugroho, MSC');
        $pubPastor->assertSee('Rm. Matius Widyolestari, MSC');
        $pubPastor->assertSee('Rm. Dr. C. Damman, MSC');
        $pubPastor->assertDontSee('Riwayat Periode Pelayanan:');
    }
}
