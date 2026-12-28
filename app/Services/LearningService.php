<?php

namespace App\Services;

use App\Models\LearningMission;
use App\Models\LearningModule;
use App\Models\User;
use App\Models\UserMissionProgress;
use Illuminate\Support\Collection;

class LearningService
{
    /**
     * Modul sesuai jurusan siswa, lengkap dengan jumlah misi yang sudah selesai
     * (completed_missions_count) dan status kuis modul (quiz_completed).
     */
    public function modulesFor(User $user): Collection
    {
        $major = $user->studentProfile?->major;

        if (! $major) {
            return collect();
        }

        return LearningModule::query()
            ->where('major', $major)
            ->withCount([
                'missions',
                'progressRecords as completed_missions_count' => fn ($q) => $q
                    ->where('user_id', $user->id)
                    ->where('progress_type', 'mission')
                    ->where('status', 'completed'),
            ])
            ->withExists([
                'progressRecords as quiz_completed' => fn ($q) => $q
                    ->where('user_id', $user->id)
                    ->where('progress_type', 'module_quiz')
                    ->where('status', 'completed'),
            ])
            ->orderBy('order_index')
            ->get();
    }

    /** @return array<int, int> id misi yang sudah diselesaikan user pada modul ini */
    public function completedMissionIds(User $user, LearningModule $module): array
    {
        return UserMissionProgress::query()
            ->where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->where('progress_type', 'mission')
            ->where('status', 'completed')
            ->pluck('mission_id')
            ->all();
    }

    public function missionCompleted(User $user, LearningMission $mission): bool
    {
        return UserMissionProgress::query()
            ->where('user_id', $user->id)
            ->where('mission_id', $mission->id)
            ->where('status', 'completed')
            ->exists();
    }

    public function quizCompleted(User $user, LearningModule $module): bool
    {
        return UserMissionProgress::query()
            ->where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->where('progress_type', 'module_quiz')
            ->whereNull('mission_id')
            ->where('status', 'completed')
            ->exists();
    }

        /** Nilai minimal (persen) agar kuis modul dianggap lulus. */
    public const QUIZ_PASS_PERCENT = 70;

    /**
     * Gabungan semua soal kuis misi pada modul.
     * Urutan tetap: urutan misi, lalu urutan soal di tiap misi.
     */
    public function moduleQuiz(LearningModule $module): Collection
    {
        return $module->missions
            ->flatMap(fn (LearningMission $mission) => $mission->quiz_data ?? [])
            ->values();
    }

    /**
     * Nilai jawaban terhadap daftar soal.
     *
     * @param  iterable<int, array>  $questions  tiap soal: question, options, correct_answer_index
     * @param  array<int|string, mixed>  $answers  [indeks_soal => indeks_opsi]
     * @return array{correct: int, total: int, percent: float}
     */
    public function gradeQuiz(iterable $questions, array $answers): array
    {
        $questions = collect($questions)->values();

        $correct = $questions->filter(
            fn (array $q, int $i) => isset($answers[$i])
                && is_numeric($answers[$i])
                && (int) $answers[$i] === (int) $q['correct_answer_index']
        )->count();

        $total = $questions->count();

        return [
            'correct' => $correct,
            'total' => $total,
            'percent' => $total > 0 ? round($correct / $total * 100, 2) : 100.0,
        ];
    }

    public function missionsAllCompleted(User $user, LearningModule $module): bool
    {
        $total = $module->missions()->count();

        return $total > 0 && count($this->completedMissionIds($user, $module)) >= $total;
    }
}