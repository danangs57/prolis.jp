<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\AdminActivityService;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        //ログインしていなかったらログイン画面へリダイレクト
        $guard = Auth::guard('admin');
        if (!$guard->check()) {
            return redirect()->route('auth.login');
        }

        AdminActivityService::forceLogoutInactiveAdmins();
        AdminActivityService::forceLogoutHeartbeatTimedOutAdmins();

        $admin = $guard->user();
        $admin->refresh();

        if (!$admin->is_enabled) {
            $guard->logout();
            return redirect()->route('auth.login')->with('error', 'このアカウントは無効化されています');
        }

        if ($admin->is_hidden) {
            $guard->logout();
            return redirect()->route('auth.login')->with('error', 'このアカウントは非表示状態のためログインできません');
        }

        if ($admin->is_inactivity_timed_out || $admin->is_heartbeat_timed_out) {
            $logoutMessage = $admin->is_inactivity_timed_out
                ? '一定時間操作がなかったためログアウトされました'
                : 'タブがすべて閉じられたためログアウトされました';

            $guard->logout();

            if ($request->expectsJson() || $request->routeIs('admin.heartbeat')) {
                return response()->json([
                    'status' => 'logout',
                    'reason' => $admin->is_inactivity_timed_out ? 'timeout_inactive' : 'timeout_heartbeat',
                    'message' => $logoutMessage,
                ], 409);
            }

            return redirect()->route('auth.login')->with('error', $logoutMessage);
        }
        return $next($request);
    }
}
