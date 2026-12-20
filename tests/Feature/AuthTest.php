<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_user_can_register_with_valid_data_and_hashed_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'username' => 'budi_smk',
            'email' => 'budi@smk.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@smk.sch.id')->first();
        $this->assertNotNull($user);
        $this->assertSame('budi_smk', $user->username);
        $this->assertSame('student', $user->role);
        $this->assertTrue($user->hasRole('student'));
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_rejects_duplicate_email_or_username_and_admin_role(): void
    {
        User::factory()->create([
            'username' => 'existing_user',
            'email' => 'existing@smk.sch.id',
        ]);

        $dupEmail = $this->post('/register', [
            'name' => 'Another User',
            'username' => 'new_user',
            'email' => 'existing@smk.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);
        $dupEmail->assertSessionHasErrors('email');

        $dupUsername = $this->post('/register', [
            'name' => 'Another User',
            'username' => 'existing_user',
            'email' => 'new@smk.sch.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);
        $dupUsername->assertSessionHasErrors('username');

        $adminAttempt = $this->post('/register', [
            'name' => 'Hacker',
            'username' => 'hacker01',
            'email' => 'hacker@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);
        $adminAttempt->assertSessionHasErrors('role');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'siswa@smk.sch.id',
            'password' => Hash::make('secret123'),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        $login = $this->post('/login', [
            'email' => 'siswa@smk.sch.id',
            'password' => 'secret123',
        ]);
        $login->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $logout = $this->post('/logout');
        $logout->assertRedirect(route('landing'));
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'siswa@smk.sch.id',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'siswa@smk.sch.id',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_protected_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}