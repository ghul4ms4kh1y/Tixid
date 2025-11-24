<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class isUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role == 'user') {
            //jika sudah login dan rolenya user
            //return $next -> boleh akses
            return $next($request);
        }else {
            //jika belum login/bukan user
            return redirect()->route('login')->with('error', 'Silahkan login!');
        }
    }
}
