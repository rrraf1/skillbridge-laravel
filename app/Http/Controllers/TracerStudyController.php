<?php

namespace App\Http\Controllers;

use App\Http\Requests\TracerStudyRequest;
use App\Models\TracerStudy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TracerStudyController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $profile = $student->studentProfile;
        $latestStudy = $student->tracerStudies()->latest('submitted_at')->first();
        $tracerStudies = $student->tracerStudies()
            ->latest('submitted_at')
            ->paginate(10);

        $statusLabels = [
            'employed' => 'Bekerja',
            'seeking' => 'Mencari kerja',
            'continuing_education' => 'Melanjutkan pendidikan',
            'entrepreneur' => 'Wirausaha',
        ];

        return view('tracer.index', [
            'profile' => $profile,
            'tracerStudies' => $tracerStudies,
            'latestStudy' => $latestStudy,
            'statusLabels' => $statusLabels,
        ]);
    }

    public function store(TracerStudyRequest $request): RedirectResponse
    {
        $student = $request->user();
        $profile = $student->studentProfile;

        if (! $profile?->school_id) {
            return redirect()
                ->route('profile.edit')
                ->with('warning', 'Lengkapi sekolah pada profil Anda sebelum mengisi tracer study.');
        }

        $validated = $request->validated();

        TracerStudy::updateOrCreate(
            [
                'user_id' => $student->id,
                'graduation_year' => $validated['graduation_year'],
            ],
            [
                'school_id' => $profile->school_id,
                'full_name' => $validated['full_name'],
                'major' => $profile->major,
                'employment_status' => $validated['employment_status'],
                'company_name' => $validated['company_name'] ?? null,
                'role' => $validated['role'] ?? null,
                'monthly_salary' => $validated['monthly_salary'] ?? null,
                'feedback_for_school' => $validated['feedback_for_school'] ?? null,
                'submitted_at' => now(),
            ]
        );

        return redirect()
            ->route('tracer.index')
            ->with('success', 'Tracer study berhasil disimpan.');
    }
}
