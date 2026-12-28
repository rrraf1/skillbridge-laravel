<?php

namespace Tests\Feature;

use App\Models\Cv;
use App\Models\Portfolio;
use App\Models\SchoolProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResumeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('resume.index'))->assertRedirect(route('login'));
        $this->get(route('resume.print'))->assertRedirect(route('login'));
        $this->put(route('resume.save'), [])->assertRedirect(route('login'));
    }

    public function test_non_student_cannot_access_resume(): void
    {   
        $company = User::factory()->createOne(['username' => 'company_'.uniqid(), 'role' => 'company']);
        $company->assignRole('company');

        $this->actingAs($company)->get(route('resume.index'))->assertForbidden();
        $this->actingAs($company)->get(route('resume.print'))->assertForbidden();
        $this->actingAs($company)->put(route('resume.save'), [])->assertForbidden();
    }

    public function test_index_prefills_from_student_profile_and_portfolios_without_saving(): void
    {
        $schoolUser = User::factory()->createOne(['username' => 'school_'.uniqid(), 'role' => 'school']);
        $schoolUser->assignRole('school');
        $school = SchoolProfile::create([
            'user_id' => $schoolUser->id,
            'school_name' => 'SMK Negeri 1 Bandung',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
        ]);

        $student = $this->makeStudent([
            'school_id' => $school->id,
            'skills' => ['PHP', 'Laravel'],
        ]);

        Portfolio::create([
            'user_id' => $student->id,
            'title' => 'Aplikasi Kasir Mini',
            'description' => 'Sistem kasir berbasis web.',
            'tech_stack' => ['Laravel', 'MySQL'],
        ]);

        $this->actingAs($student)
            ->get(route('resume.index'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('SMK Negeri 1 Bandung')
            ->assertSee('Aplikasi Kasir Mini')
            ->assertSee('PHP, Laravel');

        $this->assertDatabaseCount('cvs', 0);
    }

    public function test_student_can_save_and_update_single_cv_with_clean_json(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->put(route('resume.save'), [
                'full_name' => 'Febry Kaisar',
                'email' => 'febry@example.com',
                'phone' => '081234567890',
                'address' => 'Bandung, Jawa Barat',
                'major' => 'RPL',
                'summary' => 'Siap berkontribusi sebagai Junior Web Developer.',
                'skills_text' => 'PHP, Laravel, MySQL, Laravel ',
                'education' => [
                    ['school' => 'SMKN 1 Bandung', 'major' => 'RPL', 'year' => '2023 - 2026'],
                    ['school' => '', 'major' => '', 'year' => ''],
                ],
                'experience' => [
                    ['role' => 'PKL Backend', 'company' => 'PT Nusantara Tech', 'period' => '2025', 'description' => 'Membangun REST API.'],
                ],
                'projects' => [
                    ['name' => 'SkillBridge', 'tech' => 'Laravel, Bootstrap', 'description' => 'Platform karier SMK.'],
                ],
            ])
            ->assertRedirect(route('resume.index'))
            ->assertSessionHas('success');

        $cv = Cv::where('user_id', $student->id)->firstOrFail();

        $this->assertSame(['PHP', 'Laravel', 'MySQL'], $cv->skills);
        $this->assertCount(1, $cv->education);
        $this->assertSame('SMKN 1 Bandung', $cv->education[0]['school']);

        // Update ulang harus memperbarui baris yang sama, bukan membuat duplikat
        $this->actingAs($student)
            ->put(route('resume.save'), [
                'full_name' => 'Febry Kaisar Updated',
                'email' => 'febry@example.com',
                'major' => 'RPL',
                'skills_text' => '',
            ])
            ->assertRedirect(route('resume.index'));

        $this->assertDatabaseCount('cvs', 1);
        $this->assertSame('Febry Kaisar Updated', $cv->fresh()->full_name);
        $this->assertSame([], $cv->fresh()->skills);
    }

    public function test_validation_rejects_invalid_fields_and_incomplete_rows(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->put(route('resume.save'), [
                'full_name' => '',
                'email' => 'bukan-email',
                'major' => 'MM',
                'experience' => [
                    ['role' => '', 'company' => 'PT Contoh', 'period' => '2025', 'description' => ''],
                ],
            ])
            ->assertSessionHasErrors(['full_name', 'email', 'major', 'experience.0.role']);

        $this->assertDatabaseCount('cvs', 0);
    }

    public function test_print_requires_saved_cv_and_escapes_html_output(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->get(route('resume.print'))
            ->assertRedirect(route('resume.index'))
            ->assertSessionHas('warning');

        $xss = '<script>alert("xss")</script>';

        Cv::create([
            'user_id' => $student->id,
            'full_name' => $student->name,
            'email' => $student->email,
            'major' => 'RPL',
            'summary' => $xss,
            'skills' => ['Laravel'],
            'education' => [['school' => 'SMKN 1 Bandung', 'major' => 'RPL', 'year' => '2026']],
            'experience' => [['role' => 'PKL', 'company' => 'Mitra', 'period' => '2025']],
            'projects' => [['name' => 'Proyek Seeder', 'tech' => 'PHP']],
        ]);

       $this->actingAs($student->fresh())
            ->get(route('resume.print'))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee('SMKN 1 Bandung')
            ->assertSee('Proyek Seeder')
            ->assertDontSee($xss, false)
            ->assertSee(e($xss), false);
    }
    public function test_student_cannot_overwrite_another_students_cv_via_user_id_payload(): void
    {
        $owner = $this->makeStudent();
        $intruder = $this->makeStudent();

        Cv::create([
            'user_id' => $owner->id,
            'full_name' => 'Nama Asli Owner',
            'email' => $owner->email,
            'major' => 'RPL',
        ]);

        $this->actingAs($intruder)
            ->put(route('resume.save'), [
                'user_id' => $owner->id,
                'full_name' => 'Nama Intruder',
                'email' => $intruder->email,
                'major' => 'TKJ',
            ])
            ->assertRedirect(route('resume.index'));

        $this->assertSame('Nama Asli Owner', $owner->fresh()->cv->full_name);
        $this->assertSame('Nama Intruder', $intruder->fresh()->cv->full_name);
    }

    // ---------------------------------------------------------------- helpers

    private function makeStudent(array $profileOverrides = []): User
    {
        $user = User::factory()->createOne([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create(array_merge([
            'user_id' => $user->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'skills' => [],
            'employment_status' => 'seeking',
            'xp' => 0,
            'level' => 1,
        ], $profileOverrides));

        return $user;
    }
}