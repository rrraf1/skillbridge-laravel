<?php

namespace App\Http\Controllers;

use App\Http\Requests\GlobalSearchRequest;
use App\Models\JobVacancy;
use App\Models\LearningModule;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;

class GlobalSearchController extends Controller
{
    public function index(GlobalSearchRequest $request): View
    {
        $student = $request->user();
        $keyword = trim((string) $request->validated('q'));
        $jobs = collect();
        $modules = collect();
        $portfolios = collect();

        if ($keyword !== '') {
            $pattern = '%'.$keyword.'%';
            $major = $student->studentProfile->major;
            $jobs = $this->searchJobs($major, $pattern);
            $modules = $this->searchModules($major, $pattern);
            $portfolios = $this->searchPortfolios($student, $pattern);
        }

        return view('search.index', [
            'keyword' => $keyword,
            'jobs' => $jobs,
            'modules' => $modules,
            'portfolios' => $portfolios,
        ]);
    }

    private function searchJobs(string $major, string $pattern): LengthAwarePaginator
    {
        return JobVacancy::query()
            ->with('company')
            ->where('is_active', true)
            ->where(fn ($query) => $query
                ->whereNull('deadline_at')
                ->orWhereDate('deadline_at', '>=', today()))
            ->whereIn('major_required', ['all', $major])
            ->where(function ($query) use ($pattern) {
                $query->whereAny(['title', 'description', 'location', 'requirements'], 'like', $pattern)
                    ->orWhereHas('company', fn ($companyQuery) => $companyQuery->where('company_name', 'like', $pattern));
            })
            ->latest()
            ->paginate(10, ['*'], 'jobs_page')
            ->withQueryString();
    }

    private function searchModules(string $major, string $pattern): LengthAwarePaginator
    {
        return LearningModule::query()
            ->where('major', $major)
            ->whereAny(['title', 'description', 'skill'], 'like', $pattern)
            ->orderBy('order_index')
            ->paginate(10, ['*'], 'modules_page')
            ->withQueryString();
    }

    private function searchPortfolios(User $student, string $pattern): LengthAwarePaginator
    {
        return $student->portfolios()
            ->whereAny(['title', 'description', 'tech_stack'], 'like', $pattern)
            ->latest()
            ->paginate(10, ['*'], 'portfolios_page')
            ->withQueryString();
    }
}
