<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\JobVacancy;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyJobVacancyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_company_can_create_view_update_toggle_and_delete_own_vacancy(): void
    {
        $company = $this->makeCompany();

        $this->actingAs($company)->post(route('company.jobs.store'), [
            'title' => 'Junior Laravel Developer',
            'description' => 'Membangun aplikasi web bersama tim.',
            'requirements_text' => "Menguasai PHP\nMemahami Git",
            'location' => 'Bandung',
            'salary_range' => 'Rp 4.000.000 - Rp 5.000.000',
            'major_required' => 'RPL',
            'deadline_at' => now()->addDays(30)->toDateString(),
        ])->assertRedirect(route('company.jobs.index'))
            ->assertSessionHas('success');

        $vacancy = JobVacancy::firstOrFail();
        $this->assertSame(['Menguasai PHP', 'Memahami Git'], $vacancy->requirements);

        $this->actingAs($company)->get(route('company.jobs.index'))
            ->assertOk()
            ->assertSee('Junior Laravel Developer');

        $this->actingAs($company)->get(route('company.jobs.show', $vacancy))
            ->assertOk()
            ->assertSee('Menguasai PHP');

        $this->actingAs($company)->put(route('company.jobs.update', $vacancy), [
            'title' => 'Laravel Developer',
            'description' => 'Mengembangkan aplikasi web.',
            'requirements_text' => "PHP\nLaravel",
            'location' => 'Jakarta',
            'major_required' => 'all',
        ])->assertRedirect(route('company.jobs.show', $vacancy));

        $this->assertDatabaseHas('job_vacancies', [
            'id' => $vacancy->id,
            'title' => 'Laravel Developer',
            'location' => 'Jakarta',
        ]);

        $this->actingAs($company)->patch(route('company.jobs.status', $vacancy))
            ->assertRedirect(route('company.jobs.show', $vacancy));
        $this->assertDatabaseHas('job_vacancies', ['id' => $vacancy->id, 'is_active' => false]);

        $this->actingAs($company)->patch(route('company.jobs.status', $vacancy));
        $this->assertDatabaseHas('job_vacancies', ['id' => $vacancy->id, 'is_active' => true]);

        $this->actingAs($company)->delete(route('company.jobs.destroy', $vacancy))
            ->assertRedirect(route('company.jobs.index'));
        $this->assertDatabaseMissing('job_vacancies', ['id' => $vacancy->id]);
    }

    public function test_company_cannot_access_or_change_another_company_vacancy(): void
    {
        $firstCompany = $this->makeCompany();
        $otherCompany = $this->makeCompany();
        $vacancy = $this->createVacancy($otherCompany);

        $this->actingAs($firstCompany)->get(route('company.jobs.show', $vacancy))->assertForbidden();
        $this->actingAs($firstCompany)->get(route('company.jobs.edit', $vacancy))->assertForbidden();
        $this->actingAs($firstCompany)->put(route('company.jobs.update', $vacancy), [
            'title' => 'Lowongan Uji',
            'description' => 'Deskripsi lowongan untuk pengujian.',
            'location' => 'Bandung',
            'major_required' => 'RPL',
        ])->assertForbidden();
        $this->actingAs($firstCompany)->patch(route('company.jobs.status', $vacancy))->assertForbidden();
        $this->actingAs($firstCompany)->delete(route('company.jobs.destroy', $vacancy))->assertForbidden();

        $this->assertDatabaseHas('job_vacancies', [
            'id' => $vacancy->id,
            'company_id' => $otherCompany->companyProfile->id,
        ]);
    }

    public function test_only_company_role_can_access_company_vacancies(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $student->assignRole('student');

        $this->actingAs($student)->get(route('company.jobs.index'))->assertForbidden();
    }

    public function test_vacancy_fields_are_validated(): void
    {
        $company = $this->makeCompany();

        $this->actingAs($company)->post(route('company.jobs.store'), [
            'title' => '',
            'description' => '',
            'requirements_text' => str_repeat("Syarat\n", 31),
            'location' => '',
            'major_required' => 'invalid',
            'deadline_at' => now()->subDay()->toDateString(),
        ])->assertSessionHasErrors([
            'title',
            'description',
            'requirements',
            'location',
            'major_required',
            'deadline_at',
        ]);

        $this->assertDatabaseCount('job_vacancies', 0);
    }

    private function makeCompany(): User
    {
        $user = User::factory()->create([
            'username' => 'company_'.uniqid(),
            'role' => 'company',
        ]);
        $user->assignRole('company');

        CompanyProfile::create([
            'user_id' => $user->id,
            'company_name' => 'SkillBridge Company '.$user->id,
            'industry' => 'Teknologi',
            'location' => 'Bandung',
        ]);

        return $user->fresh();
    }

    private function createVacancy(User $company): JobVacancy
    {
        return $company->companyProfile->jobVacancies()->create([
            'title' => 'Lowongan Uji',
            'description' => 'Deskripsi lowongan untuk pengujian.',
            'requirements' => ['PHP'],
            'location' => 'Bandung',
            'major_required' => 'RPL',
        ]);
    }
}
