<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InstructorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || (! $request->user()->is_instructor && ! $request->user()->is_admin)) {
            abort(403, 'Instructor access required.');
        }

        return $next($request);
    }
}