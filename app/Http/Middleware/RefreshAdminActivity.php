<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class RefreshAdminActivity
{
    /**
     * Route names that should not refresh the admin activity timestamp.
     *
     * @var array<int, string>
     */
    protected array $excludedRouteNames = [
        'admin.building_room.reminder.footer_list',
        'admin.heartbeat',
    ];

    public function handle(Request $request, Closure $next)
    {
        $guard = Auth::guard('admin');
        if (
            $guard->check() &&
            $this->shouldRefresh($request)
        ) {
            $admin = Admin::find($guard->user()->id);
            if ($admin) {
                $admin->forceFill(['last_active_at' => now()])->saveQuietly();
            }
        }

        $response = $next($request);

        return $response;
    }

    protected function shouldRefresh(Request $request): bool
    {
        $route = $request->route();
        $routeName = $route ? $route->getName() : null;

        if ($routeName && in_array($routeName, $this->excludedRouteNames, true)) {
            return false;
        }

        return true;
    }
}
