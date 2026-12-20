<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->hasRole('admin')) {
            return $next($request);
        }

        
        if ($request->routeIs('profile.*', 'logout')) {
            return $next($request);
        }

        $isComplete = match (true) {
            $user->hasRole('student') => $user->studentProfile !== null
                && filled($user->studentProfile->major)
                && filled($user->studentProfile->province)
                && filled($user->studentProfile->city),

            $user->hasRole('school') => $user->schoolProfile !== null
                && filled($user->schoolProfile->school_name)
                && filled($user->schoolProfile->province)
                && filled($user->schoolProfile->city),

            $user->hasRole('company') => $user->companyProfile !== null
                && filled($user->companyProfile->company_name)
                && filled($user->companyProfile->industry)
                && filled($user->companyProfile->location),

            default => true,
        };

        if (! $isComplete) {
            return redirect()
                ->route('profile.edit')
                ->with('warning', 'Mohon lengkapi profil Anda terlebih dahulu sebelum melanjutkan.');
        }

        return $next($request);
    }
}