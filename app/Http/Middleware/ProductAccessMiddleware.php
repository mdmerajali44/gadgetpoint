<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user();

        if (!$admin) {
            return redirect()->route('login');
        }

        $role = strtolower(trim($admin->role));

        if (!in_array($role, ['admin', 'super admin'], true)) {
            abort(403, 'এই পেজে প্রবেশ করার অনুমতি আপনার নেই।');
        }

        return $next($request);
    }
}