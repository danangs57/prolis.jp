<x-managements.container>
    <x-managements.main sideName="" sideSubName="物件一覧">
        <div class="data-grid-container management_contents sp_container">
            <div class="management_contents_in">
                <x-managements.search-form :data="$param">
                    <div class="data-grid-header">
                        <div class="search">
                            <p class="search-input" style="width: 300px;">
                                <input class="clone_same_name"
                                    name="searches[name/%LIKE%]" type="text"
                                    value="{{ $param['searches']['name/%LIKE%'] ?? '' }}"
                                    placeholder="物件名を入力">
                            </p>
                            <button class="basic-btn active">検索</button>
                            <x-managements.search-detail-toggle
                                target=".search-detail" />
                        </div>
                        <div class="pagination">
                            {{ $buildings->appends(request()->query())->links() }}
                        </div>
                    </div>
                    <div class="search-detail" style="display: none;">
                        <div class="building_search">
                            <div class="flex-4">
                                <x-managements.form.input
                                    name="searches[name/%LIKE%]"
                                    value="{{ $param['searches']['name/%LIKE%'] ?? '' }}"
                                    :inputAttributes="['class' => 'clone_same_name']" label="物件名"
                                    placeholder="物件名を入力" />
                                <x-managements.form.input
                                    name="searches[postal_code/%LIKE%]"
                                    value="{{ $param['searches']['postal_code/%LIKE%'] ?? '' }}"
                                    label="物件郵便番号" placeholder="郵便番号を入力" />
                                <x-managements.form.select
                                    name="searches[prefecture_type_id]"
                                    value="{{ $param['searches']['prefecture_type_id'] ?? '' }}"
                                    selectType="enum" label="物件都道府県"
                                    :choices="\App\Enums\PrefTypeEnum::cases()" />
                                <x-managements.form.input
                                    name="searches[address1/%LIKE%]"
                                    value="{{ $param['searches']['address1/%LIKE%'] ?? '' }}"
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
                            <div style="padding-bottom: 1px;">
                                <x-managements.input-form
                                    name="etc_searches[free_word]"
                                    value="{{ $param['etc_searches']['free_word'] ?? '' }}"
                                    label="フリーワード（半角スペース入力で複数ワード検索可能）" />
                            </div>
                            <div
                                style="margin-top: -10px;padding-bottom: 10px;text-align: center;">
                                <button class="basic-btn active"
                                    style="margin: 0px auto;width:300px">検索</button>
                            </div>
                        </div>
                    </div>
                </x-managements.search-form>
                <div class="block-main-container">
                    <div class="block-main data-grid building-data-grid"
                        style="margin-top: 15px;">
                        <div class="head">
                            <p class="order-btn" jsOrderName="name">物件名</p>
                            <p class="order-btn" jsOrderName="postal_code">郵便番号
                            </p>
                            <p class="order-btn"
                                jsOrderName="prefecture_type_id">
                                都道府県</p>
                            <p class="order-btn" jsOrderName="address1">住所1</p>
                            <p class="order-btn" jsOrderName="built_date">築年月日
                            </p>
                            <p class="order-btn" jsOrderName="structure">構造</p>
                            <p class="order-btn" jsOrderName="floor_count">階層
                            </p>
                            <p class="order-btn" jsOrderName="unit_count">戸数</p>
                            <p>最寄り駅
                            </p>
                            <p>取込日時</p>
                        </div>
                        <div class="data-grid-contents contents">
                            @if ($buildings->count() > 0)
                                @foreach ($buildings as $building)
                                    <div class="line">
                                        <div
                                            onclick="location.href='{{ route('admin.building.edit', \Crypt::encrypt($building['id'])) }}'">
                                            <p>
                                                {{ $building['name'] }}
                                            </p>
                                            <p>
                                                {{ $building['postal_code'] ? '〒' . $building['postal_code'] : '' }}
                                            </p>
                                            <p>
                                                {{ $building->prefecture_type_label }}
                                            </p>
                                            @php
                                                $builtDateValue =
                                                    $building['built_date'] ??
                                                    null;
                                                $builtAgeLabel = null;
                                                if ($builtDateValue) {
                                                    try {
                                                        $builtDate = \Carbon\Carbon::parse(
                                                            $builtDateValue,
                                                        );
                                                        $now = \Carbon\Carbon::now();
                                                        if (
                                                            $builtDate->lessThanOrEqualTo(
                                                                $now,
                                                            )
                                                        ) {
                                                            $totalMonths = $builtDate->diffInMonths(
                                                                $now,
                                                            );
                                                            $years = intdiv(
                                                                $totalMonths,
                                                                12,
                                                            );
                                                            $months =
                                                                $totalMonths %
                                                                12;

                                                            if ($years > 0) {
                                                                $builtAgeLabel =
                                                                    '築' .
                                                                    $years .
                                                                    '年';
                                                            } else {
                                                                $builtAgeLabel =
                                                                    '築' .
                                                                    $months .
                                                                    'ヶ月';
                                                            }
                                                        } else {
                                                            $builtAgeLabel =
                                                                '未竣工';
                                                        }
                                                    } catch (\Throwable $th) {
                                                        $builtAgeLabel = null;
                                                    }
                                                }
                                            @endphp
                                            <p>
                                                {{ trim(($building->prefecture_type_label ?? '') . ($building['address1'] ?? '')) }}
                                            </p>
                                            <p>
                                                @if ($builtDateValue)
                                                    {{ $builtDateValue }}
                                                    ({{ $builtAgeLabel ?? '-' }})
                                                @else
                                                    -
                                                @endif
                                            </p>
                                            <p>
                                                {{ $building['structure'] }}
                                            </p>
                                            <p>
                                                {{ $building['floor_count'] }}階
                                            </p>
                                            <p>
                                                {{ $building['unit_count'] }}戸
                                            </p>
                                            <p>
                                                {{ $building['nearest_station'] }}
                                            </p>
                                            <p>
                                                {{ $building['created_at']->format('Y-m-d H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="no-data-text">
                                    物件がまだありません
                                </p>
                            @endif
                        </div>
                        <div class="data-grid-header"
                            style="padding: 5px 15px 20px 0;display: flex;justify-content:end;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
