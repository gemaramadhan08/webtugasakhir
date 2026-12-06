<?php

namespace Tests\Feature;

use App\Models\PengajuanIzin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanIzinCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $karyawan;
    private User $manajer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->karyawan = User::create([
            'name' => 'Karyawan Satu',
            'email' => 'karyawan@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $this->manajer = User::create([
            'name' => 'Manajer Satu',
            'email' => 'manajer@test.com',
            'password' => bcrypt('password'),
            'role' => 'manajer',
        ]);
    }

    public function test_karyawan_can_view_own_izin_list(): void
    {
        PengajuanIzin::create([
            'user_id' => $this->karyawan->id,
            'jenis' => 'cuti',
            'tanggal_mulai' => '2026-12-01',
            'tanggal_selesai' => '2026-12-03',
            'alasan' => 'Libur tahunan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->karyawan)->get(route('karyawan.izin.index'));
        $response->assertStatus(200);
        $response->assertSee('Libur tahunan');
    }

    public function test_karyawan_can_create_leave_request(): void
    {
        $response = $this->actingAs($this->karyawan)->post(route('karyawan.izin.store'), [
            'jenis' => 'izin',
            'tanggal_mulai' => '2026-12-05',
            'tanggal_selesai' => '2026-12-05',
            'alasan' => 'Urusan perbankan',
        ]);

        $response->assertRedirect(route('karyawan.izin.index'));
        $this->assertDatabaseHas('pengajuan_izins', [
            'user_id' => $this->karyawan->id,
            'jenis' => 'izin',
            'status' => 'pending',
        ]);
    }

    public function test_karyawan_can_edit_pending_leave_request(): void
    {
        $izin = PengajuanIzin::create([
            'user_id' => $this->karyawan->id,
            'jenis' => 'izin',
            'tanggal_mulai' => '2026-12-05',
            'tanggal_selesai' => '2026-12-05',
            'alasan' => 'Alasan awal',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->karyawan)->put(route('karyawan.izin.update', $izin->id), [
            'jenis' => 'sakit',
            'tanggal_mulai' => '2026-12-05',
            'tanggal_selesai' => '2026-12-06',
            'alasan' => 'Sakit flu berat',
        ]);

        $response->assertRedirect(route('karyawan.izin.index'));
        $this->assertDatabaseHas('pengajuan_izins', [
            'id' => $izin->id,
            'jenis' => 'sakit',
            'alasan' => 'Sakit flu berat',
        ]);
    }

    public function test_karyawan_can_cancel_pending_leave_request(): void
    {
        $izin = PengajuanIzin::create([
            'user_id' => $this->karyawan->id,
            'jenis' => 'izin',
            'tanggal_mulai' => '2026-12-05',
            'tanggal_selesai' => '2026-12-05',
            'alasan' => 'Batal izin',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->karyawan)->delete(route('karyawan.izin.destroy', $izin->id));
        $response->assertRedirect(route('karyawan.izin.index'));
        $this->assertDatabaseMissing('pengajuan_izins', ['id' => $izin->id]);
    }

    public function test_manajer_can_approve_leave_request(): void
    {
        $izin = PengajuanIzin::create([
            'user_id' => $this->karyawan->id,
            'jenis' => 'cuti',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-12',
            'alasan' => 'Cuti keluarga',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->manajer)->patch(route('manajer.izin.status', $izin->id), [
            'status' => 'disetujui',
            'catatan_manajer' => 'Disetujui manajer',
        ]);

        $response->assertRedirect(route('manajer.izin.index'));
        $this->assertDatabaseHas('pengajuan_izins', [
            'id' => $izin->id,
            'status' => 'disetujui',
            'disetujui_oleh' => $this->manajer->id,
            'catatan_manajer' => 'Disetujui manajer',
        ]);

        // Verifikasi sinkronisasi otomatis ke tabel presensis untuk 3 hari (10, 11, 12 Des)
        $this->assertEquals(
            3,
            \App\Models\Presensi::where('user_id', $this->karyawan->id)->where('status', 'izin')->count()
        );
    }
}
