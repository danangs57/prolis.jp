<?php

namespace App\Services;

use App\Models\ContractDisplaySetting;
use Illuminate\Support\Carbon;

class ContractDisplaySettingService
{
    public static function getOrCreateDefault(): ContractDisplaySetting
    {
        $setting = ContractDisplaySetting::first();

        if ($setting) {
            return $setting;
        }

        $hiddenBefore = Carbon::create(2024, 12, 31);

        return ContractDisplaySetting::create([
            'period_type' => 'year',
            'term_start_month' => 9,
            'home_title' => '今月の成約数ランキング',
            'hidden_before_month' => $hiddenBefore,
        ]);
    }

    public static function updateSetting(array $attributes, ?int $adminId = null): ContractDisplaySetting
    {
        $setting = self::getOrCreateDefault();
        $setting->fill($attributes);
        $setting->updated_by_admin_id = $adminId;
        $setting->save();

        return $setting;
    }

    public static function determinePeriod(ContractDisplaySetting $setting): array
    {
        $today = Carbon::now()->startOfDay();
        $type = $setting->period_type ?? 'year';

        if ($type === 'range') {
            $start = $setting->period_start
                ? Carbon::parse($setting->period_start)->startOfMonth()
                : $today->copy()->startOfYear();
            $end = $setting->period_end
                ? Carbon::parse($setting->period_end)->endOfMonth()
                : $today->copy()->endOfYear();
            if ($end->lessThan($start)) {
                $end = $start->copy()->endOfMonth();
            }
            return [$start, $end];
        }

        if ($type === 'term') {
            $monthNumber = $setting->term_start_month ?: 1;
            $monthNumber = max(1, min(12, (int) $monthNumber));
            $termStart = $today->copy()->month($monthNumber)->day(1);
            // 期間開始は「現在の日付が期開始月より前なら前年の期開始月」に寄せる
            if ($today->month < $monthNumber) {
                $termStart->subYear();
            }
            $termEnd = $termStart->copy()->addYear()->subDay()->endOfDay();
            return [$termStart, $termEnd];
        }

        // default: year
        $yearStart = $today->copy()->startOfYear();
        $yearEnd = $today->copy()->endOfYear();
        return [$yearStart, $yearEnd];
    }

    public static function formatPeriodLabel(Carbon $start, Carbon $end): string
    {
        return sprintf('%s〜%s現在', $start->format('n/j'), $end->format('n/j'));
    }
}
