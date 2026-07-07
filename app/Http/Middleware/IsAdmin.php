<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan apakah role-nya 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, tendang ke halaman dashboard user
        if (Auth::check()) {
            return redirect('/user/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        // Jika belum login, redirect ke halaman login
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    }
}