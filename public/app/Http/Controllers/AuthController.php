<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        dd(1);
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.building.index');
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
        if (!$admin) {
            return redirect()->route('auth.login')->with('error', '社員番号またはパスワードが間違っています');
        }
        Auth::guard('admin')->login($admin);
        return redirect()->route('admin.dashboard');
    }
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('auth.login');
    }
}
