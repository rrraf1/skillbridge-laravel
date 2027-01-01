<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobVacancyRequest;
use App\Models\JobVacancy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompanyJobVacancyController extends Controller
{
    public function index(Request $request): View
    {
        $vacancies = $request->user()->companyProfile
            ->jobVacancies()
            ->latest()
            ->paginate(10);

        return view('company.jobs.index', [
            'vacancies' => $vacancies,
        ]);
    }

    public function create(): View
    {
        return view('company.jobs.create');
    }

    public function store(JobVacancyRequest $request): RedirectResponse
    {
        $request->user()->companyProfile->jobVacancies()->create($request->validated());

        return redirect()
            ->route('company.jobs.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function show(Request $request, JobVacancy $jobVacancy): View
    {
        $this->authorizeVacancy($request, $jobVacancy);

        return view('company.jobs.show', [
            'vacancy' => $jobVacancy,
        ]);
    }

    public function edit(Request $request, JobVacancy $jobVacancy): View
    {
        $this->authorizeVacancy($request, $jobVacancy);

        return view('company.jobs.edit', [
            'vacancy' => $jobVacancy,
        ]);
    }

    public function update(JobVacancyRequest $request, JobVacancy $jobVacancy): RedirectResponse
    {
        $this->authorizeVacancy($request, $jobVacancy);
        $jobVacancy->update($request->validated());

        return redirect()
            ->route('company.jobs.show', $jobVacancy)
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, JobVacancy $jobVacancy): RedirectResponse
    {
        $this->authorizeVacancy($request, $jobVacancy);
        $jobVacancy->update(['is_active' => ! $jobVacancy->is_active]);

        $message = $jobVacancy->is_active
            ? 'Lowongan berhasil diaktifkan.'
            : 'Lowongan berhasil dinonaktifkan.';

        return redirect()
            ->route('company.jobs.show', $jobVacancy)
            ->with('success', $message);
    }

    public function destroy(Request $request, JobVacancy $jobVacancy): RedirectResponse
    {
        $this->authorizeVacancy($request, $jobVacancy);
        $jobVacancy->delete();

        return redirect()
            ->route('company.jobs.index')
            ->with('success', 'Lowongan dan riwayat lamarannya berhasil dihapus.');
    }

    private function authorizeVacancy(Request $request, JobVacancy $jobVacancy): void
    {
        abort_unless(
            $jobVacancy->company_id === $request->user()->companyProfile->id,
            403,
            'Anda tidak berhak mengakses lowongan ini.'
        );
    }
}
