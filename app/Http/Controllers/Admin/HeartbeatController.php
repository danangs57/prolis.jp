<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HeartbeatController extends Controller
{
    public function __invoke(Request $request)
    {
        $guard = Auth::guard('admin');
        $admin = $guard->user();

        if (!$admin) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $guard->user()->refresh();
        $admin = $guard->user();

        if ($admin->is_inactivity_timed_out || $admin->is_heartbeat_timed_out) {
            $guard->logout();

            return response()->json([
                'status' => 'logout',
                'reason' => $admin->is_inactivity_timed_out ? 'timeout_inactive' : 'timeout_heartbeat',
                'message' => '再度ログインしてください。',
            ], 409);
        }

        $admin->forceFill([
            'last_heartbeat_at' => now(),
            'is_heartbeat_timed_out' => false,
        ])->saveQuietly();

        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}

