<?php

namespace Tests\Feature;

use App\Models\Presensi;
use App\Models\QrToken;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresensiQrTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $manajer;
    private User $karyawan;
    private Shift $shift;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shift = Shift::create([
            'nama_shift' => 'Shift Reguler',
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '17:00:00',
            'toleransi_menit' => 15,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin_qr@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->manajer = User::create([
            'name' => 'Manajer Test',
            'email' => 'manajer_qr@test.com',
            'password' => bcrypt('password'),
            'role' => 'manajer',
            'status' => 'aktif',
        ]);

        $this->karyawan = User::create([
            'name' => 'Karyawan QR',
            'email' => 'karyawan_qr@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
            'shift_id' => $this->shift->id,
            'status' => 'aktif',
        ]);
    }

    public function test_admin_can_open_kiosk_and_refresh_qr_token(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.presensi.kiosk'));
        $response->assertStatus(200);
        $this->assertDatabaseCount('qr_tokens', 1);

        $refresh = $this->actingAs($this->admin)->postJson(route('admin.presensi.kiosk.refresh'));
        $refresh->assertStatus(200)->assertJsonStructure(['token', 'expires_at', 'recent_scans']);
        $this->assertDatabaseCount('qr_tokens', 2);
    }

    public function test_karyawan_cannot_access_admin_kiosk_or_monitoring(): void
    {
        $this->actingAs($this->karyawan)->get(route('admin.presensi.kiosk'))->assertStatus(403);
        $this->actingAs($this->karyawan)->get(route('admin.presensi.index'))->assertStatus(403);
        $this->actingAs($this->karyawan)->get(route('manajer.presensi.index'))->assertStatus(403);
    }

    public function test_karyawan_scan_valid_qr_before_tolerance_records_tepat_waktu(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-06 08:10:00'));

        $qr = QrToken::generateToken($this->admin->id);

        $response = $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), [
            'token' => $qr->token,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'action' => 'masuk',
            ]);

        $this->assertDatabaseHas('presensis', [
            'user_id' => $this->karyawan->id,
            'status' => 'tepat_waktu',
            'terlambat_menit' => 0,
            'metode_masuk' => 'qr_scan',
        ]);
        $this->assertEquals(
            '2026-12-06',
            Presensi::where('user_id', $this->karyawan->id)->first()->tanggal->toDateString()
        );

        Carbon::setTestNow();
    }

    public function test_karyawan_scan_valid_qr_after_tolerance_records_terlambat(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-06 08:30:00'));

        $qr = QrToken::generateToken($this->admin->id);

        $response = $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), [
            'token' => $qr->token,
        ]);

        $response->assertStatus(200)->assertJson(['success' => true, 'action' => 'masuk']);

        $this->assertDatabaseHas('presensis', [
            'user_id' => $this->karyawan->id,
            'status' => 'terlambat',
            'terlambat_menit' => 30,
        ]);
        $this->assertEquals(
            '2026-12-06',
            Presensi::where('user_id', $this->karyawan->id)->first()->tanggal->toDateString()
        );

        Carbon::setTestNow();
    }

    public function test_karyawan_second_scan_same_day_records_clock_out_and_third_is_blocked(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-06 07:55:00'));
        $qr = QrToken::generateToken($this->admin->id);

        $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), ['token' => $qr->token])
            ->assertStatus(200)
            ->assertJson(['action' => 'masuk']);

        Carbon::setTestNow(Carbon::parse('2026-12-06 17:05:00'));
        $qr2 = QrToken::generateToken($this->admin->id);

        $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), ['token' => $qr2->token])
            ->assertStatus(200)
            ->assertJson(['action' => 'pulang']);

        $presensi = Presensi::where('user_id', $this->karyawan->id)->first();
        $this->assertEquals('17:05:00', $presensi->jam_pulang);
        $this->assertEquals('qr_scan', $presensi->metode_pulang);

        // Third scan blocked
        $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), ['token' => $qr2->token])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        Carbon::setTestNow();
    }

    public function test_karyawan_scan_expired_or_invalid_qr_is_rejected(): void
    {
        $expired = QrToken::create([
            'token' => 'ATELIER-EXPIRE',
            'tipe' => 'auto',
            'expires_at' => now()->subMinute(),
            'is_active' => true,
        ]);

        $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), ['token' => $expired->token])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->actingAs($this->karyawan)->postJson(route('karyawan.presensi.scan'), ['token' => 'ATELIER-INVALID'])
            ->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    public function test_karyawan_can_use_manual_fallback_attendance(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-06 08:05:00'));

        $response = $this->actingAs($this->karyawan)->post(route('karyawan.presensi.manual'), [
            'catatan' => 'Kamera laptop bermasalah',
        ]);

        $response->assertRedirect(route('karyawan.presensi.index'));
        $this->assertDatabaseHas('presensis', [
            'user_id' => $this->karyawan->id,
            'metode_masuk' => 'manual',
            'catatan' => 'Kamera laptop bermasalah',
        ]);

        Carbon::setTestNow();
    }

    public function test_admin_and_manajer_can_view_monitoring_and_export_csv(): void
    {
        Presensi::create([
            'user_id' => $this->karyawan->id,
            'shift_id' => $this->shift->id,
            'tanggal' => '2026-12-06',
            'jam_masuk' => '07:55:00',
            'status' => 'tepat_waktu',
            'terlambat_menit' => 0,
            'metode_masuk' => 'qr_scan',
        ]);

        $this->actingAs($this->admin)->get(route('admin.presensi.index'))
            ->assertStatus(200)
            ->assertSee('Karyawan QR');

        $this->actingAs($this->manajer)->get(route('manajer.presensi.index'))
            ->assertStatus(200)
            ->assertSee('Karyawan QR');

        $csvAdmin = $this->actingAs($this->admin)->get(route('admin.presensi.export'));
        $csvAdmin->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csvAdmin->headers->get('Content-Type'));
    }

    public function test_admin_can_create_and_edit_manual_presensi_and_view_print_report(): void
    {
        $this->actingAs($this->admin)->post(route('admin.presensi.store'), [
            'user_id' => $this->karyawan->id,
            'tanggal' => '2026-12-05',
            'jam_masuk' => '08:05',
            'jam_pulang' => '17:00',
            'status' => 'tepat_waktu',
            'terlambat_menit' => 0,
            'catatan' => 'Input admin test',
        ])->assertRedirect(route('admin.presensi.index'));

        $presensi = Presensi::where('user_id', $this->karyawan->id)->first();
        $this->assertNotNull($presensi);
        $this->assertEquals('admin_manual', $presensi->metode_masuk);

        $this->actingAs($this->admin)->put(route('admin.presensi.update', $presensi->id), [
            'jam_masuk' => '08:20',
            'jam_pulang' => '17:15',
            'status' => 'terlambat',
            'terlambat_menit' => 20,
            'catatan' => 'Dikoreksi admin',
        ])->assertRedirect(route('admin.presensi.index'));

        $this->assertDatabaseHas('presensis', [
            'id' => $presensi->id,
            'status' => 'terlambat',
            'terlambat_menit' => 20,
            'catatan' => 'Dikoreksi admin',
        ]);

        // Laporan Cetak PDF/Print untuk Admin & Manajer
        $this->actingAs($this->admin)->get(route('admin.presensi.print', ['bulan' => '2026-12']))
            ->assertStatus(200)
            ->assertSee('Karyawan QR');

        $this->actingAs($this->manajer)->get(route('manajer.presensi.print', ['bulan' => '2026-12']))
            ->assertStatus(200)
            ->assertSee('Karyawan QR');

        // Detail Karyawan menampilkan riwayat presensi
        $this->actingAs($this->admin)->get(route('admin.karyawan.show', $this->karyawan->id))
            ->assertStatus(200)
            ->assertSee('Riwayat Presensi Terbaru');
    }
}
