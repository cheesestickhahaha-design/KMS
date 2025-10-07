<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Ensure the authenticated user has one of the required roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // If mismatched role, redirect them to their active dashboard
        return $this->redirectToDashboard($user->role);
    }

    private function redirectToDashboard(string $role)
    {
        if ($role === 'Dean') {
            return redirect()->route('dean.dashboard');
        }
        if ($role === 'Faculty') {
            return redirect()->route('faculty.dashboard');
        }
        if ($role === 'Evaluator') {
            return redirect()->route('evaluator.dashboard');
        }
        return redirect()->route('dashboard');
    }
}
