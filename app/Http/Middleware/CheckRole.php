<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user || !$user->role || !in_array($user->role->name, $roles)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}