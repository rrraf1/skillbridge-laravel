<?php

namespace App\Http\Controllers;

use App\Services\AssessmentService;
use App\Services\GamificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AssessmentService $assessments,
        private readonly GamificationService $gamification,
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Dashboard untuk role lain (school & company) tetap memakai view generik.
        if (! $user->isStudent()) {
            return view('dashboard.index');
        }

        $profile = $user->studentProfile;

        // Skor kesiapan = attempt selesai TERAKHIR (bukan yang tertinggi).
        $latestAttempt = $user->assessmentAttempts()
            ->with('assessment')
            ->whereNotNull('completed_at')
            ->latest('completed_at')
            ->latest('id')
            ->first();

        return view('dashboard.student', [
            'profile' => $profile,
            'progress' => $this->gamification->levelProgress($profile?->xp ?? 0),
            'latestAttempt' => $latestAttempt,
            'readiness' => $latestAttempt
                ? $this->assessments->readinessLabel((float) $latestAttempt->score)
                : null,
            'modules' => $latestAttempt
                ? $this->assessments->recommendedModules($latestAttempt)
                : collect(),
            'badges' => $user->badges()->get(),
            'activities' => $user->activities()
                ->where('type', '!=', 'http_action')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}