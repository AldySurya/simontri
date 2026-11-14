<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageRecords
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->attributes->get('authenticated_admin');

        abort_unless($admin instanceof Admin && $admin->canManageRecords(), Response::HTTP_FORBIDDEN);

        return $next($request);
    }
}
