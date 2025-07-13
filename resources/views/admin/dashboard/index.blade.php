<x-managements.container>
    <x-managements.main sideName="HOME">
        <div class="dashboard-container">
            <div style="flex: 1">
                <div class="container" style="width:100%;margin-bottom: 20px;">
                    <p class="title">物件検索</p>
                    <form action="{{ route('admin.building.index') }}"
                        method="get">
                        <div class="flex-4" style="margin-left: -4px">
                            <input id="search_type_1" name="_search_type"
                                type="radio" value="1"
                                style="width:20px;margin:0px"
                                route="{{ route('admin.building.index') }}"
                                checked>
                            <label for="search_type_1"
                                style="font-size: 13px;">物件検索</label>
                            <input id="search_type_2" name="_search_type"
                                type="radio" value="2"
                                style="width:20px;margin:0px;margin-left: 10px;"
                                route="{{ route('admin.building_room.index') }}">
                            <label for="search_type_2"
                                style="font-size: 13px;">部屋検索</label>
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
                            <div class="flex-4">
                                <x-managements.form.input
                                    name="etc_searches[building_start_year]"
                                    type="month" label="築年数（開始）"
                                    placeholder="築年数を入力" />
                                <div
                                    style="width:20px;font-size: 20px;text-align: center;margin-top: 13px;">
                                    ~</div>
                                <x-managements.form.input
                                    name="etc_searches[building_end_year]"
                                    type="month" label="築年数（終了）"
                                    placeholder="築年数を入力" />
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
                            style="display: none;">
                            <div>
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
                            </div>
                            <x-managements.input-form
                                name="etc_searches[free_word]"
                                label="フリーワード（半角スペース入力で複数ワード検索可能）" />
                            <div class="flex"
                                style="padding-bottom: 20px;margin-top: -15px;">
                                <input id="is_reminder"
                                    name="searches[is_reminder]" type="checkbox"
                                    value="1" style="margin:0px"
                                    {{ $param['searches']['is_reminder'] ?? false ? 'checked' : '' }}>
                                <label for="is_reminder"
                                    style="font-size: 13px;padding-left: 5px;padding-top:3px">リマインドのみ表示</label>
                            </div>
                        </div>

                        <div class="flex"
                            style="justify-content: center;margin-bottom: 10px;">
                            <button class="basic-btn active"
                                style="width: 300px;">条件検索</button>
                        </div>
                    </form>
                </div>
                <div>
                    <p class="title">全メンバーの状況</p>
                    <div class="flex" style="align-items: start;">
                        <div class="container"
                            style="margin-right: 20px;flex:1">
                            <p class="sub-title">総契約数（直近1年間）</p>
                            <div class="flex" style="align-items: end;">
                                <p class="main_content blue"
                                    style="font-size: 30px;">
                                    {{ number_format(\App\Services\BuildingRoomService::get_this_year_contract_count()) }}
                                </p>
                                <p style="font-weight: bold;">件</p>
                            </div>
                        </div>
                        <div style="margin-right: 20px;flex:1">
                            <div class="container"
                                style="margin-bottom: 20px;">
                                <p class="sub-title">総物件数</p>
                                <div class="flex" style="align-items: end;">
                                    <p class="main_content blue">
                                        {{ number_format(\App\Services\BuildingService::get_total_count()) }}
                                    </p>
                                    <p style="font-weight: bold;">件</p>
                                </div>
                            </div>
                            <div class="container">
                                <p class="sub-title">総戸数</p>
                                <div class="flex" style="align-items: end;">
                                    <p class="main_content blue">
                                        {{ number_format(\App\Services\BuildingRoomService::get_total_count()) }}
                                    </p>
                                    <p style="font-weight: bold;">戸</p>
                                </div>
                            </div>
                        </div>
                        <div class="container" style="flex:1">
                            <p class="sub-title">今月の成約数ランキング</p>
                            <ul class="ranking-list">
                                @foreach (\App\Services\AdminService::get_contract_ranking() as $ranking)
                                    <li>{{ $loop->iteration }}位
                                        <span
                                            style="width: 40px;display: inline-block;text-align: right;">
                                            {{ number_format($ranking->contract_count) }}件
                                        </span>
                                        <span
                                            style="width: 100px;display: inline-block;">
                                            {{ $ranking->admin->name }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @php
                $admin = Auth::guard('admin')->user();
            @endphp
            <div class="charge container"
                style="margin-left: 20px;width: 250px;">
                <p class="title">担当案件商談状況</p>
                <p class="charge-status" style="background-color: #97875a;">
                    ▼継続
                </p>
                <ul class="status-list">
                    @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                        @if ($status->type() === 'continuation')
                            @php
                                $count = $admin->building_rooms_count(
                                    $status->value,
                                );
                            @endphp
                            <li>
                                <p>{{ $status->label() }}</p>
                                <p>
                                    @if ($count > 0)
                                        <a class="dummy-link"
                                            href="{{ route('admin.building_room.index', [
                                                'searches[status_type_id]' => $status->value,
                                                'searches[charge_admin_id]' => $admin->id,
                                            ]) }}">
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
                <p class="charge-status">▼完了済</p>
                <ul class="status-list">
                    @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                        @if ($status->type() === 'completed')
                            @php
                                $count = $admin->building_rooms_count(
                                    $status->value,
                                );
                            @endphp
                            <li>
                                <p>{{ $status->label() }}</p>
                                <p>
                                    @if ($count > 0)
                                        <a class="dummy-link"
                                            href="{{ route('admin.building_room.index', [
                                                'searches[status_type_id]' => $status->value,
                                                'searches[charge_admin_id]' => $admin->id,
                                            ]) }}">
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
