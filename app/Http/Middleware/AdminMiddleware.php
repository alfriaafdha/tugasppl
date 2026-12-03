<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Silakan masuk sebagai Admin terlebih dahulu.');
        }

        if (! Auth::user()->isAdmin()) {
            abort(403, 'Halaman ini hanya dapat diakses Admin.');
        }

        return $next($request);
    }
}
