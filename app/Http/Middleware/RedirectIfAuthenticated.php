<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Si el usuario ya está autenticado, lo redirige al dashboard.
     */
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        if (Auth::check()) {
            return redirect(RouteServiceProvider::HOME);
        }

        return $next($request);
    }
}
