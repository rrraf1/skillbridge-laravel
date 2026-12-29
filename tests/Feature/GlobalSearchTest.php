<?php

namespace Tests\Feature;

use App\Models\CompanyProfile;
use App\Models\JobVacancy;
use App\Models\LearningModule;
use App\Models\Portfolio;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_student_searches_open_eligible_jobs_major_modules_and_own_portfolios(): void
    {
        $student = $this->makeStudent();
        $company = $this->makeCompany();

        $vacancy = $company->companyProfile->jobVacancies()->create([
            'title' => 'Laravel Developer',
            'description' => 'Membangun aplikasi web.',
            'location' => 'Bandung',
            'major_required' => 'RPL',
            'is_active' => true,
        ]);
        $this->createVacancy($company, ['title' => 'Lowongan TKJ', 'major_required' => 'TKJ']);
        $this->createVacancy($company, ['title' => 'Laravel Nonaktif', 'is_active' => false]);

        $module = LearningModule::create([
            'slug' => 'rpl-laravel-search',
            'title' => 'Laravel untuk Pemula',
            'description' => 'Belajar membangun aplikasi Laravel.',
            'major' => 'RPL',
            'skill' => 'Laravel',
            'points_xp_total' => 100,
            'order_index' => 1,
        ]);
        LearningModule::create([
            'slug' => 'tkj-laravel-search',
            'title' => 'Laravel untuk TKJ',
            'description' => 'Materi Laravel yang tidak relevan.',
            'major' => 'TKJ',
            'skill' => 'Laravel',
            'points_xp_total' => 100,
            'order_index' => 2,
        ]);

        Portfolio::create([
            'user_id' => $student->id,
            'title' => 'Proyek Web Siswa',
            'description' => 'Proyek milik siswa.',
            'tech_stack' => ['Laravel'],
        ]);
        $otherStudent = $this->makeStudent();
        Portfolio::create([
            'user_id' => $otherStudent->id,
            'title' => 'Proyek Web Pribadi',
            'description' => 'Proyek milik siswa lain.',
            'tech_stack' => ['Laravel'],
        ]);

        $response = $this->actingAs($student)->get(route('search', ['q' => 'Laravel']));

        $response->assertOk()
            ->assertSee($vacancy->title)
            ->assertDontSee('Lowongan TKJ')
            ->assertDontSee('Laravel Nonaktif')
            ->assertSee($module->title)
            ->assertDontSee('Laravel untuk TKJ')
            ->assertSee('Proyek Web Siswa')
            ->assertDontSee('Proyek Web Pribadi');
    }

    public function test_empty_keyword_shows_prompt_without_returning_all_records(): void
    {
        $student = $this->makeStudent();
        $this->createVacancy($this->makeCompany(), ['title' => 'Lowongan Ada']);

        $response = $this->actingAs($student)->get(route('search', ['q' => '   ']));

        $response->assertOk()
            ->assertSee('Masukkan Kata Kunci')
            ->assertDontSee('Lowongan Ada');
        $this->assertTrue($response->viewData('jobs')->isEmpty());
        $this->assertTrue($response->viewData('modules')->isEmpty());
        $this->assertTrue($response->viewData('portfolios')->isEmpty());
    }

    public function test_search_validates_keyword_length(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)->get(route('search', ['q' => str_repeat('a', 101)]))
            ->assertSessionHasErrors('q');
    }

    public function test_search_is_only_available_to_students(): void
    {
        $this->get(route('search'))->assertRedirect(route('login'));

        $company = $this->makeCompany();
        $this->actingAs($company)->get(route('search'))->assertForbidden();
    }

    public function test_each_result_type_has_separate_pagination_and_preserves_keyword(): void
    {
        $student = $this->makeStudent();
        $company = $this->makeCompany();

        for ($index = 1; $index <= 11; $index++) {
            $this->createVacancy($company, ['title' => 'Searchable Developer '.$index]);
            LearningModule::create([
                'slug' => 'searchable-module-'.$index,
                'title' => 'Searchable module '.$index,
                'description' => 'Developer learning material.',
                'major' => 'RPL',
                'skill' => 'Developer',
                'points_xp_total' => 100,
                'order_index' => $index,
            ]);
            Portfolio::create([
                'user_id' => $student->id,
                'title' => 'Searchable portfolio '.$index,
                'description' => 'Developer project.',
                'tech_stack' => ['PHP'],
            ]);
        }

        $response = $this->actingAs($student)->get(route('search', ['q' => 'Searchable']));
        $jobs = $response->viewData('jobs');
        $modules = $response->viewData('modules');
        $portfolios = $response->viewData('portfolios');

        $this->assertTrue($jobs->hasPages());
        $this->assertTrue($modules->hasPages());
        $this->assertTrue($portfolios->hasPages());
        $this->assertStringContainsString('q=Searchable', $jobs->url(2));
        $this->assertStringContainsString('jobs_page=2', $jobs->url(2));
        $this->assertStringContainsString('modules_page=2', $modules->url(2));
        $this->assertStringContainsString('portfolios_page=2', $portfolios->url(2));
    }

    private function makeStudent(): User
    {
        $user = User::factory()->create([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create([
            'user_id' => $user->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
        ]);

        return $user->fresh();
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
            'company_name' => 'Perusahaan Uji '.$user->id,
            'industry' => 'Teknologi',
            'location' => 'Bandung',
        ]);

        return $user->fresh();
    }

    private function createVacancy(User $company, array $overrides = []): JobVacancy
    {
        return $company->companyProfile->jobVacancies()->create(array_merge([
            'title' => 'Lowongan Searchable',
            'description' => 'Posisi developer untuk pencarian.',
            'location' => 'Bandung',
            'major_required' => 'all',
            'is_active' => true,
        ], $overrides));
    }
}
