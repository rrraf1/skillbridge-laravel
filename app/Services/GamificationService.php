<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\InterviewSession;
use App\Models\LearningMission;
use App\Models\LearningModule;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserBadge;
use App\Models\UserMissionProgress;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public const XP_PER_MISSION = 100;
    public const XP_MODULE_QUIZ_BONUS = 100;
    public const XP_PER_LEVEL = 500;
    public const XP_INTERVIEW = 150;

    public function calculateLevel(int $xp): int
    {
        return intdiv(max(0, $xp), self::XP_PER_LEVEL) + 1;
    }
        /** Gelar level, hanya untuk tampilan. */
    public function levelTitle(int $level): string
    {
        return match (true) {
            $level <= 1 => 'Pemula',
            $level === 2 => 'Talenta Muda',
            $level === 3 => 'Praktisi',
            $level === 4 => 'Profesional',
            default => 'Ahli',
        };
    }

    /** Ringkasan progres level untuk progress bar di dashboard. */
    public function levelProgress(int $xp): array
    {
        $level = $this->calculateLevel($xp);
        $inLevel = $xp % self::XP_PER_LEVEL;

        return [
            'level' => $level,
            'title' => $this->levelTitle($level),
            'xp_in_level' => $inLevel,
            'xp_needed' => self::XP_PER_LEVEL,
            'xp_to_next' => self::XP_PER_LEVEL - $inLevel,
            'percent' => (int) round($inLevel / self::XP_PER_LEVEL * 100),
        ];
    }

    /**
     * Klaim XP misi dengan duplicate-claim guard dan transaksi atomik.
     */
    public function awardMissionXp(User $user, LearningModule $module, LearningMission $mission): array
    {
        return DB::transaction(function () use ($user, $module, $mission) {
            $profile = $this->lockStudentProfile($user);

            $existing = UserMissionProgress::where('user_id', $user->id)
                ->where('mission_id', $mission->id)
                ->first();

            if ($existing) {
                return [
                    'awarded' => false,
                    'xp_awarded' => 0,
                    'total_xp' => $profile->xp,
                    'level' => $profile->level,
                    'new_badges' => [],
                ];
            }

            UserMissionProgress::create([
                'user_id' => $user->id,
                'module_id' => $module->id,
                'mission_id' => $mission->id,
                'progress_type' => 'mission',
                'status' => 'completed',
                'xp_earned' => self::XP_PER_MISSION,
                'completed_at' => now(),
            ]);

            $profile = $this->incrementXp(
                $profile,
                self::XP_PER_MISSION,
                'mission_completed',
                'Menyelesaikan misi: '.$mission->title,
                ['module_id' => $module->id, 'mission_id' => $mission->id]
            );

            $newBadges = $this->evaluateAndAwardBadges($user, $profile);

            return [
                'awarded' => true,
                'xp_awarded' => self::XP_PER_MISSION,
                'total_xp' => $profile->xp,
                'level' => $profile->level,
                'new_badges' => $newBadges,
            ];
        });
    }

    /**
     * Klaim bonus XP kuis modul dengan lockForUpdate agar bebas duplikat mission_id NULL.
     */
    public function awardModuleQuizXp(User $user, LearningModule $module): array
    {
        return DB::transaction(function () use ($user, $module) {
            $profile = $this->lockStudentProfile($user);

            $alreadyClaimed = UserMissionProgress::where('user_id', $user->id)
                ->where('module_id', $module->id)
                ->where('progress_type', 'module_quiz')
                ->whereNull('mission_id')
                ->exists();

            if ($alreadyClaimed) {
                return [
                    'awarded' => false,
                    'xp_awarded' => 0,
                    'total_xp' => $profile->xp,
                    'level' => $profile->level,
                    'new_badges' => [],
                ];
            }

            UserMissionProgress::create([
                'user_id' => $user->id,
                'module_id' => $module->id,
                'mission_id' => null,
                'progress_type' => 'module_quiz',
                'status' => 'completed',
                'xp_earned' => self::XP_MODULE_QUIZ_BONUS,
                'completed_at' => now(),
            ]);

            $profile = $this->incrementXp(
                $profile,
                self::XP_MODULE_QUIZ_BONUS,
                'module_quiz_completed',
                'Bonus kuis modul: '.$module->title,
                ['module_id' => $module->id]
            );

            $newBadges = $this->evaluateAndAwardBadges($user, $profile);

            return [
                'awarded' => true,
                'xp_awarded' => self::XP_MODULE_QUIZ_BONUS,
                'total_xp' => $profile->xp,
                'level' => $profile->level,
                'new_badges' => $newBadges,
            ];
        });
    }

    /**
     * Klaim XP simulasi wawancara.
     */
    public function awardInterviewXp(User $user, InterviewSession $session): array
    {
        return DB::transaction(function () use ($user, $session) {
            $profile = $this->lockStudentProfile($user);

            $alreadyClaimed = UserActivity::where('user_id', $user->id)
                ->where('type', 'interview_completed')
                ->where('metadata->interview_session_id', $session->id)
                ->exists();

            if ($alreadyClaimed) {
                return [
                    'awarded' => false,
                    'xp_awarded' => 0,
                    'total_xp' => $profile->xp,
                    'level' => $profile->level,
                    'new_badges' => [],
                ];
            }

            $profile = $this->incrementXp(
                $profile,
                self::XP_INTERVIEW,
                'interview_completed',
                'Menyelesaikan simulasi wawancara ('.$session->major.')',
                ['interview_session_id' => $session->id]
            );

            $newBadges = $this->evaluateAndAwardBadges($user, $profile);

            return [
                'awarded' => true,
                'xp_awarded' => self::XP_INTERVIEW,
                'total_xp' => $profile->xp,
                'level' => $profile->level,
                'new_badges' => $newBadges,
            ];
        });
    }

    /**
     * Evaluasi otomatis seluruh badge yang memenuhi syarat tanpa duplikasi.
     */
    public function evaluateAndAwardBadges(User $user, ?StudentProfile $profile = null): array
    {
        $profile ??= $user->studentProfile()->first();
        if (! $profile) {
            return [];
        }

        $missionsCompleted = UserMissionProgress::where('user_id', $user->id)
            ->where('progress_type', 'mission')
            ->where('status', 'completed')
            ->count();

        $modulesCompleted = UserMissionProgress::where('user_id', $user->id)
            ->where('progress_type', 'module_quiz')
            ->where('status', 'completed')
            ->count();

        $interviewsCompleted = UserActivity::where('user_id', $user->id)
            ->where('type', 'interview_completed')
            ->count();

        $awarded = [];

        foreach (Badge::all() as $badge) {
            $eligible = match ($badge->requirement_type) {
                'missions_completed' => $missionsCompleted >= $badge->requirement_count,
                'modules_completed' => $modulesCompleted >= $badge->requirement_count,
                'interviews_completed' => $interviewsCompleted >= $badge->requirement_count,
                'xp_reached' => $profile->xp >= $badge->requirement_count,
                default => false,
            };

            if (! $eligible) {
                continue;
            }

            $userBadge = UserBadge::firstOrCreate(
                ['user_id' => $user->id, 'badge_id' => $badge->id],
                [
                    'award_context' => $badge->description,
                    'earned_at' => now(),
                ]
            );

            if ($userBadge->wasRecentlyCreated) {
                UserActivity::create([
                    'user_id' => $user->id,
                    'type' => 'badge_earned',
                    'description' => 'Meraih badge: '.$badge->name,
                    'xp_earned' => 0,
                    'metadata' => ['badge_id' => $badge->id, 'badge_slug' => $badge->slug],
                ]);

                $awarded[] = $badge;
            }
        }

        return $awarded;
    }

    private function lockStudentProfile(User $user): StudentProfile
    {
        $profile = StudentProfile::where('user_id', $user->id)->lockForUpdate()->first();

        if (! $profile) {
            $profile = StudentProfile::create([
                'user_id' => $user->id,
                'major' => 'RPL',
                'province' => '-',
                'city' => '-',
                'skills' => [],
                'employment_status' => 'seeking',
                'xp' => 0,
                'level' => 1,
            ]);
        }

        return $profile;
    }

    private function incrementXp(
        StudentProfile $profile,
        int $amount,
        string $type,
        string $description,
        array $metadata = []
    ): StudentProfile {
        $newXp = $profile->xp + max(0, $amount);
        $newLevel = $this->calculateLevel($newXp);

        $profile->update([
            'xp' => $newXp,
            'level' => $newLevel,
        ]);

        UserActivity::create([
            'user_id' => $profile->user_id,
            'type' => $type,
            'description' => $description,
            'xp_earned' => $amount,
            'metadata' => $metadata,
        ]);

        return $profile->fresh();
    }
}