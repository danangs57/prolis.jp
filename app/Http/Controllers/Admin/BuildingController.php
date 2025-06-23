<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingService;
use App\Http\Requests\Managements\Building\UpsertRequest;

class BuildingController extends Controller
{
    /**
     * 代理店一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);

        $buildings = BuildingService::get_all_data($param, true);
        return view('admin.building.list', compact('buildings', 'param'));
    }

    /**
     * 代理店作成画面 (create)
     */
    public function create()
    {
        return view('admin.building.create');
    }

    /**
     * 代理店保存処理 (store)
     */
    public function store(UpsertRequest $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->validated();
            $create_data = \ValidationHelper::save_files($create_data, 'building');
            $building = BuildingService::create_data($create_data);
            return redirect()->route('admin.building.edit', \Crypt::encrypt($building['id']))->with('success', '登録しました');
        });
    }

    /**
     * 代理店編集画面 (edit)
     */
    public function edit($building_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) {
            $building = BuildingService::get_data($building_id, null);
            if (!$building) return redirect()->route('admin.building.index')->with('error', 'データが取得できませんでした');
            return view('admin.building.edit', compact('building'));
        }, 'データが取得できませんでした');
    }

    /**
     * 代理店更新処理 (update)
     */
    public function update(UpsertRequest $request, $building_encrypt_id)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) use ($request) {
            $update_data = $request->validated();
            $update_data = \ValidationHelper::save_files($update_data, 'building');
            BuildingService::update_data($building_id, $update_data);
            return redirect()->route('admin.building.edit', \Crypt::encrypt($building_id))->with('success', '更新しました');
        });
    }
}
