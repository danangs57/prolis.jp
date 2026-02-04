<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\AgentService;
use App\Http\Requests\Managements\Agent\UpsertRequest;

class LoanSystemController extends Controller
{
    /**
     * ローンシステム画面 (index)
     */
    public function index(Request $request)
    {
        return view('admin.loan_system.index');
    }
}
