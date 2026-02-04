<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Managements\Building\UpsertRequest;
use App\Services\OwnerService;
use App\Services\BuildingOwnerExportService;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    /**
     * 所有者一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);

        $owners = OwnerService::get_all_data($param, true);
        $building_rooms = collect();
        foreach ($owners as $owner) {
            foreach ($owner['building_rooms'] as $building_room) {
                $is_push = true;
                if ($param['etc_searches']['status_type_id'] ?? false) {
                    if ($building_room['status_type_id'] != $param['etc_searches']['status_type_id']) {
                        $is_push = false;
                    }
                }
                if ($param['etc_searches']['charge_admin_id'] ?? false) {
                    if ($building_room['charge_admin_id'] != $param['etc_searches']['charge_admin_id']) {
                        $is_push = false;
                    }
                }
                if ($is_push) {
                    $building_rooms->push($building_room);
                }
            }
        }
        return view('admin.owner.list', compact('owners', 'param', 'building_rooms'));
    }

    /**
     * 所有者情報DL (export)
     */
    public function export(Request $request)
    {
        /** @var \App\Models\Admin|null $adminUser */
        $adminUser = Auth::guard('admin')->user();
        if (!$adminUser || (!$adminUser->isManager() && !$adminUser->isSubManager())) {
            return redirect()->back()->with('error', '権限がありません');
        }

        $param = \CommonHelper::returnParam($request);
        $owners = OwnerService::get_all_data($param, false);

        $buildingRooms = collect();
        foreach ($owners as $owner) {
            foreach ($owner->building_rooms as $building_room) {
                $is_push = true;
                if ($param['etc_searches']['status_type_id'] ?? false) {
                    if ($building_room['status_type_id'] != $param['etc_searches']['status_type_id']) {
                        $is_push = false;
                    }
                }
                if ($param['etc_searches']['charge_admin_id'] ?? false) {
                    if ($building_room['charge_admin_id'] != $param['etc_searches']['charge_admin_id']) {
                        $is_push = false;
                    }
                }
                if ($is_push) {
                    $buildingRooms->push($building_room);
                }
            }
        }

        $prepared = BuildingOwnerExportService::prepareFromBuildingRooms($buildingRooms);

        if (empty($prepared['rows'])) {
            return redirect()->back()->with('error', '出力対象のデータがありません');
        }

        $fileName = '所有者情報_' . now()->format('Ymd_His') . '.xlsx';

        return BuildingOwnerExportService::stream($prepared, $fileName);
    }

    /**
     * 所有者作成画面 (create)
     */
    public function create()
    {
        return view('admin.owner.create');
    }

    /**
     * 所有者保存処理 (store)
     */
    public function store(Request $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->all();
            $create_data = \ValidationHelper::save_files($create_data, 'owner');
            $owner = OwnerService::create_data($create_data);
            return redirect()->route('admin.owner.edit', \Crypt::encrypt($owner['id']))->with('success', '登録しました');
        });
    }

    /**
     * 所有者編集画面 (edit)
     */
    public function edit($owner_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($owner_encrypt_id, function ($owner_id) {
            $owner = OwnerService::get_data($owner_id, null);
            if (!$owner) return redirect()->route('admin.owner.index')->with('error', 'データが取得できませんでした');
            return view('admin.owner.edit', compact('owner'));
        }, 'データが取得できませんでした');
    }

    /**
     * 代理店更新処理 (update)
     */
    public function update(Request $request, $owner_encrypt_id)
    {
        return \ModelHelper::handle_action($owner_encrypt_id, function ($owner_id) use ($request) {
            $update_data = $request->all();
            $update_data = \ValidationHelper::save_files($update_data, 'owner');
            OwnerService::update_data($owner_id, $update_data);
            return redirect()->route('admin.owner.edit', \Crypt::encrypt($owner_id))->with('success', '更新しました');
        });
    }
}
