<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuizAnswersRequest;
use App\Models\LearningMission;
use App\Models\LearningModule;
use App\Models\User;
use App\Services\GamificationService;
use App\Services\LearningService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Badge;

class LearningController extends Controller
{
    public function __construct(
        private readonly LearningService $learning,
        private readonly GamificationService $gamification,
    ) {
    }

   public function index(Request $request): View
{
    $user = $request->user();
    $profile = $user->studentProfile;

    return view('learning.index', [
        'modules' => $this->learning->modulesFor($user),
        'profile' => $profile,
        'progress' => $this->gamification->levelProgress($profile?->xp ?? 0),
        'allBadges' => Badge::orderBy('id')->get(),
        'earnedBadgeIds' => $user->badges()->pluck('badges.id')->all(),
        'recentActivities' => $user->activities()->latest()->take(5)->get(),
    ]);
}

    public function showModule(Request $request, LearningModule $module): View
    {
        $user = $request->user();
        $this->authorizeModule($request, $module);

        $module->load('missions');
        $completedIds = $this->learning->completedMissionIds($user, $module);

        return view('learning.module', [
            'module' => $module,
            'completedIds' => $completedIds,
            'quizCompleted' => $this->learning->quizCompleted($user, $module),
            'allMissionsDone' => $module->missions->isNotEmpty()
                && count($completedIds) >= $module->missions->count(),
        ]);
    }

