<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait SetsAdminId
{
    public static function bootSetsAdminId()
    {
        static::creating(function ($model) {
            $auth_id = \AuthHelper::get_admin_id_by_route();

            if ($auth_id) {
                $model->admin_id = $auth_id;
            }
        });
    }
}
