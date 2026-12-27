<?php

namespace Tests\Feature;

use App\Models\SchoolProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_login_from_profile(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_student_cannot_update_school_or_company_profile(): void
    {
        $student = $this->makeUser('student');

        $this->actingAs($student)
            ->put(route('profile.school.update'), ['name' => 'Test'])
            ->assertForbidden();

        $this->actingAs($student)
            ->put(route('profile.company.update'), ['name' => 'Test'])
            ->assertForbidden();
    }

    public function test_student_can_update_profile_and_upload_avatar_to_storage(): void
    {
        Storage::fake('public');
        $student = $this->makeUser('student');

        $response = $this->actingAs($student)->put(route('profile.student.update'), [
            'name' => 'Rizky Update',
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'skills_text' => 'PHP, Laravel, MySQL',
            'employment_status' => 'seeking',
            'bio' => 'Siap bekerja.',
            'avatar' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $student->refresh();
        $this->assertNotNull($student->avatar_path);
        Storage::disk('public')->assertExists($student->avatar_path);

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $student->id,
            'major' => 'RPL',
            'city' => 'Kota Bandung',
        ]);
    }

    public function test_school_name_must_be_unique_across_different_schools(): void
    {
        $otherUser = $this->makeUser('school');
        SchoolProfile::create([
            'user_id' => $otherUser->id,
            'school_name' => 'SMK Negeri 1 Bandung',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
        ]);

        $school = $this->makeUser('school');
        $this->actingAs($school)->put(route('profile.school.update'), [
            'name' => 'Admin Sekolah B',
            'school_name' => 'SMK Negeri 1 Bandung',
            'province' => 'Jawa Barat',
            'city' => 'Cimahi',
        ])->assertSessionHasErrors('school_name');
    }

    public function test_company_can_update_own_profile_but_cannot_access_student_endpoint(): void
    {
        $company = $this->makeUser('company');

        $this->actingAs($company)
            ->put(route('profile.student.update'), ['name' => 'Blocked'])
            ->assertForbidden();

        $this->actingAs($company)->put(route('profile.company.update'), [
            'name' => 'HR Nusantara',
            'company_name' => 'PT Nusantara Tech',
            'industry' => 'Software',
            'location' => 'Bandung',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('company_profiles', [
            'user_id' => $company->id,
            'company_name' => 'PT Nusantara Tech',
        ]);
    }

    public function test_invalid_avatar_file_is_rejected(): void
    {
        Storage::fake('public');
        $student = $this->makeUser('student');

        $this->actingAs($student)->put(route('profile.student.update'), [
            'name' => 'Rizky',
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
            'employment_status' => 'seeking',
            'avatar' => UploadedFile::fake()->create('malicious.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('avatar');
    }

    public function test_profile_completed_middleware_redirects_incomplete_student(): void
    {
        \Illuminate\Support\Facades\Route::middleware(['web', 'auth', 'profile.completed'])
            ->get('/_test-protected', fn () => response('OK'));

        $incomplete = $this->makeUser('student');
        $this->actingAs($incomplete)
            ->get('/_test-protected')
            ->assertRedirect(route('profile.edit'));

        StudentProfile::create([
            'user_id' => $incomplete->id,
            'major' => 'TKJ',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
        ]);

        $this->actingAs($incomplete->fresh())
            ->get('/_test-protected')
            ->assertOk()
            ->assertSee('OK');
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->create([
            'username' => $role.'_'.uniqid(),
            'role' => $role,
        ]);
        $user->assignRole($role);

        return $user;
    }
}