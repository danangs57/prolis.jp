{{-- 成約件数管理タブ --}}
@php
    $authAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $canEditContracts = $authAdmin?->canManageContracts() ?? false;
    $months = $contractMonths ?? collect();
    $hiddenBefore = $hiddenBeforeMonth ?? null;
    $setting = $contractSetting ?? null;
    $periodType = $setting->period_type ?? 'year';
    $homeTitle = $setting->home_title ?? '今月の成約数ランキング';
    $periodStart = $setting->period_start
        ? $setting->period_start->format('Y-m')
        : '';
    $periodEnd = $setting->period_end
        ? $setting->period_end->format('Y-m')
        : '';
    $termStart = $setting->term_start_month ? $setting->term_start_month : '';
    $containerMonthWidth = $months->count() * 110 + 300;
@endphp
@if ($canEditContracts)
    <div class="management_contents admin_manage_contents data-grid-container management_contents sp_container contents"
        style="{{ $activeTab === 'contracts' ? '' : 'display:none;' }};padding:0px;overflow-y: hidden;"
        jsToggleName="admin_manage_tab" jsToggleValue="3">
        <div class="management_contents_in">
            <div class="data-grid-header"
                style="align-items:flex-start;gap:12px;padding-top:5px;padding-left:10px;">
                <form
                    style="display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;"
                    method="post"
                    action="{{ route('admin.contract_display_settings.update') }}">
                    @csrf
                    <input name="active_tab" type="hidden" value="contracts">
                    <x-managements.form.input name="home_title" label="HOMEタイトル"
                        :inputFormAttributes="['style' => 'margin-bottom:0;']" :value="$homeTitle" :inputAttributes="['style' => 'width:260px;']"
                        :formAttributes="['style' => 'margin-bottom:0;']" />
                    <x-managements.form.select name="period_type" label="期間種別"
                        :inputFormAttributes="['style' => 'margin-bottom:0;']" :value="old('period_type', $periodType)" :choices="[
                            'year' => '年(1/1〜12/31)',
                            'term' => '期(開始月から1年)',
                            'range' => '任意期間',
                        ]"
                        selectType="array" :inputAttributes="['style' => 'margin-bottom:0;']" :isNullOptionAdd="false"
                        :isPatternString="true" :selectAttributes="[
                            'style' =>
                                'height:34px;padding:4px 8px;width:160px;',
                        ]"
                        :formAttributes="['style' => 'margin-bottom:0;']" />
                    <x-managements.form.input name="period_start" type="month"
                        :inputFormAttributes="['style' => 'margin-bottom:0;']" label="開始月" :value="old('period_start', $periodStart)"
                        :inputAttributes="['style' => 'height:34px;padding:4px 8px;']" :formAttributes="['style' => 'margin-bottom:0;']" />

                    <x-managements.form.input name="period_end" type="month"
                        :inputFormAttributes="['style' => 'margin-bottom:0;']" label="終了月" :value="old('period_end', $periodEnd)"
                        :inputAttributes="['style' => 'height:34px;padding:4px 8px;']" :formAttributes="['style' => 'margin-bottom:0;']" />
                    <div class="input-form-parent" style="">
                        <div class="input-form" style="margin-bottom:0;">
                            <p class="label">　</p>
                            <button class="basic-btn active" type="submit"
                                style="width:140px;height:34px">表示設定を保存</button>
                        </div>
                    </div>
                </form>
                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                    <form method="post"
                        action="{{ route('admin.monthly_contracts.reset_hidden') }}">
                        @csrf
                        <div class="input-form-parent" style="">
                            <div class="input-form" style="margin-bottom:0;">
                                <p class="label">　</p>
                                <input name="active_tab" type="hidden"
                                    value="contracts">
                                <button class="basic-btn active green"
                                    type="submit"
                                    style="width:140px;height:34px">非表示を全て表示</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="input-form-parent"
                    style="margin-left: auto;margin-right:15px;">
                    <div class="input-form" style="margin-bottom:0;">
                        <p class="label">　</p>
                        <button class="basic-btn active green" type="button"
                            style="width:140px;height:34px"
                            onclick="$('#contracts-update-form').submit();return false;">成約件数を更新</button>
                    </div>
                </div>
            </div>

            <form id="contracts-update-form" style="margin-bottom:15px;"
                method="post"
                action="{{ route('admin.monthly_contracts.update') }}">
                @csrf
                <input name="active_tab" type="hidden" value="contracts">
                @foreach ($months as $month)
                    <input name="contract_months[]" type="hidden"
                        value="{{ $month->format('Y-m') }}">
                @endforeach
                <div class="data-grid-container">
                    <div class="block-main data-grid admin-contracts-data-grid"
                        style="min-width:{{ $containerMonthWidth }}px; overflow-x:auto;">
                        <div class="head"
                            style="gap:4px;align-items:end;height: 35px;flex: none;    justify-content: flex-start;">
                            <p style="width:100px;flex:none;">社員No</p>
                            <p style="width:150px;flex:none;">スタッフ名</p>
                            @foreach ($months as $month)
                                @php
                                    $monthLabel = $month->format('Y年n月');
                                    $monthKey = $month->format('Y-m');
                                @endphp
                                <div
                                    style="min-width:110px;flex:none;display:flex;flex-direction:column;align-items:center;gap:4px;margin:0;position:relative;">
                                    <p>{{ $monthLabel }}</p>

                                    <button
                                        form="hide-contract-{{ $monthKey }}"
                                        type="submit"
                                        style="position:absolute;    top: -5px;right: -5px;    background-color: initial;border: none;"
                                        onclick="return confirm('{{ $monthLabel }}以前を非表示にします。よろしいですか？');">
                                        <span class="material-icons"
                                            style="font-size: 16px;color:red
                                            ">visibility_off</span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <div class="data-grid-contents contents">
                            @foreach ($contractAdmins as $admin)
                                <div class="line" style="">
                                    <div
                                        style="display:flex;gap:4px;align-items:center;justify-content: flex-start;">
                                        <p style="width:100px;flex:none;">
                                            {{ $admin->employee_number }}
                                        </p>
                                        <p style="width:150px;flex:none;">
                                            {{ $admin->name }}
                                        </p>
                                        @foreach ($months as $month)
                                            @php
                                                $monthKey = $month->format(
                                                    'Y-m',
                                                );
                                                $record = optional(
                                                    $contractRecords->get(
                                                        $admin->id,
                                                    ),
                                                )->get($monthKey);
                                                $currentCount = old(
                                                    "contracts.{$admin->id}.{$monthKey}",
                                                    $record?->contract_count,
                                                );
                                            @endphp
                                            <p
                                                style="min-width:110px;flex:none;">
                                                <input
                                                    name="contracts[{{ $admin->id }}][{{ $monthKey }}]"
                                                    type="number"
                                                    value="{{ $currentCount }}"
                                                    style="width:90px;"
                                                    min="0"
                                                    step="1">
                                            </p>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </form>
            @foreach ($months as $month)
                @php
                    $monthKey = $month->format('Y-m');
                @endphp
                <form id="hide-contract-{{ $monthKey }}" method="post"
                    action="{{ route('admin.monthly_contracts.hide_before') }}">
                    @csrf
                    <input name="active_tab" type="hidden" value="contracts">
                    <input name="target_month" type="hidden"
                        value="{{ $monthKey }}">
                </form>
            @endforeach
        </div>
    </div>
@endif
