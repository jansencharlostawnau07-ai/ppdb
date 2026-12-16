<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePpdbAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check() || ! auth()->user()->isPpdbAdmin()) {
            abort(403, 'Akses hanya untuk administrator PPDB.');
        }

        return $next($request);
    }
}
