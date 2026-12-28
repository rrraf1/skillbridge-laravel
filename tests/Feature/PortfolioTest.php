<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('portfolio.index'))->assertRedirect(route('login'));
        $this->get(route('portfolio.create'))->assertRedirect(route('login'));
    }

    public function test_non_student_cannot_access_portfolio(): void
    {
        $company = User::factory()->createOne(['username' => 'company_'.uniqid(), 'role' => 'company']);
        $company->assignRole('company');

        $this->actingAs($company)->get(route('portfolio.index'))->assertForbidden();
        $this->actingAs($company)->get(route('portfolio.create'))->assertForbidden();
        $this->actingAs($company)->post(route('portfolio.store'), [])->assertForbidden();
    }

    public function test_index_shows_empty_state_and_only_lists_own_portfolios(): void
    {
        $studentA = $this->makeStudent();
        $studentB = $this->makeStudent();

        $this->actingAs($studentA)
            ->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('Portofolio Masih Kosong');

        Portfolio::create([
            'user_id' => $studentA->id,
            'title' => 'Proyek Siswa A',
            'description' => 'Deskripsi proyek A.',
        ]);

        Portfolio::create([
            'user_id' => $studentB->id,
            'title' => 'Proyek Rahasia Siswa B',
            'description' => 'Deskripsi proyek B.',
        ]);

        $this->actingAs($studentA)
            ->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('Proyek Siswa A')
            ->assertDontSee('Proyek Rahasia Siswa B');
    }

    public function test_student_can_create_portfolio_with_image_upload_and_deduplicated_tech_stack(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->post(route('portfolio.store'), [
                'title' => 'Aplikasi Kasir UMKM',
                'description' => 'Sistem kasir berbasis web dengan laporan penjualan harian.',
                'tech_stack_text' => 'PHP, Laravel, MySQL, Laravel ',
                'project_url' => 'https://demo.example.com',
                'repo_url' => 'https://github.com/example/kasir',
                'image' => UploadedFile::fake()->image('kasir.png', 640, 480),
            ])
            ->assertRedirect(route('portfolio.index'))
            ->assertSessionHas('success');

        $portfolio = Portfolio::where('user_id', $student->id)->firstOrFail();

        $this->assertSame(['PHP', 'Laravel', 'MySQL'], $portfolio->tech_stack);
        $this->assertNotNull($portfolio->image_path);
        Storage::disk('public')->assertExists($portfolio->image_path);
    }

    public function test_student_can_create_portfolio_without_image_or_urls(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($student)
            ->post(route('portfolio.store'), [
                'title' => 'Topologi VLAN Lab',
                'description' => 'Dokumentasi konfigurasi VLAN di ruang praktikum.',
            ])
            ->assertRedirect(route('portfolio.index'));

        $this->assertDatabaseHas('portfolios', [
            'user_id' => $student->id,
            'title' => 'Topologi VLAN Lab',
            'image_path' => null,
        ]);
    }

    public function test_invalid_images_and_unsafe_urls_are_rejected(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();

        foreach ([
            UploadedFile::fake()->create('file.pdf', 100, 'application/pdf'),
            UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml'),
            UploadedFile::fake()->image('big.jpg')->size(2500),
        ] as $badFile) {
            $this->actingAs($student)
                ->post(route('portfolio.store'), [
                    'title' => 'Uji File',
                    'description' => 'Deskripsi uji.',
                    'image' => $badFile,
                ])
                ->assertSessionHasErrors('image');
        }

        $this->actingAs($student)
            ->post(route('portfolio.store'), [
                'title' => 'Uji URL',
                'description' => 'Deskripsi uji.',
                'project_url' => 'javascript:alert(1)',
                'repo_url' => 'data:text/html,<script>alert(1)</script>',
            ])
            ->assertSessionHasErrors(['project_url', 'repo_url']);

        $this->assertSame(0, Portfolio::count());
    }

    public function test_updating_portfolio_replaces_image_deletes_old_file_and_clears_tech_stack(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();

        $oldPath = UploadedFile::fake()->image('old.jpg', 300, 200)->store('portfolios', 'public');
        $portfolio = Portfolio::create([
            'user_id' => $student->id,
            'title' => 'Judul Lama',
            'description' => 'Deskripsi lama.',
            'tech_stack' => ['HTML', 'CSS'],
            'image_path' => $oldPath,
        ]);

        $this->actingAs($student)
            ->put(route('portfolio.update', $portfolio), [
                'title' => 'Judul Baru',
                'description' => 'Deskripsi baru.',
                'tech_stack_text' => '',
                'image' => UploadedFile::fake()->image('new.png', 400, 300),
            ])
            ->assertRedirect(route('portfolio.index'))
            ->assertSessionHas('success');

        $portfolio->refresh();

        $this->assertSame('Judul Baru', $portfolio->title);
        $this->assertSame([], $portfolio->tech_stack);
        $this->assertNotSame($oldPath, $portfolio->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($portfolio->image_path);
    }

    public function test_student_can_delete_only_image_and_delete_entire_portfolio(): void
    {
        Storage::fake('public');
        $student = $this->makeStudent();

        $pathA = UploadedFile::fake()->image('a.png', 200, 200)->store('portfolios', 'public');
        $portfolioA = Portfolio::create([
            'user_id' => $student->id,
            'title' => 'Proyek A',
            'description' => 'Deskripsi A.',
            'image_path' => $pathA,
        ]);

        $this->actingAs($student)
            ->delete(route('portfolio.image.destroy', $portfolioA))
            ->assertRedirect(route('portfolio.edit', $portfolioA))
            ->assertSessionHas('success');

        $this->assertNull($portfolioA->fresh()->image_path);
        Storage::disk('public')->assertMissing($pathA);

        $pathB = UploadedFile::fake()->image('b.jpg', 200, 200)->store('portfolios', 'public');
        $portfolioB = Portfolio::create([
            'user_id' => $student->id,
            'title' => 'Proyek B',
            'description' => 'Deskripsi B.',
            'image_path' => $pathB,
        ]);

        $this->actingAs($student)
            ->delete(route('portfolio.destroy', $portfolioB))
            ->assertRedirect(route('portfolio.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('portfolios', ['id' => $portfolioB->id]);
        Storage::disk('public')->assertMissing($pathB);
    }

    public function test_other_student_cannot_modify_or_delete_someone_elses_portfolio(): void
    {
        Storage::fake('public');
        $owner = $this->makeStudent();
        $intruder = $this->makeStudent();

        $path = UploadedFile::fake()->image('owner.png', 200, 200)->store('portfolios', 'public');
        $portfolio = Portfolio::create([
            'user_id' => $owner->id,
            'title' => 'Proyek Milik Owner',
            'description' => 'Deskripsi owner.',
            'image_path' => $path,
        ]);

        $this->actingAs($intruder)->get(route('portfolio.edit', $portfolio))->assertForbidden();
        $this->actingAs($intruder)->put(route('portfolio.update', $portfolio), [
            'title' => 'Diretas',
            'description' => 'Diretas',
        ])->assertForbidden();
        $this->actingAs($intruder)->delete(route('portfolio.image.destroy', $portfolio))->assertForbidden();
        $this->actingAs($intruder)->delete(route('portfolio.destroy', $portfolio))->assertForbidden();

        $this->assertDatabaseHas('portfolios', ['id' => $portfolio->id, 'title' => 'Proyek Milik Owner']);
        Storage::disk('public')->assertExists($path);
    }

    // ---------------------------------------------------------------- helpers

    private function makeStudent(): User
    {
        $user = User::factory()->createOne([
            'username' => 'student_'.uniqid(),
            'role' => 'student',
        ]);
        $user->assignRole('student');

        StudentProfile::create([
            'user_id' => $user->id,
            'major' => 'RPL',
            'province' => 'Jawa Barat',
            'city' => 'Kota Bandung',
            'skills' => [],
            'employment_status' => 'seeking',
            'xp' => 0,
            'level' => 1,
        ]);

        return $user;
    }
}