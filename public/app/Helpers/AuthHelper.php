<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class AuthHelper
{
    public static function get_admin_id_by_route()
    {
        $auth_id = null;
        if (request()->routeIs('admin.*')) {
            $auth_id = Auth::guard('admin')->id();
        }
        return $auth_id;
    }
}
