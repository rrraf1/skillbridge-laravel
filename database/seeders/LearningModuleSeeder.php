<?php

namespace Database\Seeders;

use App\Models\LearningMission;
use App\Models\LearningModule;
use Illuminate\Database\Seeder;

class LearningModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            // 5 Modul RPL
            [
                'slug' => 'rpl-algoritma-logika',
                'title' => 'Dasar Pemrograman & Logika',
                'description' => 'Memahami variabel, percabangan, perulangan, dan dekomposisi masalah secara terstruktur.',
                'major' => 'RPL',
                'skill' => 'Algoritma & Logika',
                'missions' => ['Variabel dan Tipe Data', 'Percabangan & Perulangan', 'Modularisasi Fungsi'],
            ],
            [
                'slug' => 'rpl-web-fullstack',
                'title' => 'Pengembangan Web Fullstack',
                'description' => 'Membangun aplikasi web dengan HTML, Tailwind CSS, MVC Laravel, dan validasi form.',
                'major' => 'RPL',
                'skill' => 'Web Fullstack',
                'missions' => ['Semantic HTML & Responsive Layout', 'Arsitektur MVC Laravel'],
            ],
            [
                'slug' => 'rpl-basis-data-sql',
                'title' => 'Basis Data Relasional & SQL',
                'description' => 'Perancangan ERD, normalisasi 1NF–3NF, relasi foreign key, dan optimasi query SQL.',
                'major' => 'RPL',
                'skill' => 'Basis Data & SQL',
                'missions' => ['ERD & Normalisasi Tabel', 'Query JOIN & Agregasi'],
            ],
            [
                'slug' => 'rpl-git-kolaborasi',
                'title' => 'Git & Kolaborasi Tim',
                'description' => 'Alur branching, commit konvensional, Pull Request, dan penyelesaian konflik merge.',
                'major' => 'RPL',
                'skill' => 'Git & Kolaborasi',
                'missions' => ['Dasar Commit & Branching', 'Pull Request & Code Review'],
            ],
            [
                'slug' => 'rpl-rest-api-testing',
                'title' => 'REST API & Software Testing',
                'description' => 'Merancang endpoint RESTful, kode status HTTP, dan pengujian otomatis dengan PHPUnit.',
                'major' => 'RPL',
                'skill' => 'REST API & Testing',
                'missions' => ['Desain Endpoint & Status HTTP', 'Pengujian Fitur dengan PHPUnit'],
            ],

            // 5 Modul TKJ
            [
                'slug' => 'tkj-jaringan-subnetting',
                'title' => 'Dasar Jaringan & Subnetting',
                'description' => 'Menguasai model OSI, TCP/IP, perhitungan CIDR, dan pembagian subnet IPv4.',
                'major' => 'TKJ',
                'skill' => 'Jaringan & Subnetting',
                'missions' => ['Model OSI & TCP/IP', 'Latihan Perhitungan CIDR', 'Desain Topologi LAN'],
            ],
            [
                'slug' => 'tkj-routing-switching',
                'title' => 'Routing & Switching',
                'description' => 'Konfigurasi VLAN, trunking, static routing, dan pengenalan dynamic routing.',
                'major' => 'TKJ',
                'skill' => 'Routing & Switching',
                'missions' => ['Konfigurasi VLAN Dasar', 'Static Routing Antar Jaringan'],
            ],
            [
                'slug' => 'tkj-admin-server-linux',
                'title' => 'Administrasi Server Linux',
                'description' => 'Manajemen user, permission, SSH hardening, Nginx, dan monitoring layanan systemd.',
                'major' => 'TKJ',
                'skill' => 'Administrasi Server Linux',
                'missions' => ['Navigasi CLI & Permission', 'Instalasi SSH & Web Server'],
            ],
            [
                'slug' => 'tkj-keamanan-jaringan',
                'title' => 'Keamanan Jaringan & Firewall',
                'description' => 'Penerapan aturan firewall, NAT, VPN dasar, dan mitigasi celah umum jaringan.',
                'major' => 'TKJ',
                'skill' => 'Keamanan Jaringan',
                'missions' => ['Prinsip Default Deny & Firewall', 'Pengamanan Akses Remote'],
            ],
            [
                'slug' => 'tkj-troubleshooting',
                'title' => 'Troubleshooting & Monitoring Jaringan',
                'description' => 'Diagnosa masalah konektivitas menggunakan ping, traceroute, DNS check, dan log sistem.',
                'major' => 'TKJ',
                'skill' => 'Troubleshooting Jaringan',
                'missions' => ['Metodologi Troubleshooting', 'Analisis Traceroute & DNS'],
            ],
        ];

        foreach ($modules as $moduleIndex => $mod) {
            $missionCount = count($mod['missions']);
            $xpTotal = ($missionCount * 100) + 100; // +100 XP bonus quiz modul

            $module = LearningModule::updateOrCreate(
                ['slug' => $mod['slug']],
                [
                    'title' => $mod['title'],
                    'description' => $mod['description'],
                    'major' => $mod['major'],
                    'skill' => $mod['skill'],
                    'points_xp_total' => $xpTotal,
                    'order_index' => $moduleIndex + 1,
                ]
            );

            foreach ($mod['missions'] as $missionIndex => $missionTitle) {
                LearningMission::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'order_index' => $missionIndex + 1,
                    ],
                    [
                        'title' => $missionTitle,
                        'description' => 'Misi praktik terarah untuk menguasai topik '.$missionTitle.'.',
                        'content_markdown' => "## {$missionTitle}\n\nPelajari konsep inti **{$missionTitle}** pada bidang **{$mod['skill']}**, lalu selesaikan latihan singkat di bawah ini untuk meraih 100 XP.\n\n- Pahami tujuan utama topik.\n- Terapkan langkah konfigurasi/implementasi secara berurutan.\n- Verifikasi hasil dan catat temuan Anda.",
                        'quiz_data' => [
                            [
                                'question' => 'Apa langkah terbaik setelah memahami konsep '.$missionTitle.'?',
                                'options' => [
                                    'Mengabaikan pengujian',
                                    'Mempraktikkan dan memverifikasi hasilnya',
                                    'Menghapus dokumentasi',
                                    'Menyimpan tanpa backup',
                                ],
                                'correct_answer_index' => 1,
                            ],
                        ],
                        'points_xp' => 100,
                    ]
                );
            }
        }
    }
}