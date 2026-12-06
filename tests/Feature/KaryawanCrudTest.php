<?php

namespace Tests\Feature;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaryawanCrudTest extends TestCase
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
            'name' => 'Karyawan Biasa',
            'email' => 'karyawan@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
    }

    public function test_admin_can_view_karyawan_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.karyawan.index'));
        $response->assertStatus(200);
        $response->assertSee('Karyawan Biasa');
    }

    public function test_admin_can_create_new_karyawan(): void
    {
        $shift = Shift::create([
            'nama_shift' => 'Shift Pagi',
            'jam_masuk' => '07:00',
            'jam_pulang' => '15:00',
            'toleransi_menit' => 10,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.karyawan.store'), [
            'name' => 'Doni Kusuma',
            'email' => 'doni@test.com',
            'password' => 'password123',
            'role' => 'karyawan',
            'nomor_telepon' => '081233445566',
            'jabatan' => 'Back-end Developer',
            'shift_id' => $shift->id,
            'status' => 'aktif',
            'tanggal_bergabung' => '2026-01-01',
        ]);

        $response->assertRedirect(route('admin.karyawan.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Doni Kusuma',
            'email' => 'doni@test.com',
            'jabatan' => 'Back-end Developer',
        ]);
    }

    public function test_admin_can_view_karyawan_detail(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.karyawan.show', $this->karyawan->id));
        $response->assertStatus(200);
        $response->assertSee($this->karyawan->email);
    }

    public function test_admin_can_update_karyawan(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.karyawan.update', $this->karyawan->id), [
            'name' => 'Karyawan Diedit',
            'email' => 'karyawan@test.com',
            'role' => 'karyawan',
            'jabatan' => 'Senior Developer',
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('admin.karyawan.index'));
        $this->assertDatabaseHas('users', [
            'id' => $this->karyawan->id,
            'name' => 'Karyawan Diedit',
            'jabatan' => 'Senior Developer',
        ]);
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.karyawan.destroy', $this->admin->id));
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_delete_another_karyawan(): void
    {
        $response = $this->actingAs($this->admin)->delete(route('admin.karyawan.destroy', $this->karyawan->id));
        $response->assertRedirect(route('admin.karyawan.index'));
        $this->assertDatabaseMissing('users', ['id' => $this->karyawan->id]);
    }
}
