<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::get('is_user')) {
            return $next($request);
        }
        return redirect()->route('login')->withErrors(['auth' => 'Harus login dulu sebagai user!']);
    }
}