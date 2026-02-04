<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use App\Models\BuildingRoom;
use Illuminate\Support\Carbon;
use App\Models\AdminMonthlySale;
use App\Services\AdminMonthlyContractService;
use App\Services\ContractDisplaySettingService;

class DashboardController extends Controller
{
    /**
     * 代理店一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);

        /** @var \App\Models\Admin $me */
        $me = Auth::guard('admin')->user();
        $isManager = $me->isManager();
        $canSelectChargeAdmin = $me->canSelectChargeAdmin();

        $chargeAdminId = $param['searches']['charge_admin_id'] ?? null;
        $selectedAdmin = $canSelectChargeAdmin ? null : $me;

        if ($canSelectChargeAdmin) {
            // 管理権限(マスター/サブ/リーダー)は担当者をセレクト可能
            $chargeAdmins = Admin::where('is_hidden', false)->orderBy('name')->get();
            if ($chargeAdminId) {
                $selectedAdmin = $chargeAdmins->firstWhere('id', (int) $chargeAdminId) ?? $me;
            }
        } else {
            // 一般権限は自分自身のみ集計対象
            $chargeAdmins = collect([$me]);
        }

        if (!$canSelectChargeAdmin) {
            $statusCounts = $me->building_rooms()
                ->selectRaw('status_type_id, COUNT(*) as aggregate')
                ->groupBy('status_type_id')
                ->pluck('aggregate', 'status_type_id');
        } else {
            if ($selectedAdmin) {
                $statusCounts = $selectedAdmin
                    ->building_rooms()
                    ->selectRaw('status_type_id, COUNT(*) as aggregate')
                    ->groupBy('status_type_id')
                    ->pluck('aggregate', 'status_type_id');
            } else {
                $statusCounts = BuildingRoom::selectRaw('status_type_id, COUNT(*) as aggregate')
                    ->groupBy('status_type_id')
                    ->pluck('aggregate', 'status_type_id');
            }
        }

        $rankingMonthParam = $request->query('sales_ranking_month');
        try {
            $salesRankingMonth = $rankingMonthParam
                ? Carbon::createFromFormat('Y-m', $rankingMonthParam)->startOfMonth()
                : Carbon::now()->startOfMonth();
        } catch (\Throwable $th) {
            $salesRankingMonth = Carbon::now()->startOfMonth();
        }

        $salesRankingCollection = AdminMonthlySale::with('admin')
            ->where('target_month', $salesRankingMonth)
            ->whereHas('admin', function ($query) {
                $query->where('is_hidden', false);
            })
            ->orderByDesc('amount')
            ->get();

        $salesRanking = $salesRankingCollection->values();
        $salesRankingPrevMonth = $salesRankingMonth->copy()->subMonth();
        $salesRankingNextMonth = $salesRankingMonth->copy()->addMonth();
        $salesRankingNextDisabled = $salesRankingNextMonth->greaterThan(Carbon::now()->startOfMonth());

        $contractSetting = ContractDisplaySettingService::getOrCreateDefault();
        [$contractPeriodStart, $contractPeriodEnd] = ContractDisplaySettingService::determinePeriod($contractSetting);
        $contractPeriodLabel = ContractDisplaySettingService::formatPeriodLabel($contractPeriodStart, $contractPeriodEnd);
        $contractHomeTitle = $contractSetting->home_title ?? '今月の成約数ランキング';
        $contractRanking = AdminMonthlyContractService::getRankingForRange($contractPeriodStart, $contractPeriodEnd);

        return view('admin.dashboard.index', compact(
            'param',
            'selectedAdmin',
            'chargeAdmins',
            'isManager',
            'canSelectChargeAdmin',
            'statusCounts',
            'salesRanking',
            'salesRankingMonth',
            'salesRankingPrevMonth',
            'salesRankingNextMonth',
            'salesRankingNextDisabled',
            'contractRanking',
            'contractHomeTitle',
            'contractPeriodLabel'
        ));
    }
}
