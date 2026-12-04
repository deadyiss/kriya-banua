<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * FR-03 & FR-07 & NFR-03: Batasi akses per peran dan tolak akun nonaktif.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan oleh administrator.']);
        }

        if (! $user->hasRole(...$roles)) {
            abort(403, 'Akses ditolak: halaman ini tidak sesuai dengan peran akun Anda.');
        }

        return $next($request);
    }
}
