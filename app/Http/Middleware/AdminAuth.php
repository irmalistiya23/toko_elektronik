<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::get('is_admin')) {
            return $next($request);
        }
        return redirect()->route('login')->withErrors(['auth' => 'Harus login dulu sebagai admin!']);
    }
}
