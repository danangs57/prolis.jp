<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\UserService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\UserStatusTypeEnum;
use App\Enums\UserPaymentStatusTypeEnum;

class UserAuth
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
        if (!Auth::guard('user')->check()) {
            return redirect()->route('user.auth.login');
        }

        //ロックされていたらログアウトして、ログイン画面へリダイレクト
        if (Auth::guard('user')->user()->is_account_locked) {
            Auth::guard('user')->logout();
            return redirect()->route('user.auth.login')->with('error', 'アカウントがロックされています');
        }

        $user = UserService::get_data(\Auth::guard('user')->user()->id);
        if (
            $user->status_type_id != UserStatusTypeEnum::ACTIVE->value
        ) {
            Auth::guard('user')->logout();
            return redirect()->route('user.auth.login')->with('error', 'アカウントが無効化されています');
        }
        //パスワードが90日以上変更されていなかったらパスワード変更画面へリダイレクト
        if (
            Auth::guard('user')->user()->password_last_changed_at === null ||
            now()->diffInDays(Auth::guard('user')->user()->password_last_changed_at) < config('const.util.USER.PASSWORD_FORCE_CHANGE_DAYS')
        ) {
            return redirect()->route('user.auth.password_force_change');
        }

        return $next($request);
    }
}
