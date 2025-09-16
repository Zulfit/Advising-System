<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            if ($request->routeIs('lecturer.*')) {
                return route('lecturer.login'); // Redirect lecturers
            } elseif ($request->routeIs('student.*')) {
                return route('student.login'); // Redirect students
            }
        }
    }


}
