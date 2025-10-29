<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Spatie\Permission\Exceptions\UnauthorizedException;

class RoleOrPermissionMiddleware
{
    public function handle(Request $request, Closure $next, $roleOrPermission, $guard = null): Response
    {
        if (! $request->user()) {
            throw UnauthorizedException::notLoggedIn();
        }

        $values = is_array($roleOrPermission)
            ? $roleOrPermission
            : explode('|', $roleOrPermission);

        if (! $request->user()->hasAnyRole($values) && ! $request->user()->hasAnyPermission($values)) {
            throw UnauthorizedException::forRolesOrPermissions($values);
        }

        return $next($request);
    }
}
