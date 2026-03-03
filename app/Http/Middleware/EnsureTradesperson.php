<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTradesperson
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isTradesperson()) {
            abort(403, 'Samo obrtnici mogu pristupiti ovoj stranici.');
        }

        return $next($request);
    }
}
