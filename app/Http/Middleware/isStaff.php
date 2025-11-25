<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class isStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check() && Auth::user()->role == 'staff') {
            // jika sudah login dan role nya staf
            // return $next : meperbolehkan untuk melanjutkan akses ke halama
        return $next($request);
        } else {
            // jika bukan staff, dikembalikan ke home
            return redirect()->route('home');
        }
    }
}
