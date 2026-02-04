<div class="sp_m_b_20 container"
    style="flex:1;margin-right: 30px;padding-bottom: 20px;height: calc(100% - 15px);overflow-y: auto;">
    @php
        $salesStartLabel = $salesRankingMonth->format('n/j');
        $salesEndLabel = $salesRankingMonth
            ->copy()
            ->endOfMonth()
            ->format('n/j');
        $baseQuery = request()->query();
        $prevQuery = array_merge($baseQuery, [
            'sales_ranking_month' => $salesRankingPrevMonth->format('Y-m'),
            'active_tab' => 'sales',
        ]);
        $nextQuery = array_merge($baseQuery, [
            'sales_ranking_month' => $salesRankingNextMonth->format('Y-m'),
            'active_tab' => 'sales',
        ]);
        $filteredSalesRanking = $salesRanking
            ->filter(function ($entry) {
                $amount = $entry->amount ?? 0;
                $collectionAmount = $entry->collection_amount ?? 0;
                return $amount !== 0 || $collectionAmount !== 0;
            })
            ->values();
        $salesMinLoop = 5;
        $salesMaxLoop = max($salesMinLoop, $filteredSalesRanking->count());
    @endphp
    <p class="sub-title" style="margin-bottom:0;">
        {{ $salesRankingMonth->format('n月') }}の売上ランキング
        ({{ $salesStartLabel }}〜{{ $salesEndLabel }})
    </p>
    <ul class="ranking-list">
        <li
            style="display: flex;align-items: center;line-height: 30px;padding-top:7px">
            <span class="rank-badge"
                style="margin-left: 3px;margin-right: 10px;background-color: white;"></span>
            <span
                style="width: 110px;display: inline-block;text-align: right;margin-right: 10px;padding-top: 4px;flex: none;">
                売上額
            </span>
            <span
                style="width: 100px;display: inline-block;text-align: right;margin-right: 10px;padding-top: 4px;flex: none;">
                回収額
            </span>
            <span
                style="display: inline-block;padding-top: 4px;flex:1;margin-left: 40px;">
                スタッフ名
            </span>
        </li>

        @for ($i = 0; $i < $salesMaxLoop; $i++)
            @php
                $saleEntry = $filteredSalesRanking[$i] ?? null;
                $amountDisplay = $saleEntry
                    ? number_format($saleEntry->amount) . '円'
                    : '-';
                $collectionAmountDisplay = $saleEntry
                    ? number_format($saleEntry->collection_amount) . '円'
                    : '-';
                $adminName =
                    $saleEntry && $saleEntry->admin
                        ? $saleEntry->admin->name
                        : '-';
            @endphp
            <li
                style="display: flex;align-items: center;line-height: 30px;padding-top:7px">
                @if ($i + 1 <= 3)
                    <img src="{{ asset('images/icon/NO' . ($i + 1) . '.svg') }}"
                        alt="NO{{ $i + 1 }}"
                        style="height: 16px; vertical-align: middle; margin-right: 6px;height: 24px;margin-top: -4px;">
                @else
                    <span class="rank-badge"
                        style="margin-left: 3px;margin-right: 10px;">{{ $i + 1 }}</span>
                @endif
                <span
                    style="width: 110px;display: inline-block;text-align: right;margin-right: 10px;padding-top: 4px;flex: none;">
                    {{ $amountDisplay }}
                </span>
                <span
                    style="width: 100px;display: inline-block;text-align: right;margin-right: 10px;padding-top: 4px;flex: none;">
                    {{ $collectionAmountDisplay }}
                </span>
                <span
                    style="display: inline-block;padding-top: 4px;flex:1;margin-left: 40px;">
                    {{ $adminName }}
                </span>
            </li>
        @endfor
    </ul>
    <div style="display:flex;gap:8px;justify-content:center;margin-top:10px;">
        <a class="basic-btn active"
            href="{{ route('admin.dashboard', $prevQuery) }}"
            style="width:60px;text-align:center;padding:4px;">◀</a>
        @if ($salesRankingNextDisabled)
            <span class="basic-btn disabled"
                style="width:60px;text-align:center;padding:4px;">▶</span>
        @else
            <a class="basic-btn active"
                href="{{ route('admin.dashboard', $nextQuery) }}"
                style="width:60px;text-align:center;padding:4px;">▶</a>
        @endif
    </div>
</div>
