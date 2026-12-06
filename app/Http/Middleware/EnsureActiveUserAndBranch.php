<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUserAndBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user) {
            return $next($request);
        }

        if ($user->status !== 'active' || ! $user->hasActiveBranch()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('filament.admin.auth.login')
                ->withErrors([
                    'data.email' => $user->status !== 'active'
                        ? 'تم تعطيل حسابك، يرجى مراجعة مدير النظام.'
                        : 'فرعك غير نشط أو لم يتم تعيين فرع لحسابك، يرجى مراجعة مدير النظام.',
                ]);
        }

        return $next($request);
    }
}