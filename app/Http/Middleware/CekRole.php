<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Pastikan sesi login aktif
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pastikan role pengguna termasuk dalam role yang diizinkan
        if (!in_array($user->role, $roles)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses ke halaman ini.');
        }

        // Paksa ganti password jika flag mustChangePassword aktif
        if ($user->mustChangePassword && !$request->routeIs('password.change*') && !$request->routeIs('logout')) {
            return redirect()->route('password.change.form')
                ->with('warning', 'Demi keamanan, silakan ganti password default Anda terlebih dahulu.');
        }

        return $next($request);
    }
}
