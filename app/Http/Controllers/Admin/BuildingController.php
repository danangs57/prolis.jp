<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\AgentService;
use App\Http\Requests\Managements\Agent\UpsertRequest;

class BuildingController extends Controller
{
    /**
     * 代理店一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);

        $agents = AgentService::get_all_data($param, true);
        return view('admin.agent.list', compact('agents', 'param'));
    }

    /**
     * 代理店作成画面 (create)
     */
    public function create()
    {
        return view('admin.agent.create');
    }

    /**
     * 代理店保存処理 (store)
     */
    public function store(UpsertRequest $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->validated();
            $create_data = \ValidationHelper::save_files($create_data, 'agent');
            $agent = AgentService::create_data($create_data);
            return redirect()->route('admin.agent.edit', \Crypt::encrypt($agent['id']))->with('success', '登録しました');
        });
    }

    /**
     * 代理店編集画面 (edit)
     */
    public function edit($agent_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($agent_encrypt_id, function ($agent_id) {
            $agent = AgentService::get_data($agent_id, null);
            if (!$agent) return redirect()->route('admin.agent.index')->with('error', 'データが取得できませんでした');
            return view('admin.agent.edit', compact('agent'));
        }, 'データが取得できませんでした');
    }

    /**
     * 代理店更新処理 (update)
     */
    public function update(UpsertRequest $request, $agent_encrypt_id)
    {
        return \ModelHelper::handle_action($agent_encrypt_id, function ($agent_id) use ($request) {
            $update_data = $request->validated();
            $update_data = \ValidationHelper::save_files($update_data, 'agent');
            AgentService::update_data($agent_id, $update_data);
            return redirect()->route('admin.agent.edit', \Crypt::encrypt($agent_id))->with('success', '更新しました');
        });
    }
}