    public function showMission(Request $request, LearningMission $mission): View
    {
        $user = $request->user();
        $mission->load('module');
        $this->authorizeModule($request, $mission->module);

        // Kunci jawaban (correct_answer_index) sengaja TIDAK dikirim ke browser.
        $questions = collect($mission->quiz_data ?? [])
            ->map(fn (array $q) => [
                'question' => $q['question'],
                'options' => $q['options'],
            ])
            ->values();

        return view('learning.mission', [
            'mission' => $mission,
            'module' => $mission->module,
            // html_input=strip membuang tag HTML mentah, sehingga aman ditampilkan.
            'contentHtml' => Str::markdown($mission->content_markdown ?? '', [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
            'questions' => $questions,
            'completed' => $this->learning->missionCompleted($user, $mission),
        ]);
    }

    /**
     * Klaim XP misi. Jawaban kuis diverifikasi DI SINI karena servis XP tidak memeriksanya.
     */
    public function completeMission(QuizAnswersRequest $request, LearningMission $mission): RedirectResponse
    {
        $user = $request->user();
        $mission->load('module');
        $this->authorizeModule($request, $mission->module);

        $grade = $this->learning->gradeQuiz($mission->quiz_data ?? [], $request->validated()['answers']);

        if ($grade['percent'] < 100) {
            return back()->with('error', 'Jawaban belum tepat. Pelajari materinya lalu coba lagi.');
        }

        $levelBefore = $this->currentLevel($user);
        $result = $this->gamification->awardMissionXp($user, $mission->module, $mission);

        $redirect = redirect()->route('learning.modules.show', ['module' => $mission->module->slug]);

        if (! $result['awarded']) {
            return $redirect->with('warning', 'Misi ini sudah diselesaikan sebelumnya, XP tidak ditambahkan lagi.');
        }

        return $redirect->with('success', $this->rewardMessage('Misi selesai!', $result, $levelBefore));
    }

    /**
     * Halaman kuis modul: gabungan soal dari semua misi. Terbuka setelah semua misi selesai.
     */
    public function quiz(Request $request, LearningModule $module): View|RedirectResponse
    {
        $user = $request->user();
        $this->authorizeModule($request, $module);
        $module->load('missions');

        if ($reason = $this->quizBlockedReason($user, $module)) {
            return redirect()
                ->route('learning.modules.show', ['module' => $module->slug])
                ->with('warning', $reason);
        }

        $questions = $this->learning->moduleQuiz($module)
            ->map(fn (array $q) => [
                'question' => $q['question'],
                'options' => $q['options'],
            ])
            ->values();

        return view('learning.quiz', [
            'module' => $module,
            'questions' => $questions,
            'passPercent' => LearningService::QUIZ_PASS_PERCENT,
        ]);
    }

    public function submitQuiz(QuizAnswersRequest $request, LearningModule $module): RedirectResponse
    {
        $user = $request->user();
        $this->authorizeModule($request, $module);
        $module->load('missions');

        $moduleUrl = route('learning.modules.show', ['module' => $module->slug]);

        if ($reason = $this->quizBlockedReason($user, $module)) {
            return redirect($moduleUrl)->with('warning', $reason);
        }

        $grade = $this->learning->gradeQuiz(
            $this->learning->moduleQuiz($module),
            $request->validated()['answers']
        );

        if ($grade['percent'] < LearningService::QUIZ_PASS_PERCENT) {
            return back()->with(
                'error',
                'Skor kuis Anda '.(int) round($grade['percent']).'% ('.$grade['correct'].' dari '.$grade['total'].' benar). '
                .'Minimal lulus '.LearningService::QUIZ_PASS_PERCENT.'%. Pelajari ulang materi, lalu coba lagi.'
            );
        }

        $levelBefore = $this->currentLevel($user);
        $result = $this->gamification->awardModuleQuizXp($user, $module);

        if (! $result['awarded']) {
            return redirect($moduleUrl)->with('warning', 'Bonus kuis modul sudah diklaim sebelumnya.');
        }

        return redirect($moduleUrl)->with('success', $this->rewardMessage('Kuis modul lulus!', $result, $levelBefore));
    }

    private function authorizeModule(Request $request, LearningModule $module): void
    {
        abort_unless(
            $request->user()->studentProfile?->major === $module->major,
            403,
            'Modul ini bukan untuk jurusan Anda.'
        );
    }

    private function quizBlockedReason(User $user, LearningModule $module): ?string
    {
        if ($this->learning->quizCompleted($user, $module)) {
            return 'Kuis modul ini sudah diselesaikan dan bonus XP sudah diklaim.';
        }

        if (! $this->learning->missionsAllCompleted($user, $module)) {
            return 'Selesaikan semua misi terlebih dahulu untuk membuka kuis modul.';
        }

        return null;
    }

    private function currentLevel(User $user): int
    {
        return $this->gamification->calculateLevel($user->studentProfile?->xp ?? 0);
    }

    /** Pesan hasil klaim: XP, kenaikan level, dan badge baru. */
    private function rewardMessage(string $prefix, array $result, int $levelBefore): string
    {
        $message = $prefix.' +'.$result['xp_awarded'].' XP (total '.$result['total_xp'].' XP).';

        if ($result['level'] > $levelBefore) {
            $message .= ' Selamat, naik ke level '.$result['level'].'!';
        }

        $badges = collect($result['new_badges'])->pluck('name');

        if ($badges->isNotEmpty()) {
            $message .= ' Badge baru: '.$badges->implode(', ').'.';
        }

        return $message;
    }
    public function activities(Request $request): View
{
    $user = $request->user();
    $allowedTypes = [
        'assessment_completed' => 'Asesmen Kompetensi',
        'mission_completed' => 'Misi Belajar',
        'module_quiz_completed' => 'Kuis Modul',
        'badge_earned' => 'Badge Diraih',
        'interview_completed' => 'Simulasi Interview',
    ];

    $selectedType = $request->query('type');
    $validType = array_key_exists((string) $selectedType, $allowedTypes) ? (string) $selectedType : null;

    $activities = $user->activities()
        ->when($validType, fn ($q) => $q->where('type', $validType))
        ->latest()
        ->latest('id')
        ->paginate(15)
        ->withQueryString();

    return view('learning.activities', [
        'activities' => $activities,
        'allowedTypes' => $allowedTypes,
        'selectedType' => $validType,
        'profile' => $user->studentProfile,
        'progress' => $this->gamification->levelProgress($user->studentProfile?->xp ?? 0),
    ]);
}
}