<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\CompanyProfile;
use App\Models\Cv;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\LearningModule;
use App\Models\Portfolio;
use App\Models\TracerStudy;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserBadge;
use App\Models\UserMissionProgress;
use Illuminate\Database\Seeder;

class SampleDomainDataSeeder extends Seeder
{
    public function run(): void
    {
        $rizky = User::where('email', 'rizky@student.test')->first();
        $siti = User::where('email', 'siti@student.test')->first();
        $budi = User::where('email', 'budi@student.test')->first();
        $dina = User::where('email', 'dina@student.test')->first();
        $fajar = User::where('email', 'fajar@student.test')->first();
        $nabila = User::where('email', 'nabila@student.test')->first();

        $companies = CompanyProfile::orderBy('id')->get();
        $techCorp = $companies->first();
        $netCorp = $companies->last();

        // 1. Portfolios
        $portfolios = [
            [$rizky, 'Aplikasi Kasir UMKM Laravel', 'Sistem kasir berbasis web lengkap laporan penjualan harian dan ekspor CSV.', ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS']],
            [$siti, 'Landing Page Koperasi Sekolah', 'Website profil responsif dan katalog produk koperasi SMK.', ['HTML', 'CSS', 'JavaScript', 'Alpine.js']],
            [$dina, 'Topologi Jaringan Lab Multi-VLAN', 'Dokumentasi desain subnetting dan konfigurasi VLAN 3 ruangan praktikum.', ['MikroTik', 'VLAN', 'Subnetting']],
            [$fajar, 'Monitoring Server Linux', 'Setup Grafana dan alert otomatis untuk pemantauan beban CPU serta RAM server.', ['Linux', 'Nginx', 'Prometheus']],
        ];

        foreach ($portfolios as [$user, $title, $description, $stack]) {
            if (! $user) {
                continue;
            }
            Portfolio::updateOrCreate(
                ['user_id' => $user->id, 'title' => $title],
                [
                    'description' => $description,
                    'tech_stack' => $stack,
                    'project_url' => 'https://example.com/project',
                    'repo_url' => 'https://github.com/example/repo',
                ]
            );
        }

        // 2. CVs 
        $cvs = [];
        foreach ([$rizky, $siti, $dina, $fajar] as $student) {
            if (! $student) {
                continue;
            }
            $profile = $student->studentProfile;
            $cvs[$student->email] = Cv::updateOrCreate(
                ['user_id' => $student->id],
                [
                    'full_name' => $student->name,
                    'email' => $student->email,
                    'phone' => '081234567890',
                    'address' => $profile?->city.', '.$profile?->province,
                    'summary' => 'Lulusan/siswa SMK jurusan '.$profile?->major.' yang siap berkontribusi di industri teknologi.',
                    'major' => $profile?->major ?? 'RPL',
                    'skills' => $profile?->skills ?? [],
                    'education' => [
                        ['school' => $profile?->school?->school_name ?? 'SMK', 'major' => $profile?->major, 'year' => '2023 - 2026'],
                    ],
                    'experience' => [
                        ['role' => 'Praktik Kerja Lapangan (PKL)', 'company' => 'Mitra Industri', 'period' => '2025'],
                    ],
                    'projects' => [
                        ['name' => 'Proyek Tugas Akhir SMK', 'tech' => implode(', ', $profile?->skills ?? [])],
                    ],
                ]
            );
        }

        // 3. Job Vacancies (5 lowongan)
        $vacancies = [];
        if ($techCorp && $netCorp) {
            $vacanciesData = [
                [$techCorp, 'Junior Laravel Developer', 'Membantu pengembangan fitur aplikasi web berbasis Laravel dan MySQL.', ['PHP 8.x', 'Laravel', 'MySQL', 'Git'], 'Bandung', 'Rp 4.000.000 - Rp 5.500.000', 'RPL', true],
                [$techCorp, 'Frontend Web Intern', 'Membangun antarmuka responsif menggunakan Tailwind CSS dan Alpine.js.', ['HTML', 'CSS', 'Tailwind CSS', 'JavaScript'], 'Remote / Bandung', 'Rp 2.000.000 - Rp 3.000.000', 'RPL', true],
                [$techCorp, 'QA Tester Entry Level', 'Menulis skenario pengujian manual dan fitur test dasar aplikasi web.', ['Testing', 'Dokumentasi Bug', 'REST API'], 'Bandung', 'Rp 3.500.000 - Rp 4.500.000', 'all', true],
                [$netCorp, 'Junior Network Engineer', 'Instalasi, konfigurasi router/switch, dan pemeliharaan jaringan klien.', ['Subnetting', 'MikroTik', 'Routing'], 'Jakarta Selatan', 'Rp 4.500.000 - Rp 6.000.000', 'TKJ', true],
                [$netCorp, 'IT Support & Linux Operator', 'Monitoring server Linux harian dan penanganan tiket gangguan pengguna.', ['Linux', 'SSH', 'Troubleshooting'], 'Jakarta Selatan', 'Rp 4.000.000 - Rp 5.000.000', 'TKJ', false],
            ];

            foreach ($vacanciesData as [$company, $title, $desc, $reqs, $loc, $salary, $major, $active]) {
                $vacancies[] = JobVacancy::updateOrCreate(
                    ['company_id' => $company->id, 'title' => $title],
                    [
                        'description' => $desc,
                        'requirements' => $reqs,
                        'location' => $loc,
                        'salary_range' => $salary,
                        'major_required' => $major,
                        'is_active' => $active,
                        'deadline_at' => now()->addDays(30),
                    ]
                );
            }
        }

        // 4. Job Applications (4 lamaran dengan variasi status)
        if (count($vacancies) >= 4) {
            $apps = [
                [$vacancies[0], $rizky, 'submitted', 'Saya antusias melamar sebagai Junior Laravel Developer.'],
                [$vacancies[1], $siti, 'interviewing', 'Saya berpengalaman membangun halaman responsif dengan Tailwind CSS.'],
                [$vacancies[3], $dina, 'reviewed', 'Saya menguasai subnetting dan konfigurasi dasar MikroTik.'],
                [$vacancies[4], $fajar, 'hired', 'Saya siap menangani operasional dan monitoring server Linux.'],
            ];

            foreach ($apps as [$vacancy, $applicant, $status, $letter]) {
                if (! $applicant || ! isset($cvs[$applicant->email])) {
                    continue;
                }
                JobApplication::updateOrCreate(
                    ['job_vacancy_id' => $vacancy->id, 'user_id' => $applicant->id],
                    [
                        'cv_id' => $cvs[$applicant->email]->id,
                        'status' => $status,
                        'cover_letter' => $letter,
                        'reviewer_notes' => $status === 'submitted' ? null : 'Kandidat memenuhi kualifikasi awal.',
                        'applied_at' => now()->subDays(5),
                        'reviewed_at' => $status === 'submitted' ? null : now()->subDays(2),
                    ]
                );
            }
        }

        
        $tracers = [
            [$siti, 'employed', 'PT Kreatif Digital', 'Frontend Developer', 5200000, 'Perbanyak proyek kolaborasi Git sejak kelas XI.'],
            [$rizky, 'seeking', null, null, null, 'Sesi simulasi wawancara sangat membantu persiapan kerja.'],
            [$budi, 'continuing_education', 'Politeknik Negeri Bandung', 'Mahasiswa D4 Informatika', null, 'Materi basis data dan algoritma sudah sangat relevan.'],
            [$nabila, 'entrepreneur', 'Nabila Net Service', 'Teknisi & Pemilik Usaha', 4000000, 'Tambahkan materi manajemen bisnis untuk jasa jaringan.'],
        ];

        foreach ($tracers as [$student, $status, $company, $role, $salary, $feedback]) {
            if (! $student || ! $student->studentProfile?->school_id) {
                continue;
            }
            TracerStudy::updateOrCreate(
                ['user_id' => $student->id, 'graduation_year' => 2026],
                [
                    'school_id' => $student->studentProfile->school_id,
                    'full_name' => $student->name,
                    'major' => $student->studentProfile->major,
                    'employment_status' => $status,
                    'company_name' => $company,
                    'role' => $role,
                    'monthly_salary' => $salary,
                    'feedback_for_school' => $feedback,
                    'submitted_at' => now()->subDays(3),
                ]
            );
        }

        
        $firstModule = LearningModule::where('slug', 'rpl-algoritma-logika')->first();
        $firstMission = $firstModule?->missions()->first();
        if ($rizky && $firstModule && $firstMission) {
            UserMissionProgress::firstOrCreate(
                ['user_id' => $rizky->id, 'mission_id' => $firstMission->id],
                [
                    'module_id' => $firstModule->id,
                    'progress_type' => 'mission',
                    'status' => 'completed',
                    'xp_earned' => 100,
                    'completed_at' => now()->subDays(4),
                ]
            );

            $badge = Badge::where('slug', 'first-mission')->first();
            if ($badge) {
                UserBadge::firstOrCreate(
                    ['user_id' => $rizky->id, 'badge_id' => $badge->id],
                    ['award_context' => 'Menyelesaikan misi: '.$firstMission->title, 'earned_at' => now()->subDays(4)]
                );
            }

            UserActivity::firstOrCreate(
                ['user_id' => $rizky->id, 'type' => 'mission_completed', 'description' => 'Menyelesaikan misi: '.$firstMission->title],
                ['xp_earned' => 100, 'metadata' => ['mission_id' => $firstMission->id, 'module_id' => $firstModule->id]]
            );
        }
    }
}