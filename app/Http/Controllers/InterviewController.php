<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitInterviewRequest;
use App\Models\InterviewSession;
use App\Models\User;
use App\Services\GamificationService;
use App\Services\InterviewService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class InterviewController extends Controller
{
    public function __construct(
        private readonly InterviewService $interviews,
        private readonly GamificationService $gamification,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $major = $user->studentProfile?->major ?? 'RPL';

        $inProgress = $user->interviewSessions()
            ->where('major', $major)
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        $history = $user->interviewSessions()
            ->where('status', 'completed')
            ->latest('completed_at')
            ->latest('id')
            ->paginate(10);

        return view('interview.index', [
            'major' => $major,
            'inProgress' => $inProgress,
            'history' => $history,
            'service' => $this->interviews,
        ]);
    }

    public function start(Request $request): RedirectResponse
    {
        $session = $this->interviews->start($request->user());

        return redirect()->route('interview.show', $session);
    }

    public function show(Request $request, InterviewSession $session): View|RedirectResponse
    {
        $this->authorizeSession($request, $session);

        if ($session->status === 'completed') {
            return redirect()->route('interview.result', $session);
        }

        return view('interview.show', [
            'session' => $session,
            'questions' => array_values($session->questions ?? []),
        ]);
    }

    public function submit(SubmitInterviewRequest $request, InterviewSession $session): RedirectResponse
    {
        $this->authorizeSession($request, $session);

        if ($session->status === 'completed') {
            return redirect()->route('interview.result', $session);
        }

        $user = $request->user();
        $levelBefore = $this->gamification->calculateLevel($user->studentProfile?->xp ?? 0);

        try {
            $completed = $this->interviews->submit($session, $request->validated()['answers'] ?? []);
            $reward = $this->gamification->awardInterviewXp($user, $completed);
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan jawaban interview. Silakan coba lagi.');
        }

        $message = $this->rewardMessage($reward, $levelBefore);

        return redirect()
            ->route('interview.result', $completed)
            ->with('success', $message);
    }

    public function result(Request $request, InterviewSession $session): View|RedirectResponse
    {
        $this->authorizeSession($request, $session);

        if ($session->status !== 'completed') {
            return redirect()->route('interview.show', $session);
        }

        $score = (float) ($session->overall_score ?? 0);

        return view('interview.result', [
            'session' => $session,
            'score' => $score,
            'label' => $this->interviews->scoreLabel($score),
            'feedback' => $session->feedback_data ?? [],
        ]);
    }

    private function authorizeSession(Request $request, InterviewSession $session): void
    {
        abort_unless(
            $session->user_id === $request->user()->id,
            403,
            'Anda tidak berhak mengakses sesi wawancara ini.'
        );
    }

    private function rewardMessage(array $reward, int $levelBefore): string
    {
        if (! $reward['awarded']) {
            return 'Simulasi wawancara selesai.';
        }

        $message = 'Simulasi wawancara selesai! +'.$reward['xp_awarded'].' XP (total '.$reward['total_xp'].' XP).';

        if ($reward['level'] > $levelBefore) {
            $message .= ' Selamat, naik ke level '.$reward['level'].'!';
        }

        $badges = collect($reward['new_badges'])->pluck('name');

        if ($badges->isNotEmpty()) {
            $message .= ' Badge baru: '.$badges->implode(', ').'.';
        }

        return $message;
    }
}