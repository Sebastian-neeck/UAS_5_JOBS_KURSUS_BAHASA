<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Cek role user
        if ($role === 'admin' && $user->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
        
        if ($role === 'teacher' && $user->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        if ($role === 'student' && $user->role !== 'student') {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}