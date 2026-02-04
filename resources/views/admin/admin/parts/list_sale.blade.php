{{-- 売上管理タブ --}}
@php
    $authAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $isManager = $authAdmin?->isManager() ?? false;
@endphp
@if ($isManager)
    <div class="management_contents admin_manage_contents data-grid-container management_contents sp_container contents"
        style="{{ $activeTab === 'sales' ? '' : 'display:none;' }};padding:0px"
        jsToggleName="admin_manage_tab" jsToggleValue="2">
        <div class="management_contents_in">
            <form method="get">
                <input name="active_tab" type="hidden" value="sales">
                <div class="data-grid-header">
                    <div class="search"
                        style="display:flex;align-items:center;gap:10px;">
                        <p class="search-input"
                            style="min-width:180px;margin-bottom:0;">
                            <select name="sales_month"
                                style="height:34px;padding:4px 8px;">
                                @foreach ($salesMonthOptions as $optionMonth)
                                    @php
                                        $optionValue = $optionMonth->format(
                                            'Y-m',
                                        );
                                    @endphp
                                    <option value="{{ $optionValue }}"
                                        @selected($optionValue === $salesMonthFormatted)>
                                        {{ $optionMonth->format('Y年n月') }}
                                    </option>
                                @endforeach
                            </select>
                        </p>
                        <button class="basic-btn active" type="submit"
                            style="width:100px;">表示</button>
                    </div>
                    <div class="pagination" style="gap:12px;">
                        <button class="basic-btn active green" type="button"
                            style="width:160px;"
                            onclick="document.getElementById('sales-update-form').submit();">
                            売上/回収を更新
                        </button>
                    </div>
                </div>
            </form>
            <form id="sales-update-form" style="margin-bottom:15px;"
                method="post"
                action="{{ route('admin.monthly_sales.update') }}">
                @csrf
                <input name="sales_month" type="hidden"
                    value="{{ $salesMonthFormatted }}">
                @php
                    $rankingData = $salesAdmins
                        ->map(function ($admin) use ($salesRecords) {
                            $record = $salesRecords->get($admin->id);
                            $amount = optional($record)->amount ?? 0;
                            return [
                                'admin' => $admin,
                                'amount' => $amount,
                                'collection_amount' =>
                                    optional($record)->collection_amount ?? 0,
                            ];
                        })
                        ->sortByDesc('amount')
                        ->values();
                    $rankLookup = [];
                    foreach ($rankingData as $idx => $item) {
                        $rankLookup[$item['admin']->id] = $idx + 1;
                    }
                @endphp
                <div class="data-grid-container">
                    <div class="block-main data-grid admin-sales-data-grid"
                        style="min-width: 600px;">
                        <div class="head">
                            <p style="width:60px;flex:none;">順位</p>
                            <p style="width:150px;flex:none;">社員No</p>
                            <p style="width:150px;flex:none;">スタッフ名</p>
                            <p style="width:150px;flex:none;">売上金額</p>
                            <p style="flex:1">回収金額</p>
                        </div>
                        <div class="data-grid-contents contents">
                            @foreach ($salesAdmins as $admin)
                                @php
                                    $record = $salesRecords->get($admin->id);
                                    $existingAmount =
                                        optional($record)->amount ?? 0;
                                    $existingCollectionAmount =
                                        optional($record)->collection_amount ??
                                        0;
                                    $currentAmount = old(
                                        'sales.' . $admin->id . '.amount',
                                        $existingAmount,
                                    );
                                    $currentCollectionAmount = old(
                                        'sales.' .
                                            $admin->id .
                                            '.collection_amount',
                                        $existingCollectionAmount,
                                    );
                                @endphp
                                <div class="line">
                                    <div>
                                        <p style="width:60px;flex:none;">
                                            {{ $rankLookup[$admin->id] ?? '-' }}
                                        </p>
                                        <p style="width:150px;flex:none;">
                                            {{ $admin->employee_number }}
                                        </p>
                                        <p style="width:150px;flex:none;">
                                            {{ $admin->name }}
                                        </p>

                                        <p style="width:150px;flex:none;">
                                            <input
                                                name="sales[{{ $admin->id }}][admin_id]"
                                                type="hidden"
                                                value="{{ $admin->id }}">
                                            <input
                                                name="sales[{{ $admin->id }}][amount]"
                                                type="number"
                                                value="{{ $currentAmount }}"
                                                style="width:120px;"
                                                min="0" step="1">
                                        </p>
                                        <p style="flex:1">
                                            <input
                                                name="sales[{{ $admin->id }}][collection_amount]"
                                                type="number"
                                                value="{{ $currentCollectionAmount }}"
                                                style="width:120px;"
                                                min="0" step="1">
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
