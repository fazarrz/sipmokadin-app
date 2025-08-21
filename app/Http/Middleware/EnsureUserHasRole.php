<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     * @param  array|string  $roles  Role atau daftar role yang diizinkan
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!auth()->check()) {
            abort(403, 'Anda harus login untuk mengakses halaman ini.');
        }

        // Kalau role user tidak ada di daftar role yang diizinkan
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Anda tidak punya akses ke panel ini.');
        }

        return $next($request);
    }
}
