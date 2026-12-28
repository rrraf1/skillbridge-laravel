<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Services\AssessmentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\SubmitAssessmentRequest;
use Throwable;

class AssessmentController extends Controller
{
    public function __construct(private readonly AssessmentService $assessments)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

                return view('assessment.index', [
            'assessments' => $this->assessments->availableFor($user),
            'inProgress' => $user->assessmentAttempts()
                ->whereNull('completed_at')
                ->get()
                ->keyBy('assessment_id'),
            'history' => $user->assessmentAttempts()
                ->with('assessment')
                ->whereNotNull('completed_at')
                ->latest('completed_at')
                ->latest('id')
                ->paginate(10),
            'service' => $this->assessments,
        ]);
    }

    public function start(Request $request, Assessment $assessment): RedirectResponse
    {
        $user = $request->user();

        abort_unless($assessment->is_active, 404);
        abort_unless(
            $user->studentProfile?->major === $assessment->major,
            403,
            'Asesmen ini tidak sesuai dengan jurusan anda.'
        );

        $attempt = $this->assessments->start($user, $assessment);

        return redirect()->route('assessment.show', $attempt);
    }


           public function show(Request $request, AssessmentAttempt $attempt): View|RedirectResponse
    {
        abort_unless(
            $attempt->user_id === $request->user()->id,
            403,
            'Anda tidak berhak mengakses asesmen ini.'
        );

        if ($attempt->completed_at) {
            return redirect()->route('assessment.report', $attempt);
        }

        // Waktu habis saat siswa tidak aktif = nilai otomatis dengan jawaban kosong.
        if ($this->assessments->isExpired($attempt)) {
            $this->assessments->submit($attempt, []);

            return redirect()
                ->route('assessment.report', $attempt)
                ->with('warning', 'Waktu pengerjaan telah habis, asesmen dinilai otomatis.');
        }

        $attempt->load('assessment');

        $questions = $attempt->assessment
            ->questions()
            ->orderBy('order_index')
            ->get(['id', 'assessment_id', 'question_text', 'options', 'skill_tested', 'order_index']);

        return view('assessment.show', [
            'attempt' => $attempt,
            'questions' => $questions,
            'remainingSeconds' => $this->assessments->remainingSeconds($attempt),
        ]);
    }

        public function submit(SubmitAssessmentRequest $request, AssessmentAttempt $attempt): RedirectResponse
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);

        if ($attempt->completed_at) {
            return redirect()->route('assessment.report', $attempt);
        }

               $answers = $request->validated()['answers'] ?? [];
        $late = $this->assessments->isExpired($attempt, AssessmentService::GRACE_SECONDS);

        try {
            $this->assessments->submit($attempt, $late ? [] : $answers);
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menyimpan jawaban. Silakan coba lagi.');
        }

        return redirect()
            ->route('assessment.report', $attempt)
            ->with(
                $late ? 'warning' : 'success',
                $late
                    ? 'Jawaban dikirim setelah batas waktu, sehingga tidak dinilai.'
                    : 'Asesmen berhasil dikirim.'
            );
    }


       public function report(Request $request, AssessmentAttempt $attempt): View|RedirectResponse
    {
        abort_unless(
            $attempt->user_id === $request->user()->id,
            403,
            'Anda tidak berhak mengakses asesmen ini.'
        );

        if (! $attempt->completed_at) {
            return redirect()->route('assessment.show', $attempt);
        }

        $attempt->load(['assessment', 'answers']);
        $score = (float) $attempt->score;

        return view('assessment.report', [
            'attempt' => $attempt,
            'score' => $score,
            'level' => $this->assessments->readinessLabel($score),
            'skills' => $this->assessments->skillBreakdown($attempt),
            'modules' => $this->assessments->recommendedModules($attempt),
        ]);
    }

}