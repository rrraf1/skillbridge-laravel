<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'slug' => 'first-mission',
                'name' => 'Penjelajah Pertama',
                'description' => 'Berhasil menyelesaikan misi belajar pertama Anda.',
                'icon_name' => 'rocket',
                'requirement_type' => 'missions_completed',
                'requirement_count' => 1,
            ],
            [
                'slug' => 'module-finisher',
                'name' => 'Penakluk Modul',
                'description' => 'Menyelesaikan minimal satu kuis bonus modul pembelajaran.',
                'icon_name' => 'book-open',
                'requirement_type' => 'modules_completed',
                'requirement_count' => 1,
            ],
            [
                'slug' => 'interview-ready',
                'name' => 'Siap Wawancara',
                'description' => 'Menyelesaikan minimal satu sesi simulasi wawancara kerja.',
                'icon_name' => 'mic',
                'requirement_type' => 'interviews_completed',
                'requirement_count' => 1,
            ],
            [
                'slug' => 'rising-talent',
                'name' => 'Talenta Unggul',
                'description' => 'Mencapai minimal 500 XP (Level 2) pada platform SkillBridge.',
                'icon_name' => 'award',
                'requirement_type' => 'xp_reached',
                'requirement_count' => 500,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(
                ['slug' => $badge['slug']],
                $badge
            );
        }
    }
}