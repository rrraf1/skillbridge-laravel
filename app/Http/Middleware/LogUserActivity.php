<?php

namespace App\Http\Middleware;

use App\Models\UserActivity;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = $request->user();
        $isMutation = in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true);

        if ($user && $isMutation && $response->getStatusCode() < 400) {
            try {
                UserActivity::create([
                    'user_id' => $user->id,
                    'type' => 'http_action',
                    'description' => sprintf(
                        '%s %s',
                        $request->method(),
                        $request->route()?->getName() ?? $request->path()
                    ),
                    'xp_earned' => 0,
                    'metadata' => [
                        'method' => $request->method(),
                        'route' => $request->route()?->getName(),
                        'path' => $request->path(),
                        'status_code' => $response->getStatusCode(),
                        'ip' => $request->ip(),
                    ],
                ]);
            } catch (\Throwable $e) {
                Log::warning('Failed to log user activity: '.$e->getMessage());
            }
        }

        return $response;
    }
}