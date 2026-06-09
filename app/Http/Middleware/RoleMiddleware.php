<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // إذا كان الأدمن، يسمح له بالدخول لأي صفحة
        if ($user->isAdmin()) {
            return $next($request);
        }

        // التحقق من وجود الدور المطلوب
        foreach ($roles as $role) {
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // توجيه للمستخدم إلى اللوحة المناسبة
        if ($user->isCompany()) {
            return redirect()->route('dashboard.company.index');
        }
        
        if ($user->isStaff()) {
            return redirect()->route('dashboard.staff.dashboard');
        }

        return abort(403, 'ليس لديك صلاحية للوصول لهذه الصفحة');
    }
}