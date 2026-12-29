<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (!request()->user() || Auth::user()->role != 1) {
            session()->flash('error', 'Access denied.');
            return redirect()->back();
        }

        return $next($request);
    }
}
