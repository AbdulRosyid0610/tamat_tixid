<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        //kalo login tapi bukan staff
        if (Auth::user()->role !== 'staff') {
            return redirect()->route('home');
        }

        //kalo staff ya lanjut
        return $next($request);
    }
}
