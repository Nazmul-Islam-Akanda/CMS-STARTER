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
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $explicitPermission = null): Response
    {
        $permission = $explicitPermission
            ?? $request->route('permission')
            ?? $request->route()?->getName();

        if (! $permission) {
            abort(500, 'Route name missing; cannot infer permission.');
        }

        if (! checkAdminPermission($permission)) {
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}
