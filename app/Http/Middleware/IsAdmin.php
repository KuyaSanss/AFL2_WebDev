<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    // Authorization: user sudah login (dicek middleware 'auth'), di sini dicek apakah role-nya admin.
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'admin') {
            abort(403, 'Halaman ini khusus admin.');
        }

        return $next($request);
    }
}
