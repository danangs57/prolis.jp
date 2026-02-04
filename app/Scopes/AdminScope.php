<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

/**
 * admin以外は、admin_idを持つため、スタッフがそのデータを取得するには
 * このスコープを適用する必要がある
 */
class AdminScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $auth_id = \AuthHelper::get_admin_id_by_route();

        if ($auth_id) {
            $builder->where('admin_id', $auth_id);
        }
        return $builder;
    }
}
