<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingService;

class DashboardController extends Controller
{
    /**
     * 代理店一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);

        return view('admin.dashboard.index', compact('param'));
    }
}
