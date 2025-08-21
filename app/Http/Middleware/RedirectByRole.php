<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $role = auth()->user()->role;
            if ($role === 'admin') {
                return redirect('/adminPanel');
            } elseif ($role === 'instruktur') {
                return redirect('/instrukturPanel');
            } elseif ($role === 'peserta') {
                return redirect('/pesertaPanel');
            }
        }
        return $next($request);
    }
}
