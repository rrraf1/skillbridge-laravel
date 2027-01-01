<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_admin_users(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
    }

    public function test_non_admin_roles_receive_forbidden_on_admin_users_routes(): void
    {
        $target = $this->makeUser('student');

        foreach (['student', 'school', 'company'] as $role) {
            $actor = $this->makeUser($role);

            $this->actingAs($actor)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($actor)->get(route('admin.users.create'))->assertForbidden();
            $this->actingAs($actor)->post(route('admin.users.store'), [])->assertForbidden();
            $this->actingAs($actor)->get(route('admin.users.edit', $target))->assertForbidden();
            $this->actingAs($actor)->put(route('admin.users.update', $target), [])->assertForbidden();
            $this->actingAs($actor)->delete(route('admin.users.destroy', $target))->assertForbidden();
        }
    }

    public function test_admin_can_list_search_and_filter_users(): void
    {
        $admin = $this->makeUser('admin');
        $student = User::factory()->createOne([
            'name' => 'Andi Pratama',
            'username' => 'andi_rpl',
            'email' => 'andi@test.local',
            'role' => 'student',
        ]);
        $student->assignRole('student');

        $company = User::factory()->createOne([
            'name' => 'PT Maju Jaya',
            'username' => 'maju_jaya',
            'email' => 'hr@majujaya.local',
            'role' => 'company',
        ]);
        $company->assignRole('company');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'Andi']))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertDontSee('PT Maju Jaya');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'company']))
            ->assertOk()
            ->assertSee('PT Maju Jaya')
            ->assertDontSee('Andi Pratama');
    }

    public function test_admin_can_create_user_with_hashed_password_and_synced_spatie_role(): void
    {
        $admin = $this->makeUser('admin');

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Siti Aminah',
            'username' => 'Siti_TKJ',
            'email' => 'SITI@EXAMPLE.TEST',
            'role' => 'school',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $created = User::where('email', 'siti@example.test')->firstOrFail();
        $this->assertSame('siti_tkj', $created->username);
        $this->assertSame('school', $created->role);
        $this->assertTrue($created->hasRole('school'));
        $this->assertTrue(Hash::check('rahasia123', $created->password));
    }

    public function test_create_user_validates_unique_email_and_username_and_password_confirmation(): void
    {
        $admin = $this->makeUser('admin');
        $existing = $this->makeUser('student');

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Duplikat',
            'username' => $existing->username,
            'email' => $existing->email,
            'role' => 'student',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['username', 'email', 'password']);
    }

    public function test_admin_can_update_user_without_changing_password_and_sync_role(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student');
        $oldHash = $student->password;

        $this->actingAs($admin)->put(route('admin.users.update', $student), [
            'name' => 'Nama Baru',
            'username' => $student->username,
            'email' => $student->email,
            'role' => 'company',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $student->refresh();
        $this->assertSame('Nama Baru', $student->name);
        $this->assertSame('company', $student->role);
        $this->assertTrue($student->hasRole('company'));
        $this->assertFalse($student->hasRole('student'));
        $this->assertSame($oldHash, $student->password);
    }

    public function test_admin_cannot_delete_self_or_revoke_own_admin_role(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => $admin->email,
                'role' => 'student',
            ])
            ->assertSessionHas('error');

        $admin->refresh();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->hasRole('admin'));
    }

    public function test_admin_can_delete_other_user(): void
    {
        $admin = $this->makeUser('admin');
        $other = $this->makeUser('student');

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $other))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $other->id]);
    }

    public function test_admin_profile_page_displays_logout_button_and_dashboard_link(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Buka Dashboard Admin')
            ->assertSee('Keluar')
            ->assertSee(route('logout'), false);
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->createOne([
            'username' => $role.'_'.uniqid(),
            'role' => $role,
        ]);
        $user->assignRole($role);

        return $user;
    }
}
