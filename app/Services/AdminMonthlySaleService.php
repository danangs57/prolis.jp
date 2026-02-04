<?php

namespace App\Services;

use App\Models\AdminMonthlySale;
use Illuminate\Support\Carbon;

class AdminMonthlySaleService
{
    public static function upsertForMonth(
        int $adminId,
        Carbon $targetMonth,
        int $amount,
        int $collectionAmount = 0
    ): AdminMonthlySale {
        $normalized = $targetMonth->copy()->startOfMonth();

        return AdminMonthlySale::updateOrCreate(
            [
                'admin_id' => $adminId,
                'target_month' => $normalized,
            ],
            [
                'amount' => $amount,
                'collection_amount' => $collectionAmount,
            ],
        );
    }

    public static function getSalesForMonth(Carbon $targetMonth)
    {
        return AdminMonthlySale::with('admin')
            ->where('target_month', $targetMonth->copy()->startOfMonth())
            ->get()
            ->keyBy('admin_id');
    }
}
