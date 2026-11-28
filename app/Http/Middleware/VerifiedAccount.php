<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifiedAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->status === 'pending') {
            return redirect()->route('user.dashboard')
                ->with('warning', 'Akun Anda masih menunggu verifikasi administrator.');
        }

        if ($user->status === 'rejected') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Akun Anda telah ditolak. Hubungi administrator.');
        }

        return $next($request);
    }
}
