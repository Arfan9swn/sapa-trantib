<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Hanya super_admin yang boleh mengakses area yang dilindungi middleware ini.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userRole = session('auth_user_role') ?? 'warga';

        if (strtolower($userRole) !== 'super_admin') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Hanya super admin yang dapat mengakses halaman ini.',
                ], 403);
            }

            return back()->withErrors([
                'error' => 'Hanya super admin yang dapat mengakses halaman ini.',
            ]);
        }

        return $next($request);
    }
}
