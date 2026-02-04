<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\AdminActivityService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin->is_enabled && !$admin->is_hidden) {
                return redirect()->route('admin.building.index');
            }
            Auth::guard('admin')->logout();
        }
        $admin = Admin::first();
        return view('auth/login', compact('admin'));
    }
    public function login_process(Request $request)
    {
        $res = $request->validate([
            'employee_number' => 'required',
            'password' => 'required',
        ]);
        $admin = Admin::where('employee_number', $res['employee_number'])->first();
        if (!$admin || !Hash::check($res['password'], $admin->password)) {
            return redirect()->route('auth.login')->with('error', '社員番号またはパスワードが間違っています');
        }
        if (!$admin->is_enabled) {
            return redirect()->route('auth.login')->with('error', 'このアカウントは無効化されています');
        }
        if ($admin->is_hidden) {
            return redirect()->route('auth.login')->with('error', 'このアカウントは非表示状態のためログインできません');
        }
        Auth::guard('admin')->login($admin);
        AdminActivityService::recordLogin($admin);
        return redirect()->route('admin.dashboard');
    }
    public function logout(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            AdminActivityService::recordLogout($admin, 'manual');
        }
        Auth::guard('admin')->logout();
        return redirect()->route('auth.login');
    }
}
