<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isAdmin()) {
            // توجيه المستخدمين غير الأدمن إلى لوحتهم المناسبة
            if (auth()->user()->isCompany()) {
                return redirect()->route('dashboard.company.index');
            }
            return redirect()->route('dashboard.index');
        }

        return $next($request);
    }
}