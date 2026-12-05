<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Keeps client accounts inside the portal. */
class EnsureStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isClient()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Forbidden.'], 403)
                : redirect()->route('portal.home');
        }

        return $next($request);
    }
}
