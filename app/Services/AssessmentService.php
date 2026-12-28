<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\User;
use Illuminate\Support\Collection;
use App\Models\AssessmentAnswer;
use App\Models\LearningModule;
use App\Models\UserActivity;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;



class AssessmentService
{
   
    public function availableFor(User $user): Collection
    {
        $major = $user->studentProfile?->major;

        if (! $major) {
            return collect();
        }

        return Assessment::query()
            ->where('is_active', true)
            ->where('major', $major)
            ->withCount('questions')
            ->orderBy('id')
            ->get();
    }
        /**
     * Mulai asesmen
     */
    public function start(User $user, Assessment $assessment): AssessmentAttempt
    {
        $open = AssessmentAttempt::query()
            ->where('user_id', $user->id)
            ->where('assessment_id', $assessment->id)
            ->whereNull('completed_at')
            ->latest('id')
            ->first();

                if ($open && $this->isExpired($open)) {
            $this->submit($open, []);
            $open = null;
        }

        return $open ?? AssessmentAttempt::create([
            'user_id' => $user->id,
            'assessment_id' => $assessment->id,
            'score' => 0,
            'started_at' => now(),
        ]);
    }
    /** Skill dengan skor di bawah angka ini dianggap "gap kompetensi". */
    public const GAP_THRESHOLD = 70;

    /**
     * Nilai jawaban di server: skor = (benar / total) * 100, gap = skill < 70%.
     * Idempoten: attempt yang sudah selesai tidak dinilai ulang.
     *
     * @param  array<int|string, int|string|null>  $answers  [question_id => selected_index]
     */
    public function submit(AssessmentAttempt $attempt, array $answers): AssessmentAttempt
    {
        return DB::transaction(function () use ($attempt, $answers) {
            $locked = AssessmentAttempt::query()
                ->whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->completed_at) {
                return $locked;
            }

            $assessment = Assessment::query()->findOrFail($locked->assessment_id);
            $questions = $assessment->questions()->get();

            $perSkill = [];
            $correctTotal = 0;

            foreach ($questions as $question) {
                $selected = $answers[$question->id] ?? null;
                $selected = is_numeric($selected) ? (int) $selected : null;

                // Indeks di luar daftar opsi dianggap tidak menjawab.
                if ($selected !== null && ($selected < 0 || $selected >= count($question->options))) {
                    $selected = null;
                }

                $isCorrect = $selected !== null && $selected === $question->correct_answer_index;
                $correctTotal += $isCorrect ? 1 : 0;

                AssessmentAnswer::create([
                    'attempt_id' => $locked->id,
                    'question_id' => $question->id,
                    'selected_index' => $selected,
                    'is_correct' => $isCorrect,
                    'skill_tested' => $question->skill_tested,
                ]);

                $perSkill[$question->skill_tested] ??= ['correct' => 0, 'total' => 0];
                $perSkill[$question->skill_tested]['total']++;
                $perSkill[$question->skill_tested]['correct'] += $isCorrect ? 1 : 0;
            }

            $gaps = [];
            foreach ($perSkill as $skill => $stat) {
                $percent = round($stat['correct'] / $stat['total'] * 100, 2);

                if ($percent < self::GAP_THRESHOLD) {
                    $gaps[] = ['skill' => $skill, 'score' => $percent];
                }
            }

            $moduleIds = $gaps === []
                ? []
                : LearningModule::query()
                    ->where('major', $assessment->major)
                    ->whereIn('skill', array_column($gaps, 'skill'))
                    ->orderBy('order_index')
                    ->pluck('id')
                    ->all();

            $score = round($correctTotal / max(1, $questions->count()) * 100, 2);

            $locked->update([
                'score' => $score,
                'competency_gaps' => $gaps,
                'recommended_learning' => $moduleIds,
                'completed_at' => now(),
            ]);

            UserActivity::create([
                'user_id' => $locked->user_id,
                'type' => 'assessment_completed',
                'description' => 'Menyelesaikan '.$assessment->title.' dengan skor '.(int) round($score).'.',
                'xp_earned' => 0,
                'metadata' => [
                    'attempt_id' => $locked->id,
                    'assessment_id' => $assessment->id,
                    'score' => $score,
                ],
            ]);

            return $locked->fresh();
        });
    }
        /** Toleransi keterlambatan kirim setelah waktu habis. */
    public const GRACE_SECONDS = 60;

    public function deadline(AssessmentAttempt $attempt): Carbon
    {
        $attempt->loadMissing('assessment');

        return $attempt->started_at->copy()->addMinutes($attempt->assessment->duration_minutes);
    }

    public function isExpired(AssessmentAttempt $attempt, int $graceSeconds = 0): bool
    {
        return now()->getTimestamp() > $this->deadline($attempt)->getTimestamp() + $graceSeconds;
    }

    public function remainingSeconds(AssessmentAttempt $attempt): int
    {
        return max(0, $this->deadline($attempt)->getTimestamp() - now()->getTimestamp());
    }

        /** Rincian skor per skill, dihitung dari jawaban yang tersimpan. */
    public function skillBreakdown(AssessmentAttempt $attempt): Collection
    {
        $attempt->loadMissing('answers');

        return $attempt->answers
            ->groupBy('skill_tested')
            ->map(function (Collection $rows, string $skill) {
                $correct = $rows->where('is_correct', true)->count();
                $total = $rows->count();
                $percent = round($correct / max(1, $total) * 100, 2);

                return [
                    'skill' => $skill,
                    'correct' => $correct,
                    'total' => $total,
                    'score' => $percent,
                    'is_gap' => $percent < self::GAP_THRESHOLD,
                ];
            })
            ->values();
    }

    public function readinessLabel(float $score): string
    {
        return match (true) {
            $score >= 80 => 'Sangat Siap',
            $score >= self::GAP_THRESHOLD => 'Cukup Siap',
            default => 'Perlu Penguatan',
        };
    }

        /** Modul belajar yang direkomendasikan dari gap kompetensi pada attempt ini. */
    public function recommendedModules(AssessmentAttempt $attempt): Collection
    {
        $ids = $attempt->recommended_learning ?? [];

        if ($ids === []) {
            return collect();
        }

        return LearningModule::query()
            ->whereIn('id', $ids)
            ->orderBy('order_index')
            ->get();
    }
}
