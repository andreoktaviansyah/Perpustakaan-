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
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            // Redirect ke dashboard sesuai role mereka
            return match($userRole) {
                'admin' => redirect()->route('dashboard.admin')->with('error', 'Anda tidak memiliki akses ke halaman tersebut'),
                'petugas' => redirect()->route('dashboard.petugas')->with('error', 'Anda tidak memiliki akses ke halaman tersebut'),
                'user' => redirect()->route('dashboard.user')->with('error', 'Anda tidak memiliki akses ke halaman tersebut'),
                default => redirect()->route('login')
            };
        }

        return $next($request);
    }
}
