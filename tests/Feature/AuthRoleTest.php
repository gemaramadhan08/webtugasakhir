<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_visiting_root_redirects_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_authenticated_user_visiting_root_redirects_to_their_dashboard(): void
    {
        $manajer = User::create([
            'name' => 'Manajer Test',
            'email' => 'manajer_root@test.com',
            'password' => bcrypt('password'),
            'role' => 'manajer',
        ]);

        $response = $this->actingAs($manajer)->get('/');
        $response->assertRedirect(route('manajer.dashboard'));
    }

    public function test_authenticated_user_visiting_login_redirects_to_their_dashboard(): void
    {
        $manajer = User::create([
            'name' => 'Manajer Test',
            'email' => 'manajer_login@test.com',
            'password' => bcrypt('password'),
            'role' => 'manajer',
        ]);

        $response = $this->actingAs($manajer)->get('/login');
        $response->assertRedirect(route('manajer.dashboard'));
    }

    public function test_admin_can_login_and_redirects_to_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_manajer_can_login_and_redirects_to_manajer_dashboard(): void
    {
        $manajer = User::create([
            'name' => 'Manajer User',
            'email' => 'manajer@test.com',
            'password' => bcrypt('password'),
            'role' => 'manajer',
        ]);

        $response = $this->post('/login', [
            'email' => 'manajer@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('manajer.dashboard'));
        $this->assertAuthenticatedAs($manajer);
    }

    public function test_karyawan_can_login_and_redirects_to_karyawan_dashboard(): void
    {
        $karyawan = User::create([
            'name' => 'Karyawan User',
            'email' => 'karyawan@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $response = $this->post('/login', [
            'email' => 'karyawan@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('karyawan.dashboard'));
        $this->assertAuthenticatedAs($karyawan);
    }

    public function test_karyawan_cannot_access_admin_dashboard(): void
    {
        $karyawan = User::create([
            'name' => 'Karyawan User',
            'email' => 'karyawan2@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $response = $this->actingAs($karyawan)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_nonaktif_user_cannot_login(): void
    {
        User::create([
            'name' => 'Nonaktif User',
            'email' => 'nonaktif@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
            'status' => 'nonaktif',
        ]);

        $response = $this->post('/login', [
            'email' => 'nonaktif@test.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_update_own_profile_and_password(): void
    {
        $user = User::create([
            'name' => 'Nama Lama',
            'email' => 'profil@test.com',
            'password' => bcrypt('password123'),
            'role' => 'karyawan',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'nomor_telepon' => '08123450000',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'nomor_telepon' => '08123450000',
        ]);

        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass123', $user->fresh()->password));
    }
}
