<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();
        if (!$user instanceof User || $user->role != 1) {
            session()->flash('error', 'Access denied.');
            return redirect()->back();
        }

        return $next($request);
    }
}
