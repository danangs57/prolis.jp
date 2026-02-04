<?php

namespace App\Services;

use App\Models\BuildingRoom;
use App\Models\BuildingRoomMemo;
use Illuminate\Support\Facades\Auth;

class BuildingRoomMemoService
{
    const TABLE_NAME = 'building_room_memos';

    public static function get_data($id, $where = null)
    {
        $building_room_memo = new BuildingRoomMemo;

        if ($id) $building_room_memo = $building_room_memo->where('id', $id);
        if ($where) $building_room_memo = $building_room_memo->where($where);

        return $building_room_memo->first();
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $building_room_memos = new BuildingRoomMemo;

        if ($where) $building_room_memos = \ModelHelper::dbSearchAndSort($building_room_memos, $where);
        $building_room_memos->with('building', 'owner.building_rooms');
        $building_room_memos = $is_use_pagination ? $building_room_memos->paginate(config('const.util.PAGE_NATION_COUNT')) : $building_room_memos->get();

        return $building_room_memos;
    }

    public static function create_data($create_data_row, $update_columns = [], $is_change_charge_admin_id = true)
    {
        $building_room_memo = new BuildingRoomMemo;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $building_room_memo = $building_room_memo->create($create_data);

        if ($is_change_charge_admin_id) {
            $building_room_memo->building_room->charge_admin_id = Auth::guard('admin')->user()->id;
            $building_room_memo->building_room->save();
        }
        return $building_room_memo;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building_room_memo = new BuildingRoomMemo;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building_room_memo = $building_room_memo::where('id', $id)->update($update_data);

        $building_room_memo = BuildingRoomMemo::find($id);
        $building_room = BuildingRoom::find($building_room_memo->building_room_id);
        $building_room->charge_admin_id = Auth::guard('admin')->user()->id;
        $building_room->save();
        return $building_room_memo;
    }

    public static function delete_data($id)
    {
        $building_room_memo = new BuildingRoomMemo;
        $building_room_memo = $building_room_memo::where('id', $id)->delete();
        return $building_room_memo;
    }
}
