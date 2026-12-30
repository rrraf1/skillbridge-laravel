<?php

namespace Tests\Feature;

use App\Models\Badge;
use App\Models\LearningModule;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminRoleAndMasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_non_admin_roles_receive_forbidden_on_roles_and_master_data_routes(): void
    {
        $schoolRole = Role::findByName('school', 'web');
        $module = LearningModule::create([
            'slug' => 'rpl-test',
            'title' => 'Modul Test',
            'major' => 'RPL',
            'skill' => 'PHP',
            'points_xp_total' => 200,
            'order_index' => 1,
        ]);
        $badge = Badge::create([
            'slug' => 'badge-test',
            'name' => 'Badge Test',
            'description' => 'Deskripsi',
            'icon_name' => 'award',
            'requirement_type' => 'missions_completed',
            'requirement_count' => 1,
        ]);

        foreach (['student', 'school', 'company'] as $role) {
            $actor = $this->makeUser($role);

            $this->actingAs($actor)->get(route('admin.roles.index'))->assertForbidden();
            $this->actingAs($actor)->put(route('admin.roles.update', $schoolRole), [])->assertForbidden();
            $this->actingAs($actor)->get(route('admin.master.index'))->assertForbidden();
            $this->actingAs($actor)->get(route('admin.master.modules.create'))->assertForbidden();
            $this->actingAs($actor)->post(route('admin.master.modules.store'), [])->assertForbidden();
            $this->actingAs($actor)->delete(route('admin.master.modules.destroy', $module))->assertForbidden();
            $this->actingAs($actor)->post(route('admin.master.badges.store'), [])->assertForbidden();
            $this->actingAs($actor)->delete(route('admin.master.badges.destroy', $badge))->assertForbidden();
        }
    }

    public function test_admin_can_update_role_permissions_using_spatie(): void
    {
        $admin = $this->makeUser('admin');
        $schoolRole = Role::findByName('school', 'web');

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Manajemen Role & Permission');

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $schoolRole), [
                'permissions' => ['view school dashboard', 'view tracer study', 'manage own profile'],
            ])
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('success');

        $schoolRole->refresh();
        $this->assertTrue($schoolRole->hasPermissionTo('view tracer study'));
        $this->assertFalse($schoolRole->hasPermissionTo('export tracer'));
    }

    public function test_admin_cannot_remove_core_permissions_from_admin_role(): void
    {
        $admin = $this->makeUser('admin');
        $adminRole = Role::findByName('admin', 'web');

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $adminRole), [
                'permissions' => ['manage own profile'],
            ])
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('error');

        $adminRole->refresh();
        $this->assertTrue($adminRole->hasPermissionTo('view admin dashboard'));
        $this->assertTrue($adminRole->hasPermissionTo('manage users'));
        $this->assertTrue($adminRole->hasPermissionTo('manage roles'));
    }

    public function test_role_permission_update_validates_unknown_permission(): void
    {
        $admin = $this->makeUser('admin');
        $companyRole = Role::findByName('company', 'web');

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $companyRole), [
                'permissions' => ['nonexistent permission'],
            ])
            ->assertSessionHasErrors('permissions.0');
    }

    public function test_admin_can_crud_learning_modules(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->post(route('admin.master.modules.store'), [
                'title' => 'REST API Dasar',
                'slug' => '',
                'major' => 'RPL',
                'skill' => 'REST API',
                'points_xp_total' => 400,
                'order_index' => 6,
                'description' => 'Membuat endpoint JSON aman.',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'modules']))
            ->assertSessionHas('success');

        $module = LearningModule::where('slug', 'rest-api-dasar')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.master.index', ['tab' => 'modules', 'q' => 'REST API', 'major' => 'RPL']))
            ->assertOk()
            ->assertSee('REST API Dasar');

        // Duplicate slug rejected
        $this->actingAs($admin)
            ->post(route('admin.master.modules.store'), [
                'title' => 'Modul Duplikat',
                'slug' => 'rest-api-dasar',
                'major' => 'RPL',
                'skill' => 'API',
                'points_xp_total' => 100,
                'order_index' => 7,
            ])
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->put(route('admin.master.modules.update', $module), [
                'title' => 'REST API Lanjutan',
                'slug' => 'rest-api-lanjutan',
                'major' => 'TKJ',
                'skill' => 'HTTP',
                'points_xp_total' => 500,
                'order_index' => 2,
                'description' => 'Diperbarui.',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'modules']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('learning_modules', [
            'id' => $module->id,
            'slug' => 'rest-api-lanjutan',
            'major' => 'TKJ',
            'points_xp_total' => 500,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.master.modules.destroy', $module))
            ->assertRedirect(route('admin.master.index', ['tab' => 'modules']))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('learning_modules', ['id' => $module->id]);
    }

    public function test_admin_can_crud_badges(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->post(route('admin.master.badges.store'), [
                'name' => 'Juara Wawancara',
                'slug' => '',
                'icon_name' => 'mic',
                'requirement_type' => 'interviews_completed',
                'requirement_count' => 3,
                'description' => 'Menyelesaikan 3 simulasi wawancara.',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'badges']))
            ->assertSessionHas('success');

        $badge = Badge::where('slug', 'juara-wawancara')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.master.index', ['tab' => 'badges', 'q' => 'Juara']))
            ->assertOk()
            ->assertSee('Juara Wawancara');

        $this->actingAs($admin)
            ->put(route('admin.master.badges.update', $badge), [
                'name' => 'Master Wawancara',
                'slug' => 'master-wawancara',
                'icon_name' => 'star',
                'requirement_type' => 'interviews_completed',
                'requirement_count' => 5,
                'description' => 'Menyelesaikan 5 simulasi wawancara.',
            ])
            ->assertRedirect(route('admin.master.index', ['tab' => 'badges']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('badges', [
            'id' => $badge->id,
            'slug' => 'master-wawancara',
            'requirement_count' => 5,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.master.badges.destroy', $badge))
            ->assertRedirect(route('admin.master.index', ['tab' => 'badges']))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('badges', ['id' => $badge->id]);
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
