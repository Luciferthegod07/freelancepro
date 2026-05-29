<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        $requiredRole = strtolower(trim($role));

        if ($userRole !== $requiredRole) {
            return redirect('/dashboard');
        }

        return $next($request);
    }
}