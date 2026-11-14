<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdministrativeRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->attributes->get('authenticated_admin');

        abort_unless($admin instanceof Admin && in_array($admin->role, ['admin', 'super_admin'], true), Response::HTTP_FORBIDDEN);

        return $next($request);
    }
}
