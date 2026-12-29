<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationStatusRequest;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Services\JobApplicationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompanyApplicantController extends Controller
{
    public function index(Request $request, JobVacancy $jobVacancy): View
    {
        $this->authorizeVacancy($request, $jobVacancy);

        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['submitted', 'reviewed', 'interviewing', 'hired', 'rejected', 'withdrawn'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        if (! empty($filters['from']) && ! empty($filters['to']) && $filters['from'] > $filters['to']) {
            throw ValidationException::withMessages([
                'to' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
            ]);
        }

        $applications = $jobVacancy->applications()
            ->with(['user.studentProfile.school', 'cv'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('applied_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('applied_at', '<=', $to))
            ->latest('applied_at')
            ->paginate(10)
            ->withQueryString();

        return view('company.jobs.applicants', [
            'vacancy' => $jobVacancy,
            'applications' => $applications,
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, JobApplication $jobApplication, JobApplicationService $applications): View
    {
        $this->authorizeApplication($request, $jobApplication);
        $jobApplication->load(['jobVacancy', 'user.studentProfile.school', 'cv']);

        return view('company.applications.show', [
            'application' => $jobApplication,
            'nextStatuses' => $applications->nextStatuses($jobApplication->status),
        ]);
    }

    public function update(ApplicationStatusRequest $request, JobApplication $jobApplication, JobApplicationService $applications): RedirectResponse
    {
        $this->authorizeApplication($request, $jobApplication);
        $validated = $request->validated();

        $applications->updateStatus(
            $jobApplication,
            $validated['status'],
            $validated['reviewer_notes'] ?? null
        );

        return redirect()
            ->route('company.applications.show', $jobApplication)
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }

    private function authorizeVacancy(Request $request, JobVacancy $jobVacancy): void
    {
        abort_unless(
            $jobVacancy->company_id === $request->user()->companyProfile->id,
            403,
            'Anda tidak berhak melihat pelamar lowongan ini.'
        );
    }

    private function authorizeApplication(Request $request, JobApplication $jobApplication): void
    {
        abort_unless(
            $jobApplication->jobVacancy()->where('company_id', $request->user()->companyProfile->id)->exists(),
            403,
            'Anda tidak berhak mengakses lamaran ini.'
        );
    }
}
