<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Middleware untuk mengecek role user
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login')->with('gagal', 'Silakan login terlebih dahulu.');
        }

        $userRole = auth()->user()->role;

        if (!in_array($userRole, $roles)) {
            return redirect('/beranda')->with('gagal', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
