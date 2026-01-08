<?php

// Middleware untuk memeriksa apakah user (terutama staff) diizinkan
// mengelola modul tertentu di area admin.
//
// Logika:
// - Jika user belum login: biarkan middleware `auth` yang menangani.
// - Jika user admin: diizinkan penuh.
// - Jika user staff: aturan lebih ketat:
//   - `index` dan `show` diizinkan untuk semua modul.
//   - `create`/`store` dilarang untuk staff.
//   - `edit`/`update`/`destroy` hanya diizinkan jika modul ada pada `managed_modules` user.
// - Secara default akses ditolak.
//
// Semua komentar dalam Bahasa Indonesia.
//
// @package App\Http\Middleware
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanManageModule
{
    // Handle an incoming request and pastikan user punya izin modul jika diperlukan.
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If not authenticated, let auth middleware handle it
        if (! $user) {
            return $next($request);
        }

        // Admin can do everything
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }

        // Staff: allow viewing all modules (index/show), deny create/store,
        // allow edit/update/destroy only for managed modules
        if (method_exists($user, 'isStaff') && $user->isStaff()) {
            $routeName = $request->route()?->getName() ?? '';

            // allow admin dashboard
            if ($routeName === 'admin.dashboard') {
                return $next($request);
            }

            // route name pattern: admin.{module}.{action}
            $parts = explode('.', $routeName);
            if (count($parts) < 3) {
                abort(403, 'Akses ditolak');
            }

            $module = $parts[1] ?? null;
            $action = $parts[2] ?? null;

            // always allow index and show
            if (in_array($action, ['index', 'show'], true)) {
                return $next($request);
            }

            // explicitly deny create/store for staff
            if (in_array($action, ['create', 'store'], true)) {
                abort(403, 'Akses membuat konten tidak diizinkan untuk staff');
            }

            // allowed management actions require module permission
            if (in_array($action, ['edit', 'update', 'destroy'], true)) {
                $managed = $user->managed_modules ?? [];
                if (! is_array($managed)) {
                    $managed = [];
                }

                if (! $module || ! in_array($module, $managed, true)) {
                    abort(403, 'Akses modul tidak diizinkan');
                }

                return $next($request);
            }

            // other actions denied
            abort(403, 'Akses ditolak');
        }

        // By default deny
        abort(403, 'Akses ditolak');
    }
}
