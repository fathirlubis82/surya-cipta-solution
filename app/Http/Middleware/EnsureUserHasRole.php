<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user()) {
            return redirect()->route('login')
                ->with('auth_notice', 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.');
        }

        if ($request->user()->role !== $role) {
            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('customer.portal')
                ->with('error', 'Anda tidak memiliki izin mengakses halaman Admin.');
        }

        return $next($request);
    }
}
