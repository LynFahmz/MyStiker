<?php
namespace App\Http\Middleware;

class Admin
{
    public function handle($request, \Closure $next)
    {
        abort_unless($request->user()?->is_admin, 403);
        return $next($request);
    }
}
