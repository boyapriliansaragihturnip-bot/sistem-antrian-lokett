<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PastikanPeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        $halamanLogin = $peran === 'admin' ? 'admin.login' : 'login';
        $user = Auth::user() ?? $request->user();

        if (! $user) {
            return redirect()->guest(route($halamanLogin));
        }

        if (! (bool) $user->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route($halamanLogin)
                ->withErrors([
                    'login' => 'Akun Anda dinonaktifkan. Hubungi administrator.',
                    'username' => 'Akun Anda dinonaktifkan. Hubungi administrator.',
                ]);
        }

        if ($user->role !== $peran) {
            $rumah = $user->role === 'admin' ? 'admin.dashboard' : 'petugas.portal';

            if (! $request->routeIs($rumah)) {
                return redirect()->route($rumah)
                    ->with('galat', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }

        return $next($request);
    }
}