<?php

namespace App\Services;

use App\Models\BuildingRoom;
use App\Models\BuildingRoomMemo;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BuildingRoomService
{
    const TABLE_NAME = 'building_rooms';

    public static function get_data($id, $where = null)
    {
        $building_room = new BuildingRoom;

        if ($id) $building_room = $building_room->where('id', $id);
        if ($where) $building_room = $building_room->where($where);

        return $building_room->first();
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $building_rooms = new BuildingRoom;

        if ($where) $building_rooms = \ModelHelper::dbSearchAndSort($building_rooms, $where);
        $building_rooms->with('building', 'owner.building_rooms');
        $building_rooms = $is_use_pagination ? $building_rooms->paginate(config('const.util.PAGE_NATION_COUNT')) : $building_rooms->get();

        return $building_rooms;
    }

    public static function create_data($create_data_row, $update_columns = [])
    {
        $building_room = new BuildingRoom;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $building_room = $building_room->create($create_data);
        return $building_room;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building_room = new BuildingRoom;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building_room = $building_room::where('id', $id)->update($update_data);

        return $building_room;
    }

    /**
     * ステータスを変更し履歴を残す
     */
    public static function status_change($id, $status_type_id)
    {
        $building_room = new BuildingRoom;
        $building_room = $building_room::where('id', $id)->update(['status_type_id' => $status_type_id]);

        $building_room_memo = new BuildingRoomMemo;
        $building_room_memo = $building_room_memo::create([
            'admin_id' => Auth::guard('admin')->user()->id,
            'building_room_id' => $id,
            'status_type_id' => $status_type_id,
        ]);

        return $building_room_memo;
    }

    /**
     * 総数カウント
     */
    public static function get_total_count()
    {
        $building_rooms = new BuildingRoom;
        return $building_rooms->count();
    }

    /**
     * 今期の制約数
     */
    public static function get_this_year_contract_count()
    {
        $now = now();
        $start_month = 4;
        $start_year = $now->month >= $start_month ? $now->year : $now->year - 1;

        $start_date = Carbon::create($start_year, $start_month, 1)->startOfDay();
        $end_date   = Carbon::create($start_year + 1, 3, 31)->endOfDay();

        $building_rooms = BuildingRoom::whereIn('status_type_id', [
            \App\Enums\BuildingRoomStatusEnum::AGENCY_CONTRACT->value,
            \App\Enums\BuildingRoomStatusEnum::CONTRACT->value,
        ])->whereBetween('updated_at', [$start_date, $end_date]);
        return $building_rooms->count();
    }
}
