<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Hanya izinkan pengguna dengan role admin.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'admin') {
            return redirect()->route('catalog.index')
                ->with('error', 'Akses ditolak. Halaman tersebut khusus untuk admin toko.');
        }

        return $next($request);
    }
}
