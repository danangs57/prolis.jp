<?php

namespace App\Services;

use App\Models\BuildingRoom;
use App\Models\BuildingRoomReminder;
use Illuminate\Support\Facades\Auth;

class BuildingRoomReminderService
{
    const TABLE_NAME = 'building_room_reminders';

    public static function get_data($id, $where = null)
    {
        $building_room_reminder = new BuildingRoomReminder;

        if ($id) $building_room_reminder = $building_room_reminder->where('id', $id);
        if ($where) $building_room_reminder = $building_room_reminder->where($where);

        return $building_room_reminder->first();
    }

    public static function get_all_data($where = null, bool $is_use_pagination = true)
    {
        $building_room_reminders = new BuildingRoomReminder;

        if ($where) $building_room_reminders = \ModelHelper::dbSearchAndSort($building_room_reminders, $where);
        $building_room_reminders->with('building', 'owner.building_rooms');
        $building_room_reminders = $is_use_pagination ? $building_room_reminders->paginate(config('const.util.PAGE_NATION_COUNT')) : $building_room_reminders->get();

        return $building_room_reminders;
    }

    public static function create_data($create_data_row, $update_columns = [], $is_change_charge_admin_id = true)
    {
        $building_room_reminder = new BuildingRoomReminder;
        $create_data = \ModelHelper::dbColumFilter($create_data_row, self::TABLE_NAME);
        $building_room_reminder = $building_room_reminder->create($create_data);

        if ($is_change_charge_admin_id) {
            $building_room_reminder->building_room->charge_admin_id = Auth::guard('admin')->user()->id;
            $building_room_reminder->building_room->save();
        }
        return $building_room_reminder;
    }

    public static function update_data($id, $update_data, $update_columns = [])
    {
        $building_room_reminder = new BuildingRoomReminder;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building_room_reminder = $building_room_reminder::where('id', $id)->update($update_data);

        $building_room_reminder = BuildingRoomReminder::find($id);
        $building_room = BuildingRoom::find($building_room_reminder->building_room_id);
        $building_room->charge_admin_id = Auth::guard('admin')->user()->id;
        $building_room->save();
        return $building_room_reminder;
    }

    public static function update_data_row($id, $update_data, $update_columns = [])
    {
        $building_room_reminder = new BuildingRoomReminder;
        $update_data = \ModelHelper::dbColumFilter($update_data, self::TABLE_NAME);
        $building_room_reminder = $building_room_reminder::where('id', $id)->update($update_data);

        return $building_room_reminder;
    }

    public static function delete_data($id)
    {
        $building_room_reminder = new BuildingRoomReminder;
        $building_room_reminder = $building_room_reminder::where('id', $id)->delete();
        return $building_room_reminder;
    }

    public static function change_charge_admin_id($building_room_id, $message = "リマインド登録")
    {
        /** @var \App\Models\Admin|null $admin */
        $admin = Auth::guard('admin')->user();

        $building_room = BuildingRoom::find($building_room_id);
        $create_data['admin_id'] = Auth::guard('admin')->user()->id;
        $create_data['status_type_id'] = $building_room->status_type_id;
        $create_data['building_room_id'] = $building_room_id;
        $create_data['memo_content'] = $message;
        $building_room_memo = BuildingRoomMemoService::create_data($create_data, null, false);
        if ($admin && $admin->isManager()) return $building_room_memo;

        $building_room = BuildingRoom::find($building_room_id);
        $building_room->charge_admin_id = Auth::guard('admin')->user()->id;
        $building_room->save();

        return $building_room_memo;
    }

    public static function get_me_reminder_data($not_ids = [])
    {
        $building_room_reminders = BuildingRoomReminder::whereNull('completed_at');
        $building_room_reminders = $building_room_reminders->where('reminder_at', '<=', now()->addMinutes(5));
        $building_room_reminders = $building_room_reminders->whereNotIn('id', $not_ids);
        $building_room_reminders = $building_room_reminders->whereHas('building_room', function ($query) {
            $query->where('charge_admin_id', Auth::guard('admin')->user()->id);
        });
        $building_room_reminders = $building_room_reminders->with('building_room.building', 'building_room.owner');
        $building_room_reminders = $building_room_reminders->orderBy('reminder_at', 'desc')->get();

        return $building_room_reminders;
    }
}
