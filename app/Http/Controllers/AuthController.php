<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.building.index');
        }
        $admin = Admin::first();
        return view('auth/login', compact('admin'));
    }
    public function login_process(Request $request)
    {
        $res = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $admin = Admin::where('email', $res['email'])->first();
        if (!$admin) {
            return redirect()->route('auth.login')->with('error', 'メールアドレスまたはパスワードが間違っています');
        }
        Auth::guard('admin')->login($admin);
        return redirect()->route('admin.building.index');
    }
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('auth.login');
    }
}
