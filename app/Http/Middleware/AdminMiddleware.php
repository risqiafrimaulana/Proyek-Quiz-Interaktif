<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek: Apakah user sudah login?
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login dulu');
        }

        // Cek: Apakah user adalah admin?
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Halaman ini hanya untuk Admin!');
        }

        // Kalau lolos semua pengecekan, boleh masuk
        return $next($request);
    }
}