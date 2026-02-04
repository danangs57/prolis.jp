<?php

namespace App\Services;

use App\Models\AdminMonthlyContract;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminMonthlyContractService
{
    public static function upsertForMonth(
        int $adminId,
        Carbon $targetMonth,
        int $contractCount
    ): AdminMonthlyContract {
        $normalized = $targetMonth->copy()->startOfMonth();

        return AdminMonthlyContract::updateOrCreate(
            [
                'admin_id' => $adminId,
                'target_month' => $normalized,
            ],
            [
                'contract_count' => $contractCount,
            ],
        );
    }

    public static function getMonths(): Collection
    {
        // 2025/01 から当月までを自動生成
        $start = Carbon::create(2025, 1, 1)->startOfMonth();
        $end = Carbon::now()->startOfMonth();
        $months = collect();

        $cursor = $start->copy();
        while ($cursor->lessThanOrEqualTo($end)) {
            $months->push($cursor->copy());
            $cursor->addMonth();
        }

        return $months;
    }

    public static function getContractsForMonths(Collection $months): Collection
    {
        if ($months->isEmpty()) {
            return collect();
        }

        $monthStrings = $months->map(fn(Carbon $m) => $m->format('Y-m'))->all();

        return AdminMonthlyContract::query()
            ->whereIn(DB::raw("DATE_FORMAT(target_month, '%Y-%m')"), $monthStrings)
            ->get()
            ->groupBy('admin_id')
            ->map(function ($rows) {
                return $rows->keyBy(function ($row) {
                    return Carbon::parse($row->target_month)->format('Y-m');
                });
            });
    }

    public static function getRankingForRange(Carbon $start, Carbon $end): Collection
    {
        $startMonth = $start->copy()->startOfMonth();
        $endMonth = $end->copy()->startOfMonth();

        return AdminMonthlyContract::query()
            ->with('admin')
            ->whereBetween('target_month', [$startMonth, $endMonth])
            ->whereHas('admin', function ($query) {
                $query->where('is_hidden', false);
            })
            ->select('admin_id', DB::raw('SUM(contract_count) as total_contracts'))
            ->groupBy('admin_id')
            ->orderByDesc('total_contracts')
            ->get()
            ->filter(fn($row) => ((int) $row->total_contracts) > 0)
            ->values();
    }

}
