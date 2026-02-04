<?php

namespace App\Services;

use App\Models\BuildingRoom;
use App\Models\BuildingRoomOwner;
use Illuminate\Support\Facades\Auth;

class BuildingRoomOwnerService
{
    const TABLE_NAME = 'building_room_owners';

    public static function get_data($id, $where = null)
    {
        $building_room_owner = new BuildingRoomOwner;

        if ($id) $building_room_owner = $building_room_owner->where('id', $id);
        if ($where) $building_room_owner = $building_room_owner->where($where);

        return $building_room_owner->first();
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $building_room_owners = new BuildingRoomOwner;

        if ($where) $building_room_owners = \ModelHelper::dbSearchAndSort($building_room_owners, $where);
        $building_room_owners->with('building', 'owner.building_rooms');
        $building_room_owners = $is_use_pagination ? $building_room_owners->paginate(config('const.util.PAGE_NATION_COUNT')) : $building_room_owners->get();

        return $building_room_owners;
    }

    public static function create_data($create_data_row, $update_columns = [], $is_change_charge_admin_id = true)
    {
        $building_room_owner = new BuildingRoomOwner;
        $create_data_row['is_history'] = $create_data_row['is_history'] ?? false;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $create_data['is_history'] = (bool) ($create_data['is_history'] ?? false);
        $building_room_owner = $building_room_owner->create($create_data);

        if ($is_change_charge_admin_id) {
            $building_room_owner->building_room->charge_admin_id = Auth::guard('admin')->user()->id;
            $building_room_owner->building_room->save();
        }
        return $building_room_owner;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building_room_owner = new BuildingRoomOwner;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building_room_owner = $building_room_owner::where('id', $id)->update($update_data);

        $building_room_owner = BuildingRoomOwner::find($id);
        $building_room = BuildingRoom::find($building_room_owner->building_room_id);
        $building_room->charge_admin_id = Auth::guard('admin')->user()->id;
        $building_room->save();
        return $building_room_owner;
    }

    public static function delete_data($id)
    {
        $building_room_owner = new BuildingRoomOwner;
        $building_room_owner = $building_room_owner::where('id', $id)->delete();
        return $building_room_owner;
    }

    public static function archive_current_by_building_room($building_room_id): int
    {
        if (!$building_room_id) {
            return 0;
        }

        return BuildingRoomOwner::where('building_room_id', $building_room_id)
            ->where('is_history', false)
            ->update(['is_history' => true]);
    }

    public static function delete_by_building_room_and_owner($building_room_id)
    {
        return self::archive_current_by_building_room($building_room_id);
    }
}
