<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingRoomService;
use App\Services\BuildingRoomMemoService;
use Illuminate\Support\Facades\Auth;
use App\Enums\BuildingRoomStatusEnum;

class BuildingRoomController extends Controller
{
    /**
     * 物件号室一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);
        $building_rooms = BuildingRoomService::get_all_data_by_search($param);
        return view('admin.building_room.list.index', compact('building_rooms', 'param'));
    }

    /**
     * 代理店作成画面 (create)
     */
    public function create()
    {
        return view('admin.building_room.create');
    }

    /**
     * 代理店保存処理 (store)
     */
    public function store(Request $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->post();
            $building_room = BuildingRoomService::create_data($create_data);
            return redirect()->route('admin.building_room.edit', \Crypt::encrypt($building_room['id']))->with('success', '登録しました');
        });
    }

    /**
     * 代理店編集画面 (edit)
     */
    public function edit($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($building_room_encrypt_id, function ($building_room_id) {
            $building_room = BuildingRoomService::get_data($building_room_id, null);
            if (!$building_room) return redirect()->route('admin.building_room.index')->with('error', 'データが取得できませんでした');
            return view('admin.building_room.edit', compact('building_room'));
        }, 'データが取得できませんでした');
    }

    /**
     * 代理店更新処理 (update)
     */
    public function update($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($building_room_encrypt_id, function ($building_room_id) use ($request) {
            $update_data = $request->post();
            BuildingRoomService::update_data($building_room_id, $update_data);
            return redirect()->route('admin.building_room.edit', \Crypt::encrypt($building_room_id))->with('success', '更新しました');
        });
    }

    public function status_change($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_encrypt_id, function ($building_room_id) use ($request) {
            $status_type_id = $request->post('status_type_id');
            $building_room_memo = BuildingRoomService::status_change($building_room_id, $status_type_id);
            $view = view('admin.building_room.parts.memo_item', [
                'building_room_memo' => $building_room_memo,
            ])->render();
            $status_type = BuildingRoomStatusEnum::from($status_type_id);
            return response()->json(['status' => 'success', 'message' => 'ステータスを更新しました', 'view' => $view, 'bg_class' => $status_type->bg_class()]);
        });
    }

    public function memo_create($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_encrypt_id, function ($building_room_id) use ($request) {
            $create_data = $request->post();
            $create_data['admin_id'] = Auth::guard('admin')->user()->id;
            $create_data['building_room_id'] = $building_room_id;
            $building_room_memo = BuildingRoomMemoService::create_data($create_data);
            $view = view('admin.building_room.parts.memo_item', [
                'building_room_memo' => $building_room_memo,
            ])->render();
            return response()->json(['status' => 'success', 'message' => '対応記録を作成しました', 'view' => $view]);
        });
    }
    public function memo_save($building_room_memo_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_memo_encrypt_id, function ($building_room_memo_id) use ($request) {
            $update_data = $request->post();
            BuildingRoomMemoService::update_data($building_room_memo_id, $update_data);
            return response()->json(['status' => 'success', 'message' => '対応記録に保存しました']);
        });
    }

    public function memo_delete($building_room_memo_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_memo_encrypt_id, function ($building_room_memo_id) use ($request) {
            BuildingRoomMemoService::delete_data($building_room_memo_id);
            return response()->json(['status' => 'success', 'message' => 'メモを削除しました']);
        });
    }

    public function reminder_toggle($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_encrypt_id, function ($building_room_id) use ($request) {
            $building_room = BuildingRoomService::get_data($building_room_id, null);
            $building_room->is_reminder = !$building_room->is_reminder;
            $building_room->save();
            $view = "<span class='material-icons' style='color: " . ($building_room->is_reminder ? '#c4ac2e' : 'gray') . "'>" . ($building_room->is_reminder ? 'notifications' : 'notifications_off') . "</span>";
            return response()->json(['status' => 'success', 'message' => 'リマインドを更新しました', 'view' => $view]);
        });
    }

    /**
     * 一覧での対応記録作成
     *
     * @param [type] $building_room_encrypt_id
     * @param Request $request
     * @return void
     */
    public function list_memo_create($building_room_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action_api($building_room_encrypt_id, function ($building_room_id) use ($request) {
            $building_room = BuildingRoomService::get_data($building_room_id, null);
            if (!$building_room) return response()->json(['status' => 'error', 'message' => 'データが取得できませんでした']);
            $create_data = $request->post();
            $create_data['admin_id'] = Auth::guard('admin')->user()->id;
            $create_data['building_room_id'] = $building_room_id;
            $create_data['status_type_id'] = $building_room->status_type_id;
            $create_data['memo_content'] = $request->post('memo_content');
            $building_room_memo = BuildingRoomMemoService::create_data($create_data);
            return response()->json(['status' => 'success', 'message' => 'メモを作成しました']);
        });
    }
}
