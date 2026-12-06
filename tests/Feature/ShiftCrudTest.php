<?php

namespace Tests\Feature;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $karyawan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->karyawan = User::create([
            'name' => 'Karyawan User',
            'email' => 'karyawan@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
    }

    public function test_admin_can_view_shifts_index(): void
    {
        Shift::create([
            'nama_shift' => 'Shift Normal',
            'jam_masuk' => '08:00',
            'jam_pulang' => '17:00',
            'toleransi_menit' => 15,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.shifts.index'));
        $response->assertStatus(200);
        $response->assertSee('Shift Normal');
    }

    public function test_admin_can_create_new_shift(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.shifts.store'), [
            'nama_shift' => 'Shift Malam',
            'jam_masuk' => '22:00',
            'jam_pulang' => '06:00',
            'toleransi_menit' => 10,
            'keterangan' => 'Shift malam security',
        ]);

        $response->assertRedirect(route('admin.shifts.index'));
        $this->assertDatabaseHas('shifts', [
            'nama_shift' => 'Shift Malam',
            'toleransi_menit' => 10,
        ]);
    }

    public function test_admin_can_update_shift(): void
    {
        $shift = Shift::create([
            'nama_shift' => 'Shift Lama',
            'jam_masuk' => '08:00',
            'jam_pulang' => '17:00',
            'toleransi_menit' => 15,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.shifts.update', $shift->id), [
            'nama_shift' => 'Shift Diperbarui',
            'jam_masuk' => '09:00',
            'jam_pulang' => '18:00',
            'toleransi_menit' => 20,
        ]);

        $response->assertRedirect(route('admin.shifts.index'));
        $this->assertDatabaseHas('shifts', [
            'id' => $shift->id,
            'nama_shift' => 'Shift Diperbarui',
            'toleransi_menit' => 20,
        ]);
    }

    public function test_admin_can_delete_unused_shift(): void
    {
        $shift = Shift::create([
            'nama_shift' => 'Shift Hapus',
            'jam_masuk' => '08:00',
            'jam_pulang' => '17:00',
            'toleransi_menit' => 15,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.shifts.destroy', $shift->id));
        $response->assertRedirect(route('admin.shifts.index'));
        $this->assertDatabaseMissing('shifts', ['id' => $shift->id]);
    }

    public function test_karyawan_cannot_access_shifts(): void
    {
        $response = $this->actingAs($this->karyawan)->get(route('admin.shifts.index'));
        $response->assertStatus(403);
    }
}
