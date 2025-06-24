<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Managements\Building\UpsertRequest;
use App\Services\OwnerService;

class OwnerController extends Controller
{
    /**
     * 所有者一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);

        $owners = OwnerService::get_all_data($param, true);
        return view('admin.owner.list', compact('owners', 'param'));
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
    public function store(UpsertRequest $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->validated();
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
    public function update(UpsertRequest $request, $owner_encrypt_id)
    {
        return \ModelHelper::handle_action($owner_encrypt_id, function ($owner_id) use ($request) {
            $update_data = $request->validated();
            $update_data = \ValidationHelper::save_files($update_data, 'owner');
            OwnerService::update_data($owner_id, $update_data);
            return redirect()->route('admin.owner.edit', \Crypt::encrypt($owner_id))->with('success', '更新しました');
        });
    }
}
