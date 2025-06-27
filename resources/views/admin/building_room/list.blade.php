<x-managements.container>
    <x-managements.main sideName="物件">
        <div class="data-grid-container management_contents">
            <div class="management_contents_in">
                <x-managements.search-form :data="$param">
                    <div class="data-grid-header">
                        <div class="search">
                            <p class="search-input">
                                <input name="etc_searches[building_name]"
                                    type="text"
                                    value="{{ $param['etc_searches']['building_name'] ?? '' }}"
                                    placeholder="物件名を入力">
                            </p>
                            <button class="basic-btn active">検索</button>
                            <p class="search-detail-open js-slide-toggle"
                                target=".search-detail">
                                <span class="material-icons"
                                    style="margin-top:-2px">add</span>
                                検索条件を表示/非表示
                            </p>
                        </div>
                        {{--  <div class="create">
                            <a class="basic-btn active green"
                                href="{{ route('admin.building_room.create') }}">新規作成</a>
                        </div>  --}}
                        <div class="pagination">
                            {{ $building_rooms->appends(request()->query())->links() }}
                        </div>
                    </div>
                    <div class="search-detail"
                        style="display: {{ $param['etc_searches'] || $param['searches'] ? 'block' : 'none' }};">
                        <div class="flex" style="margin-bottom: -15px;">
                            <div style="width: 20%;padding-right: 10px;">
                                <x-managements.input-form
                                    name="etc_searches[owner_name]"
                                    label="所有者名" />
                            </div>
                            <div style="width: 20%;padding-right: 10px;">
                                <x-managements.input-form
                                    name="etc_searches[owner_phone_number]"
                                    label="所有者電話番号" />
                            </div>
                            <div style="width: 20%;padding-right: 10px;">
                                <x-managements.input-form
                                    name="etc_searches[owner_postal_code]"
                                    label="所有者郵便番号" />
                            </div>
                            <div style="width: 20%;padding-right: 10px;">
                                <x-managements.form.select
                                    name="etc_searches[owner_prefecture_type_id]"
                                    label="所有者都道府県" selectType="enum"
                                    :choices="\App\Enums\PrefTypeEnum::cases()" />
                            </div>
                            <div style="width: 20%;padding-right: 0px;">
                                <x-managements.input-form
                                    name="etc_searches[owner_address1]"
                                    label="所有者住所" />
                            </div>
                        </div>
                        <div class="flex" style="margin-bottom: -10px;">
                            <div style="width: 20%;padding-right: 10px;">
                                <x-managements.form.select
                                    name="searches[status_type_id]"
                                    value="{{ $param['searches']['status_type_id'] ?? '' }}"
                                    selectType="enum" label="ステータス"
                                    :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
                            </div>
                            <div style="width: 20%;padding-right: 10px;">
                                <x-managements.form.select
                                    name="searches[charge_admin_id]"
                                    value="{{ $param['searches']['charge_admin_id'] ?? '' }}"
                                    label="担当者" :choices="\App\Models\Admin::all()" />
                            </div>
                            <div style="width: 60%;padding-right: 0px;">
                                <x-managements.input-form
                                    name="etc_searches[free_word]"
                                    label="フリーワード" />
                            </div>
                        </div>
                        <div style="padding-bottom: 20px;">
                            <input id="is_reminder" name="searches[is_reminder]"
                                type="checkbox" value="1"
                                style="margin:0px"
                                {{ $param['searches']['is_reminder'] ?? false ? 'checked' : '' }}>
                            <label for="is_reminder">リマインドのみ表示</label>
                        </div>
                        <div
                            style="display: flex;justify-content: center;padding:0px;margin:0px;padding: 15px;margin-top: -25px;  ">
                            <button class="basic-btn active"
                                style="margin:0px;padding:0px;width: 300px;">検索</button>
                        </div>
                    </div>

                </x-managements.search-form>
                <div class="block-main data-grid building-room-data-grid">
                    <div class="head">
                        <p class="order-btn" jsOrderName="status_type_id">
                            ステータス
                        </p>
                        <p class="order-btn" jsOrderName="building_id">物件名</p>
                        <p class="order-btn" jsOrderName="room_number">号室</p>
                        <p class="order-btn" jsOrderName="area">㎡</p>
                        <p class="order-btn" jsOrderName="contract_price">成約金額
                        </p>
                        <p class="order-btn" jsOrderName="owner_id">所有者名</p>
                        <p>バルク</p>
                        <p>自宅番号</p>
                        <p>携帯番号</p>
                        <p>住所</p>
                        <p>担当者</p>
                        <p>フリーメモ</p>
                        <p></p>
                    </div>
                    <div class="contents">
                        @if ($building_rooms->count() > 0)
                            @foreach ($building_rooms as $building_room)
                                <div
                                    class="line {{ $building_room->is_reminder ? 'reminder' : '' }} {{ $building_room->status_type_id ? \App\Enums\BuildingRoomStatusEnum::from($building_room->status_type_id)->bg_class() : '' }}">
                                    <div>
                                        <p>
                                            <select class="list_status_change"
                                                name="status_type_id"
                                                style="height: 25px;"
                                                csrf_token="{{ csrf_token() }}"
                                                route="{{ route('admin.building_room.status_change', $building_room->encrypt_id) }}">
                                                <option value="">
                                                    ステータス選択
                                                </option>
                                                @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                                                    <option
                                                        value="{{ $status->value }}"
                                                        {{ $building_room->status_type_id == $status->value ? 'selected' : '' }}>
                                                        {{ $status->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </p>
                                        <p>
                                            <a class="dummy-link"
                                                href="{{ route('admin.building_room.edit', \Crypt::encrypt($building_room['id'])) }}"
                                                style="font-weight: bold">
                                                {{ $building_room->building->name ?? '' }}
                                            </a>
                                        </p>
                                        <p>{{ $building_room['room_number'] }}
                                        </p>
                                        <p>{{ $building_room['area'] }}㎡
                                        </p>
                                        <p>{{ $building_room->contract_price_text() }}
                                        </p>
                                        <p>{{ $building_room->owner->name ?? '' }}
                                        </p>
                                        <p>
                                            <a class="dummy-link"
                                                href="{{ route('admin.owner.edit', \Crypt::encrypt($building_room->owner_id)) }}"
                                                style="font-weight: bold;display: block;width: 100%"
                                                target="_blank">
                                                {{ $building_room->owner->building_rooms->count() ?? '' }}
                                            </a>
                                        </p>
                                        <p>{{ $building_room->owner->home_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $building_room->owner->mobile_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $building_room->owner->address1 ?? '' }}
                                        </p>
                                        <p>{{ $building_room->charge_admin->name ?? '' }}
                                        <p>
                                            {{ $building_room->free_note ?? '' }}
                                        </p>
                                        <p class="reminder_check flex"
                                            csrf_token="{{ csrf_token() }}"
                                            route="{{ route('admin.building_room.reminder_toggle', $building_room->encrypt_id) }}">
                                            <span class="material-icons"
                                                style="color: {{ $building_room->is_reminder ? '#c4ac2e' : 'gray' }}">
                                                {{ $building_room->is_reminder ? 'notifications' : 'notifications_off' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="no-data-text">
                                物件はまだありません
                            </p>
                        @endif
                    </div>
                    <div class="data-grid-header"
                        style="padding: 5px 15px 20px 0;display: flex;justify-content:end;">
                        <div class="building-room-import">
                            <form
                                style="display: flex;align-items: end;margin-left: 30px;"
                                action="{{ route('admin.building_room.import') }}"
                                method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="input-form" style="margin: 0">
                                    <p class="label">物件データアップロード
                                    </p>
                                    <div
                                        style="display: flex;align-items: center;">
                                        <input name="import_file"
                                            type="file"
                                            style="line-height: 40px;"
                                            required>
                                    </div>
                                </div>
                                <button
                                    class="export-btn basic-btn orange active"
                                    style="height: 42px;margin-left: 10px">
                                    <p class="material-icons"
                                        style="color: white;">
                                        file_upload</p>
                                    <p style="color: white;">
                                        アップロード
                                    </p>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
