<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMenuPrivilege
{
    /**
     * Server-side enforcement of menu privileges (P0 fix, 15 Dec 2026).
     *
     * Previously privileges ONLY hid UI buttons (@menuPrivilege in Blade) while
     * endpoints accepted any authenticated user. This middleware enforces the
     * same check on the server. Superuser roles bypass the check so that
     * accounts without a configured privileges JSON keep administrative access.
     *
     * Usage in routes:  ->middleware('menuPrivilege:12,edit')
     */
    public function handle(Request $request, Closure $next, int|string $menuId, string $privilege = 'view'): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        $roleName = strtolower($user->role?->name ?? '');
        if (in_array($roleName, ['superadmin', 'admin'], true)) {
            return $next($request);
        }

        if ($user->hasMenuPrivilege((string) $menuId, $privilege)) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki privilege untuk aksi ini.');
    }
}
