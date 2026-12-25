<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Pastor;
use App\Models\User;
use Illuminate\Support\Str;
use Tests\TestCase;

class PastorServicePeriodTest extends TestCase
{
    protected ?User $admin = null;
    protected ?User $komsos = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::whereHas('role', fn ($q) => $q->where('name', 'admin_sekretariat'))->first();
        $this->komsos = User::whereHas('role', fn ($q) => $q->where('name', 'tim_komsos'))->first();
    }

    public function test_pastor_model_formats_periode_pelayanan_and_orders_active_first(): void
    {
        $pPastOld = Pastor::create([
            'nama_lengkap' => 'Rm. Lama ' . Str::random(4),
            'tahun_mulai' => 2010,
            'tahun_selesai' => 2015,
        ]);
        $pPastNew = Pastor::create([
            'nama_lengkap' => 'Rm. Menengah ' . Str::random(4),
            'tahun_mulai' => 2016,
            'tahun_selesai' => 2021,
        ]);
        $pActiveOld = Pastor::create([
            'nama_lengkap' => 'Rm. Aktif Lama ' . Str::random(4),
            'tahun_mulai' => 2020,
            'tahun_selesai' => null,
        ]);
        $pActiveNew = Pastor::create([
            'nama_lengkap' => 'Rm. Aktif Baru ' . Str::random(4),
            'tahun_mulai' => 2023,
            'tahun_selesai' => null,
        ]);

        try {
            $this->assertSame('2023 – Sekarang', $pActiveNew->periode_pelayanan);
            $this->assertSame('2016 – 2021', $pPastNew->periode_pelayanan);
            $this->assertTrue($pActiveNew->isMasihMenjabat());
            $this->assertFalse($pPastNew->isMasihMenjabat());

            $orderedIds = Pastor::ordered()
                ->whereIn('id', [$pPastOld->id, $pPastNew->id, $pActiveOld->id, $pActiveNew->id])
                ->pluck('id')
                ->all();

            $this->assertSame([
                $pActiveNew->id,
                $pActiveOld->id,
                $pPastNew->id,
                $pPastOld->id,
            ], $orderedIds);
        } finally {
            Pastor::whereIn('id', [$pPastOld->id, $pPastNew->id, $pActiveOld->id, $pActiveNew->id])->delete();
        }
    }

    public function test_admin_can_create_and_update_pastor_service_period_and_renders_on_dashboard_and_public(): void
    {
        $this->assertNotNull($this->admin);
        $name = 'Rm. Yohanes Uji ' . Str::random(5);
        $pastor = null;

        try {
            $storeRes = $this->actingAs($this->admin)->post(route('master.pastor.store'), [
                'nama_lengkap' => $name,
                'gelar_sebutan' => 'Romo',
                'tahun_mulai' => 2021,
                'tahun_selesai' => '',
                'keterangan' => 'Pastor Kepala Uji',
            ]);
            $storeRes->assertRedirect(route('master.pastor.index'));

            $pastor = Pastor::where('nama_lengkap', $name)->first();
            $this->assertNotNull($pastor);
            $this->assertSame(2021, $pastor->tahun_mulai);
            $this->assertNull($pastor->tahun_selesai);

            $dashRes = $this->actingAs($this->admin)->get(route('master.pastor.index'));
            $dashRes->assertStatus(200);
            $dashRes->assertSee('2021 – Sekarang');
            $dashRes->assertDontSee('onclick=', false);

            $pubRes = $this->get(route('public.pastor'));
            $pubRes->assertStatus(200);
            $pubRes->assertSee($name);
            $pubRes->assertSee('2021 – Sekarang');

            $updateRes = $this->actingAs($this->admin)->put(route('master.pastor.update', $pastor->id), [
                'nama_lengkap' => $name,
                'gelar_sebutan' => 'Romo',
                'tahun_mulai' => 2016,
                'tahun_selesai' => 2021,
                'keterangan' => 'Pindah tugas paroki lain',
            ]);
            $updateRes->assertRedirect(route('master.pastor.index'));

            $pastor->refresh();
            $this->assertSame(2016, $pastor->tahun_mulai);
            $this->assertSame(2021, $pastor->tahun_selesai);
            $this->assertSame('2016 – 2021', $pastor->periode_pelayanan);
        } finally {
            if ($pastor) {
                AuditLog::where('entitas', 'Pastor')->where('entitas_id', $pastor->id)->delete();
                $pastor->delete();
            }
        }
    }

    public function test_pastor_validation_rejects_invalid_year_range_with_indonesian_message(): void
    {
        $this->assertNotNull($this->admin);

        $res = $this->actingAs($this->admin)->post(route('master.pastor.store'), [
            'nama_lengkap' => 'Rm. Validasi Tahun',
            'gelar_sebutan' => 'Romo',
            'tahun_mulai' => 2022,
            'tahun_selesai' => 2019,
        ]);

        $res->assertSessionHasErrors('tahun_selesai');
        $this->assertSame(
            'Tahun selesai tidak boleh lebih kecil dari tahun mulai.',
            session('errors')->first('tahun_selesai')
        );

        $minYearRes = $this->actingAs($this->admin)->post(route('master.pastor.store'), [
            'nama_lengkap' => 'Rm. Validasi Min Tahun',
            'tahun_mulai' => 1925,
        ]);
        $minYearRes->assertSessionHasErrors('tahun_mulai');
    }

    public function test_non_admin_cannot_create_or_update_pastor(): void
    {
        $pastor = Pastor::create([
            'nama_lengkap' => 'Rm. RBAC Uji ' . Str::random(4),
            'tahun_mulai' => 2022,
            'tahun_selesai' => null,
        ]);

        try {
            $this->post(route('master.pastor.store'), [
                'nama_lengkap' => 'Guest Attempt',
                'tahun_mulai' => 2022,
            ])->assertRedirect(route('login'));

            if ($this->komsos) {
                $this->actingAs($this->komsos)->post(route('master.pastor.store'), [
                    'nama_lengkap' => 'Komsos Attempt',
                    'tahun_mulai' => 2022,
                ])->assertStatus(403);

                $this->actingAs($this->komsos)->put(route('master.pastor.update', $pastor->id), [
                    'nama_lengkap' => 'Komsos Update',
                    'tahun_mulai' => 2022,
                ])->assertStatus(403);
            }
        } finally {
            $pastor->delete();
        }
    }
}
