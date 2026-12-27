<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\AssessmentQuestion;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'slug' => 'kompetensi-rpl-dasar',
                'title' => 'Asesmen Kompetensi Rekayasa Perangkat Lunak (RPL)',
                'description' => 'Evaluasi kesiapan dasar RPL meliputi algoritma, web, basis data, Git, dan REST API.',
                'major' => 'RPL',
                'duration_minutes' => 20,
                'questions' => [
                    [
                        'question_text' => 'Struktur kontrol mana yang paling tepat untuk mengulang kode selama suatu kondisi bernilai benar?',
                        'options' => ['if-else', 'switch-case', 'while loop', 'try-catch'],
                        'correct_answer_index' => 2,
                        'skill_tested' => 'Algoritma & Logika',
                    ],
                    [
                        'question_text' => 'Pada arsitektur MVC di Laravel, lapisan mana yang bertanggung jawab memodelkan data dan relasi tabel?',
                        'options' => ['View', 'Model', 'Route', 'Middleware'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'Web Fullstack',
                    ],
                    [
                        'question_text' => 'Perintah SQL untuk mengambil data unik tanpa duplikasi adalah:',
                        'options' => ['SELECT ALL', 'SELECT UNIQUE', 'SELECT DISTINCT', 'SELECT GROUP'],
                        'correct_answer_index' => 2,
                        'skill_tested' => 'Basis Data & SQL',
                    ],
                    [
                        'question_text' => 'Perintah Git untuk membuat branch baru sekaligus berpindah ke branch tersebut adalah:',
                        'options' => ['git branch new', 'git checkout -b nama-branch', 'git merge nama-branch', 'git init nama-branch'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'Git & Kolaborasi',
                    ],
                    [
                        'question_text' => 'Status HTTP mana yang tepat dikembalikan ketika server berhasil membuat resource baru melalui POST?',
                        'options' => ['200 OK', '201 Created', '204 No Content', '400 Bad Request'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'REST API & Testing',
                    ],
                ],
            ],
            [
                'slug' => 'kompetensi-tkj-dasar',
                'title' => 'Asesmen Kompetensi Teknik Komputer dan Jaringan (TKJ)',
                'description' => 'Evaluasi kesiapan dasar TKJ meliputi subnetting, routing, administrasi server, keamanan, dan troubleshooting.',
                'major' => 'TKJ',
                'duration_minutes' => 20,
                'questions' => [
                    [
                        'question_text' => 'Berapa jumlah alamat host yang dapat digunakan pada subnet /24 (IPv4)?',
                        'options' => ['256', '254', '128', '62'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'Jaringan & Subnetting',
                    ],
                    [
                        'question_text' => 'Perangkat jaringan yang bekerja pada Layer 3 (Network) untuk meneruskan paket antar jaringan berbeda adalah:',
                        'options' => ['Hub', 'Repeater', 'Router', 'Bridge'],
                        'correct_answer_index' => 2,
                        'skill_tested' => 'Routing & Switching',
                    ],
                    [
                        'question_text' => 'Port standar yang digunakan layanan SSH pada server Linux adalah:',
                        'options' => ['21', '22', '23', '80'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'Administrasi Server Linux',
                    ],
                    [
                        'question_text' => 'Prinsip firewall yang paling aman untuk jaringan produksi adalah:',
                        'options' => ['Izinkan semua trafik lalu blokir acak', 'Default deny, izinkan hanya port yang dibutuhkan', 'Matikan NAT pada router utama', 'Buka seluruh port 1–1024'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'Keamanan Jaringan',
                    ],
                    [
                        'question_text' => 'Utilitas CLI mana yang digunakan untuk melacak setiap hop router yang dilalui paket menuju tujuan?',
                        'options' => ['mkdir', 'traceroute / tracert', 'chmod', 'ls -la'],
                        'correct_answer_index' => 1,
                        'skill_tested' => 'Troubleshooting Jaringan',
                    ],
                ],
            ],
        ];

        foreach ($packages as $package) {
            $assessment = Assessment::updateOrCreate(
                ['slug' => $package['slug']],
                [
                    'title' => $package['title'],
                    'description' => $package['description'],
                    'major' => $package['major'],
                    'duration_minutes' => $package['duration_minutes'],
                    'is_active' => true,
                ]
            );

            foreach ($package['questions'] as $idx => $question) {
                AssessmentQuestion::updateOrCreate(
                    [
                        'assessment_id' => $assessment->id,
                        'order_index' => $idx + 1,
                    ],
                    [
                        'question_text' => $question['question_text'],
                        'options' => $question['options'],
                        'correct_answer_index' => $question['correct_answer_index'],
                        'skill_tested' => $question['skill_tested'],
                        'weight' => 1,
                    ]
                );
            }
        }
    }
}