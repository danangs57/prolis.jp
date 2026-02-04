<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingRoomService;
use App\Services\BuildingRoomReminderService;

class BuildingRoomReminderController extends Controller
{
    /**
     * リマインド詳細画面
     */
    public function show($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_encrypt_id, function ($building_room_id) {
            $building_room = BuildingRoomService::get_data($building_room_id, null);
            if (!$building_room) return redirect()->route('admin.building_room.index')->with('error', 'データが取得できませんでした');
            $view = view('admin.building_room.parts.reminder.show', compact('building_room'))->render();
            return response()->json(['status' => 'success', 'view' => $view]);
        }, 'データが取得できませんでした');
    }

    /**
     * リマインド登録
     */
    public function create($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_encrypt_id, function ($building_room_id) use ($request) {
            $request = $request->all();
            $request['building_room_id'] = $building_room_id;
            $request['reminder_at'] = $request['create_reminder_date'] . ' ' . $request['create_reminder_hour'] . ':' . $request['create_reminder_minute'] . ':00';
            $building_room_reminder = BuildingRoomReminderService::get_data(null, ['building_room_id' => $building_room_id, 'reminder_at' => $request['reminder_at'], 'completed_at' => null]);
            if ($building_room_reminder) return response()->json(['status' => 'error', 'message' => 'リマインドがすでに登録されています']);
            $building_room_reminder = BuildingRoomReminderService::create_data($request, [], false);
            $building_room_memo = BuildingRoomReminderService::change_charge_admin_id($building_room_id);
            $view = view('admin.building_room.parts.reminder.one', compact('building_room_reminder'))->render();
            $memo_view = view('admin.building_room.parts.memo_item', compact('building_room_memo'))->render();
            $building_room = BuildingRoomService::get_data($building_room_id, null);
            $building_room?->load('building_room_reminder_not_completed_order_by_reminder_at');
            $next_reminder_view = $building_room
                ? view('admin.common.parts.building_room_next_reminder', compact('building_room'))->render()
                : '';
            return response()->json([
                'status' => 'success',
                'message' => 'リマインドを登録しました',
                'view' => $view,
                'memo_view' => $memo_view,
                'next_reminder_view' => $next_reminder_view,
            ]);
        }, 'データが取得できませんでした');
    }

    /**
     * リマインド完了
     */
    public function complete($reminder_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($reminder_encrypt_id, function ($reminder_id) use ($request) {
            $request = $request->all();
            $building_room_reminder = BuildingRoomReminderService::get_data($reminder_id);
            if (!$building_room_reminder) return response()->json(['status' => 'error', 'message' => 'リマインドが見つかりません']);
            BuildingRoomReminderService::update_data_row($building_room_reminder->id, ['completed_at' => now()]);
            BuildingRoomReminderService::change_charge_admin_id($building_room_reminder->building_room_id, "リマインド対応済");
            $building_room_reminder->refresh();
            $completed_view = view('admin.building_room.parts.reminder.completed', compact('building_room_reminder'))->render();
            return response()->json([
                'status' => 'success',
                'message' => 'リマインドに対応しました',
                'completed_view' => $completed_view,
            ]);
        }, 'データが取得できませんでした');
    }

    public function delete($reminder_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($reminder_encrypt_id, function ($reminder_id) {
            BuildingRoomReminderService::delete_data($reminder_id);
            return response()->json(['status' => 'success', 'message' => 'リマインドを削除しました']);
        }, 'データが取得できませんでした');
    }

    public function footer_list(Request $request)
    {
        $requestData = $request->all();
        $view_ids = [];
        if (!empty($requestData['view_ids'])) {
            $view_ids = array_filter(explode(',', $requestData['view_ids']));
        }

        $footer_building_room_reminders = BuildingRoomReminderService::get_me_reminder_data($view_ids);

        if (!empty($requestData['exclude_building_room_id'])) {
            $excludeId = $requestData['exclude_building_room_id'];
            $footer_building_room_reminders = $footer_building_room_reminders->where(
                'building_room_id',
                '!=',
                $excludeId
            );
        }
        $view = view('admin.building_room.parts.reminder.footer-one', compact('footer_building_room_reminders'))->render();
        return response()->json(['status' => 'success', 'view' => $view]);
    }
}
