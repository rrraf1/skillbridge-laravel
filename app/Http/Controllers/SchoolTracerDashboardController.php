<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SchoolTracerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $school = $request->user()->schoolProfile;
        $tracerStudies = $school->tracerStudies();
        $latestStudies = $school->tracerStudies()
            ->latest('submitted_at')
            ->latest('id')
            ->get(['id', 'user_id', 'employment_status'])
            ->unique('user_id');

        $statusCounts = $latestStudies->countBy('employment_status');

        $statuses = [
            'employed' => 'Bekerja',
            'seeking' => 'Mencari kerja',
            'continuing_education' => 'Melanjutkan pendidikan',
            'entrepreneur' => 'Wirausaha',
        ];

        $statistics = collect($statuses)->mapWithKeys(fn (string $label, string $status) => [
            $status => [
                'label' => $label,
                'total' => (int) ($statusCounts[$status] ?? 0),
            ],
        ]);

        return view('school.tracer.index', [
            'school' => $school,
            'totalAlumni' => $latestStudies->count(),
            'statistics' => $statistics,
            'statusLabels' => $statuses,
            'tracerStudies' => (clone $tracerStudies)
                ->with(['user.studentProfile'])
                ->latest('submitted_at')
                ->paginate(10),
        ]);
    }
}
