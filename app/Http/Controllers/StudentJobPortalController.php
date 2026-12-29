<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobApplicationRequest;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Services\JobApplicationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentJobPortalController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'major' => ['nullable', Rule::in(['RPL', 'TKJ'])],
        ]);

        $vacancies = JobVacancy::query()
            ->with('company')
            ->where('is_active', true)
            ->where(fn($query) => $query
                ->whereNull('deadline_at')
                ->orWhereDate('deadline_at', '>=', today()))
            ->when($filters['major'] ?? null, fn($query, $major) => $query
                ->whereIn('major_required', [$major, 'all']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('jobs.index', [
            'vacancies' => $vacancies,
            'major' => $filters['major'] ?? null,
        ]);
    }

    public function show(Request $request, JobVacancy $jobVacancy): View
    {
        $student = $request->user();
        $application = $student->jobApplications()
            ->where('job_vacancy_id', $jobVacancy->id)
            ->first();

        $deadlineIsOpen = ! $jobVacancy->deadline_at
            || $jobVacancy->deadline_at->toDateString() >= today()->toDateString();

        $canApply = $jobVacancy->is_active
            && $deadlineIsOpen
            && in_array($jobVacancy->major_required, ['all', $student->studentProfile->major], true)
            && $application === null;

        return view('jobs.show', [
            'vacancy' => $jobVacancy,
            'application' => $application,
            'hasCv' => $student->cv()->exists(),
            'canApply' => $canApply,
        ]);
    }

    public function apply(JobApplicationRequest $request, JobVacancy $jobVacancy, JobApplicationService $applications): RedirectResponse
    {
        $applications->apply(
            $request->user(),
            $jobVacancy,
            $request->validated('cover_letter')
        );

        return redirect()
            ->route('jobs.show', $jobVacancy)
            ->with('success', 'Lamaran berhasil dikirim.');
    }

    public function withdraw(
        Request $request,
        JobApplication $jobApplication,
        JobApplicationService $applications
    ): RedirectResponse {
        abort_unless($jobApplication->user_id === $request->user()->id, 403);

        $applications->withdraw($jobApplication);

        return redirect()
            ->route('jobs.show', $jobApplication->job_vacancy_id)
            ->with('success', 'Lamaran berhasil dibatalkan.');
    }
}
