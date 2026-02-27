<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class AuthMiddleware
{
    public function handle($request, Closure $next)
    {
        if(!Session::get('user_id'))
        {
            return redirect('/');
        }

        return $next($request);
    }
}

