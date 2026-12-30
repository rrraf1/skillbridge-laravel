<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\SchoolProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndProfileSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('localhost');

        // 1. Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@skillbridge.test'],
            [
                'name' => 'Administrator SkillBridge',
                'username' => 'admin_sb',
                'password' => $password,
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        // 2. Schools
        $schoolsData = [
            [
                'email' => 'smkn1bandung@skillbridge.test',
                'username' => 'smkn1_bdg',
                'name' => 'Admin SMKN 1 Bandung',
                'school_name' => 'SMK Negeri 1 Bandung',
                'npsn' => '20219140',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'address' => 'Jl. Wastukencana No. 3, Bandung',
                'phone' => '022-4204514',
            ],
            [
                'email' => 'smkn2jakarta@skillbridge.test',
                'username' => 'smkn2_jkt',
                'name' => 'Admin SMKN 2 Jakarta',
                'school_name' => 'SMK Negeri 2 Jakarta',
                'npsn' => '20100162',
                'province' => 'DKI Jakarta',
                'city' => 'Kota Jakarta Pusat',
                'address' => 'Jl. Batu No. 3 Gambir, Jakarta Pusat',
                'phone' => '021-3846219',
            ],
        ];

        $schoolProfiles = [];
        foreach ($schoolsData as $data) {
            $schoolUser = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => $password,
                    'role' => 'school',
                    'email_verified_at' => now(),
                ]
            );
            $schoolUser->syncRoles(['school']);

            $schoolProfiles[] = SchoolProfile::updateOrCreate(
                ['user_id' => $schoolUser->id],
                [
                    'school_name' => $data['school_name'],
                    'npsn' => $data['npsn'],
                    'province' => $data['province'],
                    'city' => $data['city'],
                    'address' => $data['address'],
                    'phone' => $data['phone'],
                ]
            );
        }

        // 3. Companies
        $companiesData = [
            [
                'email' => 'hr@nusantaratech.test',
                'username' => 'nusantara_tech',
                'name' => 'HR PT Nusantara Tech',
                'company_name' => 'PT Nusantara Tech Solutions',
                'industry' => 'Software Development',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'location' => 'Bandung, Jawa Barat',
                'description' => 'Perusahaan pengembangan perangkat lunak web dan mobile untuk UMKM dan korporasi.',
                'website' => 'https://nusantaratech.example.com',
            ],
            [
                'email' => 'recruit@garudanet.test',
                'username' => 'garuda_net',
                'name' => 'Recruitment PT Garuda Net',
                'company_name' => 'PT Garuda Net Infrastruktur',
                'industry' => 'Telecommunications & Networking',
                'province' => 'DKI Jakarta',
                'city' => 'Kota Jakarta Selatan',
                'location' => 'Jakarta Selatan, DKI Jakarta',
                'description' => 'Penyedia layanan managed network, cloud infrastructure, dan keamanan siber.',
                'website' => 'https://garudanet.example.com',
            ],
        ];

        foreach ($companiesData as $data) {
            $companyUser = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => $password,
                    'role' => 'company',
                    'email_verified_at' => now(),
                ]
            );
            $companyUser->syncRoles(['company']);

            CompanyProfile::updateOrCreate(
                ['user_id' => $companyUser->id],
                [
                    'company_name' => $data['company_name'],
                    'industry' => $data['industry'],
                    'province' => $data['province'],
                    'city' => $data['city'],
                    'location' => $data['location'],
                    'description' => $data['description'],
                    'website' => $data['website'],
                ]
            );
        }

        // 4. Students
        $studentsData = [
            ['email' => 'febry@localhost', 'username' => 'Febry K', 'name' => 'Febry Kaisar', 'major' => 'RPL', 'school' => 0, 'skills' => ['PHP', 'Laravel', 'MySQL', 'Git'], 'status' => 'seeking', 'xp' => 0, 'level' => 1],
            ['email' => 'rizky@student.test', 'username' => 'rizky_rpl', 'name' => 'Rizky Pratama', 'major' => 'RPL', 'school' => 0, 'skills' => ['PHP', 'Laravel', 'MySQL', 'Git'], 'status' => 'seeking', 'xp' => 250, 'level' => 1],
            ['email' => 'siti@student.test', 'username' => 'siti_rpl', 'name' => 'Siti Rahma', 'major' => 'RPL', 'school' => 0, 'skills' => ['HTML', 'CSS', 'JavaScript', 'Tailwind CSS'], 'status' => 'seeking', 'xp' => 300, 'level' => 1],
            ['email' => 'budi@student.test', 'username' => 'budi_rpl', 'name' => 'Budi Santoso', 'major' => 'RPL', 'school' => 0, 'skills' => ['PHP', 'SQL', 'Algoritma'], 'status' => 'continuing_education', 'xp' => 150, 'level' => 1],
            ['email' => 'dina@student.test', 'username' => 'dina_tkj', 'name' => 'Dina Lestari', 'major' => 'TKJ', 'school' => 1, 'skills' => ['Subnetting', 'MikroTik', 'Routing'], 'status' => 'seeking', 'xp' => 200, 'level' => 1],
            ['email' => 'fajar@student.test', 'username' => 'fajar_tkj', 'name' => 'Fajar Nugroho', 'major' => 'TKJ', 'school' => 1, 'skills' => ['Linux', 'Nginx', 'SSH'], 'status' => 'seeking', 'xp' => 400, 'level' => 1],
            ['email' => 'nabila@student.test', 'username' => 'nabila_tkj', 'name' => 'Nabila Putri', 'major' => 'TKJ', 'school' => 1, 'skills' => ['Jaringan', 'Troubleshooting'], 'status' => 'entrepreneur', 'xp' => 100, 'level' => 1],
        ];

        foreach ($studentsData as $data) {
            $school = $schoolProfiles[$data['school']];

            $studentUser = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => $password,
                    'role' => 'student',
                    'email_verified_at' => now(),
                ]
            );
            $studentUser->syncRoles(['student']);

            StudentProfile::updateOrCreate(
                ['user_id' => $studentUser->id],
                [
                    'school_id' => $school->id,
                    'major' => $data['major'],
                    'province' => $school->province,
                    'city' => $school->city,
                    'skills' => $data['skills'],
                    'bio' => 'Siswa SMK jurusan '.$data['major'].' yang fokus mempersiapkan karier industri.',
                    'employment_status' => $data['status'],
                    'xp' => $data['xp'],
                    'level' => $data['level'],
                ]
            );
        }
    }
}