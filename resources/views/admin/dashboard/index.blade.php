<x-managements.container>
    <x-managements.main sideName="" sideSubName="HOME">
        <div class="dashboard-container">
            <div class="dashboard-container-inner" style="">
                <div class="container" style="width:100%;margin-bottom: 20px;">
                    <p class="title" style="font-size: 18px;">物件検索</p>
                    <form action="{{ route('admin.building.index') }}"
                        method="get">
                        <div class="dashboard-search-toggle" role="radiogroup"
                            aria-label="検索対象">
                            <input class="dashboard-search-toggle__input"
                                id="search_type_1" name="_search_type"
                                type="radio" value="1"
                                route="{{ route('admin.building.index') }}"
                                checked>
                            <label class="dashboard-search-toggle__label"
                                for="search_type_1">
                                <span
                                    class="material-icons dashboard-search-toggle__icon">apartment</span>
                                <span style="padding-bottom: 3px;">物件検索</span>
                            </label>
                            <input class="dashboard-search-toggle__input"
                                id="search_type_2" name="_search_type"
                                type="radio" value="2"
                                route="{{ route('admin.building_room.index') }}">
                            <label class="dashboard-search-toggle__label"
                                for="search_type_2">
                                <span
                                    class="material-icons dashboard-search-toggle__icon">person</span>
                                <span style="padding-bottom: 3px;">所有者検索</span>
                            </label>
                        </div>
                        <div class="building_search">
                            <div class="flex-4">
                                <x-managements.form.input
                                    name="searches[name/%LIKE%]" label="物件名"
                                    placeholder="物件名を入力" />
                                <x-managements.form.input
                                    name="searches[postal_code/%LIKE%]"
                                    label="物件郵便番号" placeholder="郵便番号を入力" />
                                <x-managements.form.select
                                    name="searches[prefecture_type_id]"
                                    selectType="enum" label="物件都道府県"
                                    :choices="\App\Enums\PrefTypeEnum::cases()" />
                                <x-managements.form.input
                                    name="searches[address1/%LIKE%]"
                                    label="物件住所" placeholder="住所を入力" />
                            </div>
                            <div class="flex-4 sp_flex_3">
                                <div class="input-form-parent">
                                    <div class="input-form">
                                        <p class="label">築年数（開始）
                                        </p>
                                        <p class="form">
                                            <select
                                                name="etc_searches[building_start_year]">
                                                @for ($i = 1900; $i <= date('Y'); $i++)
                                                    <option
                                                        value="{{ $i }}"
                                                        {{ ($param['etc_searches']['building_start_year'] ?? '') == $i ? 'selected' : '' }}>
                                                        {{ $i }}年
                                                    </option>
                                                    @if ($i == 1980)
                                                        <option value=""
                                                            {{ ($param['etc_searches']['building_start_year'] ?? '') == '' ? 'selected' : '' }}>
                                                        </option>
                                                    @endif
                                                @endfor
                                            </select>
                                        </p>
                                    </div>
                                </div>
                                <div
                                    style="width:20px;font-size: 20px;text-align: center;margin-top: 13px;">
                                    ~</div>
                                <div class="input-form-parent">
                                    <div class="input-form">
                                        <p class="label">築年数（終了）
                                        </p>
                                        <p class="form">
                                            <select
                                                name="etc_searches[building_end_year]">
                                                @for ($i = 1900; $i <= date('Y'); $i++)
                                                    <option
                                                        value="{{ $i }}"
                                                        {{ ($param['etc_searches']['building_end_year'] ?? '') == $i ? 'selected' : '' }}>
                                                        {{ $i }}年
                                                    </option>
                                                    @if ($i == 1980)
                                                        <option value=""
                                                            {{ ($param['etc_searches']['building_end_year'] ?? '') == '' ? 'selected' : '' }}>
                                                        </option>
                                                    @endif
                                                @endfor
                                            </select>
                                        </p>
                                    </div>
                                </div>
                                <p class="building-year-warning"
                                    style="font-size: 14px;color: red;margin-top: 0px;width:auto;display: none;none">
                                    ※築年数は、物件の築年数を入力してください。
                                </p>
                            </div>
                            <x-managements.input-form
                                name="etc_searches[free_word]"
                                label="フリーワード（半角スペース入力で複数ワード検索可能）" />
                        </div>
                        <div class="building_room_search"
                            style="display: none;margin-bottom: 20px;">
                            <div class="flex-4">
                                <x-managements.form.select
                                    name="searches[status_type_id]"
                                    selectType="enum" label="ステータス"
                                    :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
                                <x-managements.form.input
                                    name="searches[room_number/%LIKE%]"
                                    label="号室" placeholder="号室を入力" />
                                <x-managements.form.input
                                    name="etc_searches[owner_name]"
                                    label="所有者名前" placeholder="名前を入力" />
                                <x-managements.form.select
                                    name="searches[charge_admin_id]"
                                    value="{{ $param['searches']['charge_admin_id'] ?? '' }}"
                                    label="担当者" :choices="\App\Models\Admin::all()->pluck(
                                        'name',
                                        'id',
                                    )" />
                            </div>
                            <div class="flex-4">
                                <x-managements.form.input
                                    name="etc_searches[owner_postal_code]"
                                    label="所有者郵便番号" placeholder="郵便番号を入力" />
                                <x-managements.form.select
                                    name="etc_searches[owner_prefecture_type_id]"
                                    selectType="enum" label="所有者都道府県"
                                    :choices="\App\Enums\PrefTypeEnum::cases()" />
                                <x-managements.form.input
                                    name="etc_searches[owner_address1]"
                                    label="所有者住所" placeholder="住所を入力" />
                                <x-managements.form.input
                                    name="etc_searches[owner_phone_number]"
                                    label="所有者電話番号" placeholder="電話番号を入力" />
                            </div>
                            <div class="flex-4">
                                <div class="sp_none" style="width: 75%;">
                                    <x-managements.input-form
                                        name="etc_searches[free_word]"
                                        :inputAttributes="[
                                            'class' => 'clone_same_name',
                                        ]"
                                        label="フリーワード（半角スペース入力で複数ワード検索可能）" />
                                </div>
                                <div class="pc_none" style="width: 100%;">
                                    <x-managements.input-form
                                        name="etc_searches[free_word]"
                                        :inputAttributes="[
                                            'class' => 'clone_same_name',
                                        ]"
                                        label="フリーワード（半角スペース入力で複数ワード検索可能）" />
                                </div>
                                <div class="flex" style="margin-top: 16px;">
                                    <input id="is_reminder"
                                        name="etc_searches[is_reminder]"
                                        type="checkbox" value="1"
                                        style="margin:0px;transform: scale(1.3);"
                                        {{ $param['searches']['is_reminder'] ?? false ? 'checked' : '' }}>
                                    <label for="is_reminder"
                                        style="font-size: 13px;padding-left: 5px;">リマインドのみ表示</label>
                                </div>
                            </div>

                        </div>

                        <div class="flex"
                            style="justify-content: center;margin-bottom: 10px;">
                            <button class="basic-btn active"
                                style="width: 300px;">条件検索</button>
                        </div>
                    </form>
                </div>
                <div
                    style="flex: 1;overflow-y: hidden;display: flex;flex-direction: column;">
                    <p class="title" style="font-size: 18px;">全メンバーの状況</p>
                    <div class="pc_flex flex"
                        style="align-items: start;height: 100%;overflow: hidden;">
                        <div class="container"
                            style="margin-right: 20px;flex:1;display: none">
                            <p class="sub-title">総契約数（直近1年間）</p>
                            <div class="flex" style="align-items: end;">
                                <p class="main_content blue"
                                    style="font-size: 30px;padding-right:5px">
                                    {{ number_format(\App\Services\BuildingRoomService::get_this_year_contract_count()) }}
                                </p>
                                <p
                                    style="font-weight: bold;padding-bottom: 7px;">
                                    件</p>
                            </div>
                        </div>
                        <div style="margin-right: 20px;flex:1">
                            <div class="sp_m_b_5 container"
                                style="margin-bottom: 20px;">
                                <p class="sub-title">
                                    総物件棟数</p>
                                <div class="flex" style="align-items: end;">
                                    <p class="main_content blue"
                                        style="font-size: 30px;padding-right:5px">
                                        {{ number_format(\App\Services\BuildingService::get_total_count()) }}
                                    </p>
                                    <p
                                        style="font-weight: bold;padding-bottom: 7px;">
                                        件</p>
                                </div>
                            </div>
                            <div class="sp_m_b_20 container">
                                <p class="sub-title">
                                    総リスト数</p>
                                <div class="flex" style="align-items: end;">
                                    <p class="main_content blue"
                                        style="font-size: 30px;padding-right:5px">
                                        {{ number_format(\App\Services\BuildingRoomService::get_total_count()) }}
                                    </p>
                                    <p
                                        style="font-weight: bold;padding-bottom: 7px;">
                                        件</p>
                                </div>
                            </div>
                        </div>
                        @include('admin.dashboard.parts.amount_ranking')
                        @include('admin.dashboard.parts.ranking')

                    </div>
                </div>
            </div>
            <div class="charge charge-container container"
                style="    height: calc(100% - 15px);">
                @php
                    $selectionEnabled = $canSelectChargeAdmin ?? false;
                    $targetAdmin =
                        $selectedAdmin ??
                        ($selectionEnabled
                            ? null
                            : Auth::guard('admin')->user());
                    $selectedLabel = $targetAdmin
                        ? $targetAdmin->name
                        : '全担当者';
                @endphp
                <div style="margin-bottom: 10px;">
                    <p class="title"
                        style="font-size: 18px;margin:0;margin-bottom: 20px;">
                        担当案件商談状況</p>
                    @if ($selectionEnabled)
                        <form
                            style="display:flex;align-items:center;gap:8px;margin-top:8px;"
                            method="get"
                            action="{{ route('admin.dashboard') }}">
                            @foreach ($param['searches'] ?? [] as $key => $value)
                                @if ($key !== 'charge_admin_id')
                                    <input
                                        name="searches[{{ $key }}]"
                                        type="hidden"
                                        value="{{ $value }}">
                                @endif
                            @endforeach
                            <select name="searches[charge_admin_id]"
                                style="height: 32px;border-radius:4px;border:1px solid #ccc;line-height: 32px;">
                                <option value=""
                                    {{ $targetAdmin ? '' : 'selected' }}>
                                    全担当者</option>
                                @foreach ($chargeAdmins as $chargeAdmin)
                                    <option value="{{ $chargeAdmin->id }}"
                                        {{ $targetAdmin && $targetAdmin->id === $chargeAdmin->id ? 'selected' : '' }}>
                                        {{ $chargeAdmin->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="basic-btn active" type="submit"
                                style="width:100px;">決定</button>
                        </form>
                    @else
                        <p style="margin:8px 0 0;font-size:14px;">
                            {{ $selectedLabel }}</p>
                    @endif
                </div>
                <p class="charge-status"
                    style="background-color: #97875a;margin-bottom: 5px;">
                    ▼ 継続
                </p>
                <ul class="status-list">
                    @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                        @if ($status->type() === 'continuation')
                            @php
                                $count = $statusCounts[$status->value] ?? 0;
                                $linkParams = [
                                    'searches[status_type_id]' =>
                                        $status->value,
                                ];
                                if ($targetAdmin) {
                                    $linkParams['searches[charge_admin_id]'] =
                                        $targetAdmin->id;
                                }
                            @endphp
                            <li>
                                <p>{{ $status->label() }}</p>
                                <p>
                                    @if ($count > 0)
                                        <a class="dummy-link"
                                            href="{{ route('admin.building_room.index', $linkParams) }}">
                                            {{ $count }}件
                                        </a>
                                    @else
                                        0件
                                    @endif
                                </p>
                            </li>
                        @endif
                    @endforeach
                </ul>
                <p class="charge-status"
                    style="margin-top: 15px;margin-bottom: 5px;">▼ 完了済</p>
                <ul class="status-list">
                    @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                        @if ($status->type() === 'completed')
                            @php
                                $count = $statusCounts[$status->value] ?? 0;
                                $linkParams = [
                                    'searches[status_type_id]' =>
                                        $status->value,
                                ];
                                if ($targetAdmin) {
                                    $linkParams['searches[charge_admin_id]'] =
                                        $targetAdmin->id;
                                }
                            @endphp
                            <li>
                                <p>{{ $status->label() }}</p>
                                <p>
                                    @if ($count > 0)
                                        <a class="dummy-link"
                                            href="{{ route('admin.building_room.index', $linkParams) }}">
                                            {{ $count }}件
                                        </a>
                                    @else
                                        0件
                                    @endif
                                </p>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
