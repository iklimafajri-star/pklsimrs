<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $jabatan = trim(session('pegawai_jabatan') ?? '');
        $role = trim($role);

        if (strcasecmp($jabatan, $role) !== 0) {
            return redirect()->route('welcome')->with('error', 'Anda tidak bisa mengakses halaman ini!');
        }

        return $next($request);
    }
}