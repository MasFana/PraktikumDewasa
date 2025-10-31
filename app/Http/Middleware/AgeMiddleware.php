<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->cookie('user_age');
        if (!$age || $age < 18) {
            return redirect()->route('normal.page')
                ->with('error', 'Anda harus berusia 18 tahun ke atas untuk mengakses halaman ini.');
        }
        return $next($request);
    }
}
