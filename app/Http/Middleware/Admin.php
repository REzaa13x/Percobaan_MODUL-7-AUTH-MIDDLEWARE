<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // cek apakah admin sudah login
        if (Auth::guard('admin')->check()) {
            return $next($request);
        }

        // jika bukan admin, redirect ke halaman login admin
        return redirect('/admin/login');
    }
}
