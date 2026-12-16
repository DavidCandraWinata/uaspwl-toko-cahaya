<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (! in_array($request->user()->role, $roles, true)) {
            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak! Halaman ini khusus untuk Kasir.');
            }

            return redirect()->route('kasir.pos')->with('error', 'Akses ditolak! Halaman ini khusus untuk Admin.');
        }

        return $next($request);
    }
}
