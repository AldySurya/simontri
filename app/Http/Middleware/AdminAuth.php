<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Admin::find(session('admin_id'));

        if (! $admin || ! $admin->is_active) {
            session()->forget(['admin_id', 'admin_nama', 'admin_role', 'admin_can_manage_records']);

            return redirect()->route('admin.login')->with('error', 'Silakan login dulu sebagai Ustadz/Admin.');
        }

        session([
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
            'admin_role' => $admin->role,
            'admin_can_manage_records' => $admin->canManageRecords(),
        ]);
        $request->attributes->set('authenticated_admin', $admin);

        return $next($request);
    }
}
