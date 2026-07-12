<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ... $roles)
    {
        $user = Auth::user();

        foreach($roles as $role) {
            if($role == 'notAdmin') {
                if ($user === null) return $next($request);
                if($user->checkRole($role)) return $next($request);
                return abort(403);
            }
        }

        if ($user === null) {
            return redirect()->route('login');
        }

        foreach($roles as $role) {
            if($user->checkRole($role)) return $next($request);
        }

        return abort(403);
    }
}
