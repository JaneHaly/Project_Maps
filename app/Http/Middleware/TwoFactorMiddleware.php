<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TwoFactorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->session()->get('2fa_passed') !== $request->user()->id) {
            return redirect()->route('2fa.show');
        }

        return $next($request);
    }
}
