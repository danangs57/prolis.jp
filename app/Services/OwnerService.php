<?php

namespace App\Services;

use App\Models\Owner;
use Illuminate\Support\Facades\Hash;

class OwnerService
{
    const TABLE_NAME = 'owners';

    public static function get_data($id, $where = null)
    {
        $owner = new Owner;

        if ($id) $owner = $owner->where('id', $id);
        if ($where) $owner = $owner->where($where);

        return $owner->first();
    }
    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $owners = Owner::with([
            'building_rooms.building',
            'building_rooms.owner',
            'building_rooms.owners.owner',
        ]);

        if ($where['etc_searches']['status_type_id'] ?? false) {
            $owners = $owners->whereHas('building_rooms', function ($query) use ($where) {
                $query->where('status_type_id', $where['etc_searches']['status_type_id']);
            });
        } else {
            $owners = $owners->whereHas('building_rooms');
        }
        if ($where['etc_searches']['charge_admin_id'] ?? false) {
            $owners = $owners->whereHas('building_rooms', function ($query) use ($where) {
                $query->where('charge_admin_id', $where['etc_searches']['charge_admin_id']);
            });
        }
        if ($where) $owners = \ModelHelper::dbSearchAndSort($owners, $where);
        $owners = $is_use_pagination ? $owners->paginate(config('const.util.PAGE_NATION_COUNT')) : $owners->get();

        return $owners;
    }
    public static function get_all_data_for_select($id = null)
    {
        $owner = new Owner;
        if ($id) {
            $owners = $owner->where('id', $id)->pluck('name', 'id');
        } else {
            $owners = Owner::pluck('name', 'id');
        }

        return $owners;
    }
    public static function get_all_data_raw()
    {
        $owners = Owner::with(['building_rooms.building', 'building_rooms.owner'])->get();

        return $owners;
    }

    public static function create_data($create_data_row, $update_columns = [])
    {
        $owner = new Owner;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $owner = $owner->create($create_data);
        return $owner;
    }
    public static function update_data($id, $update_data, $update_columns = [])
    {
        $owner = new Owner;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $owner = $owner::where('id', $id)->update($update_data);

        return $owner;
    }
}
