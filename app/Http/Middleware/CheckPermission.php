<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        if (!auth()->user()->role) {
            abort(403, 'No Role Assigned');
        }
    
        $hasPermission = DB::table('permission_role')
            ->join('permissions', 'permissions.id', '=', 'permission_role.permission_id')
            ->where('permission_role.role_id', auth()->user()->role_id)
            ->where('permissions.name', $permission)
            ->exists();
    
        if (!$hasPermission) {
            return abort(403, 'Unauthorized Access');
        }
    
        return $next($request);
    }
}
