<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResumeRequest;
use App\Models\Cv;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResumeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['cv', 'studentProfile.school', 'portfolios']);
        $cv = $user->cv;

        return view('resume.index', [
            'cv' => $cv,
            'draft' => $cv ? $this->fromCv($cv) : $this->prefillFromProfile($user),
            'hasSavedCv' => $cv !== null,
        ]);
    }

    public function save(ResumeRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Cv::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'major' => $validated['major'],
                'summary' => $validated['summary'] ?? null,
                'skills' => array_values($validated['skills'] ?? []),
                'education' => array_values($validated['education'] ?? []),
                'experience' => array_values($validated['experience'] ?? []),
                'projects' => array_values($validated['projects'] ?? []),
            ]
        );

        return redirect()
            ->route('resume.index')
            ->with('success', 'CV ATS Anda berhasil disimpan.');
    }

    public function print(Request $request): View|RedirectResponse
    {
        $cv = $request->user()->cv;

        if (! $cv) {
            return redirect()
                ->route('resume.index')
                ->with('warning', 'Simpan CV Anda terlebih dahulu sebelum membuka versi cetak PDF.');
        }

        return view('resume.print', [
            'draft' => $this->fromCv($cv),
        ]);
    }

    private function fromCv(Cv $cv): array
    {
        return [
            'full_name' => $cv->full_name,
            'email' => $cv->email,
            'phone' => $cv->phone,
            'address' => $cv->address,
            'major' => $cv->major,
            'summary' => $cv->summary,
            'skills' => $cv->skills ?? [],
            'education' => $cv->education ?? [],
            'experience' => $cv->experience ?? [],
            'projects' => $cv->projects ?? [],
        ];
    }

    private function prefillFromProfile(User $user): array
    {
        $profile = $user->studentProfile;
        $addressParts = array_filter([$profile?->city, $profile?->province]);

        $education = [];
        if ($profile?->school?->school_name) {
            $education[] = [
                'school' => $profile->school->school_name,
                'major' => $profile->major,
                'year' => null,
            ];
        }

        $projects = $user->portfolios
            ->sortByDesc('created_at')
            ->take(5)
            ->map(fn ($portfolio) => [
                'name' => $portfolio->title,
                'tech' => implode(', ', $portfolio->tech_stack ?? []),
                'description' => Str::limit($portfolio->description, 220),
            ])
            ->values()
            ->all();

        return [
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => null,
            'address' => implode(', ', $addressParts) ?: null,
            'major' => $profile?->major ?? 'RPL',
            'summary' => $profile?->bio,
            'skills' => $profile?->skills ?? [],
            'education' => $education,
            'experience' => [],
            'projects' => $projects,
        ];
    }
}