<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        if(!Session::get('user_id'))
        {
            return redirect('/');
        }

        $role_id = Session::get('role_id');

        // mapping role
        if($role == 'admin' && $role_id != 1)
        {
            abort(403, 'Akses khusus admin');
        }

        if($role == 'petugas' && $role_id != 2)
        {
            abort(403, 'Akses khusus petugas');
        }

        if($role == 'peminjam' && $role_id != 3)
        {
            abort(403, 'Akses khusus peminjam');
        }

        return $next($request);
    }
}
