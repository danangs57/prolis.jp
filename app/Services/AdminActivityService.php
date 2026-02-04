<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Carbon;

class AdminActivityService
{
    /**
     * ログイン処理の記録
     */
    public static function recordLogin(Admin $admin): void
    {
        $now = Carbon::now();

        // 未クローズのログがある場合は一旦締める
        $admin->loginLogs()
            ->whereNull('logout_at')
            ->update([
                'logout_at' => $now,
                'logout_reason' => 'relogin',
                'updated_at' => $now,
            ]);

        $admin->loginLogs()->create([
            'login_at' => $now,
        ]);

        $admin->forceFill([
            'last_active_at' => $now,
            'last_heartbeat_at' => $now,
            'is_inactivity_timed_out' => false,
            'is_heartbeat_timed_out' => false,
        ])->saveQuietly();
    }

    /**
     * ログアウト処理の記録
     */
    public static function recordLogout(Admin $admin, string $reason, ?Carbon $timestamp = null): void
    {
        $logoutAt = $timestamp ?? Carbon::now();

        $log = $admin->loginLogs()
            ->whereNull('logout_at')
            ->orderByDesc('login_at')
            ->first();

        if ($log) {
            $log->forceFill([
                'logout_at' => $logoutAt,
                'logout_reason' => $reason,
            ])->save();
        }

        $updates = [
            'is_inactivity_timed_out' => $reason === 'timeout_inactive',
            'is_heartbeat_timed_out' => $reason === 'timeout_heartbeat',
        ];

        if ($reason === 'timeout_inactive') {
            $updates['last_active_at'] = $logoutAt;
        }

        if ($reason === 'timeout_heartbeat') {
            $updates['last_heartbeat_at'] = $logoutAt;
        }

        $admin->forceFill($updates)->saveQuietly();
    }

    /**
     * 一定時間アクションの無い管理者をログアウト扱いにする
     */
    public static function forceLogoutInactiveAdmins(): void
    {
        $timeoutMinutes = self::inactivityTimeoutMinutes();
        $threshold = Carbon::now()->subMinutes($timeoutMinutes);

        $timedOutAdmins = Admin::query()
            ->whereNotNull('last_active_at')
            ->where('last_active_at', '<=', $threshold)
            ->where('is_inactivity_timed_out', false)
            ->where('is_heartbeat_timed_out', false)
            ->whereHas('loginLogs', function ($query) {
                $query->whereNull('logout_at');
            })
            ->get();

        foreach ($timedOutAdmins as $admin) {
            $logoutAt = $admin->last_active_at
                ? $admin->last_active_at->copy()->addMinutes($timeoutMinutes)
                : Carbon::now();

            if ($logoutAt->greaterThan(Carbon::now())) {
                $logoutAt = Carbon::now();
            }

            self::recordLogout($admin, 'timeout_inactive', $logoutAt);
        }
    }

    public static function forceLogoutHeartbeatTimedOutAdmins(): void
    {
        $timeoutSeconds = self::heartbeatTimeoutSeconds();
        $threshold = Carbon::now()->subSeconds($timeoutSeconds);

        $timedOutAdmins = Admin::query()
            ->whereNotNull('last_heartbeat_at')
            ->where('last_heartbeat_at', '<=', $threshold)
            ->where('is_heartbeat_timed_out', false)
            ->where('is_inactivity_timed_out', false)
            ->whereHas('loginLogs', function ($query) {
                $query->whereNull('logout_at');
            })
            ->get();

        foreach ($timedOutAdmins as $admin) {
            $logoutAt = $admin->last_heartbeat_at
                ? $admin->last_heartbeat_at->copy()->addSeconds($timeoutSeconds)
                : Carbon::now();

            if ($logoutAt->greaterThan(Carbon::now())) {
                $logoutAt = Carbon::now();
            }

            self::recordLogout($admin, 'timeout_heartbeat', $logoutAt);
        }
    }

    protected static function inactivityTimeoutMinutes(): int
    {
        return (int) config('const.util.ADMIN.INACTIVITY_TIMEOUT_MINUTES', 60);
    }

    protected static function heartbeatTimeoutSeconds(): int
    {
        return (int) config('const.util.ADMIN.HEARTBEAT_TIMEOUT_SECONDS', 60);
    }
}
