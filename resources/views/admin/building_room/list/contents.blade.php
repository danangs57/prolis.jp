<div class="block-main data-grid building-room-data-grid">
    <div class="head" style="padding-top: 15px;">
        <p class="order-btn" style="width: 150px;flex:none"
            jsOrderName="building_id">物件名</p>
        <p class="order-btn" style="width: 70px;flex:none"
            jsOrderName="room_number">号室</p>
        <p class="order-btn" style="width: 70px;flex:none" jsOrderName="area">㎡
        </p>
        <p class="order-btn" style="width: 150px;flex:none"
            jsOrderName="owner_id">所有者名</p>
        <p style="width: 130px;flex:none">自宅番号</p>
        <p style="width: 130px;flex:none">携帯番号</p>
        <p style="flex:1">住所</p>
        <p style="width: 150px;flex:none"class="order-btn"
            jsOrderName="status_type_id">
            ステータス
        </p>
        <p style="width: 50px;flex:none"></p>
    </div>
    <div class="head">
        <p style="width: 70px;flex:none">バルク</p>
        <p style="flex:1">フリーメモ</p>
        <p style="width: 150px;flex:none">担当者</p>
        <p style="width: 250px;flex:none">メモ</p>
    </div>
    <div class="contents">
        @if ($building_rooms->count() > 0)
            @foreach ($building_rooms as $building_room)
                <div
                    class="line building-room-line {{ $building_room->is_reminder ? 'reminder' : '' }} {{ $building_room->status_type_id ? \App\Enums\BuildingRoomStatusEnum::from($building_room->status_type_id)->bg_class() : '' }}">
                    <div>
                        <p style="width: 150px;flex:none">
                            <a class="dummy-link"
                                href="{{ route('admin.building_room.edit', \Crypt::encrypt($building_room['id'])) }}"
                                style="font-weight: bold">
                                {{ $building_room->building->name ?? '' }}
                            </a>
                        </p>
                        <p style="width: 70px;flex:none">
                            {{ $building_room['room_number'] }}
                        </p>
                        <p style="width: 70px;flex:none">
                            {{ $building_room['area'] }}㎡
                        </p>
                        <p style="width: 150px;flex:none">
                            {{ $building_room->owner->name ?? '' }}
                        </p>
                        <p style="width: 130px;flex:none">
                            {{ $building_room->owner->home_phone_number ?? '' }}
                        </p>
                        <p style="width: 130px;flex:none">
                            {{ $building_room->owner->mobile_phone_number ?? '' }}
                        </p>
                        <p style="flex:1">
                            {{ $building_room->owner->address1 ?? '' }}
                        </p>
                        <p style="width: 150px;flex:none">
                            <select class="list_status_change"
                                name="status_type_id" style="height: 25px;"
                                csrf_token="{{ csrf_token() }}"
                                route="{{ route('admin.building_room.status_change', $building_room->encrypt_id) }}">
                                <option value="">
                                    ステータス選択
                                </option>
                                @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                                    <option value="{{ $status->value }}"
                                        {{ $building_room->status_type_id == $status->value ? 'selected' : '' }}>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </p>
                        <p class="reminder_check flex"
                            style="width: 50px;flex:none"
                            csrf_token="{{ csrf_token() }}"
                            route="{{ route('admin.building_room.reminder_toggle', $building_room->encrypt_id) }}">
                            <span class="material-icons"
                                style="color: {{ $building_room->is_reminder ? '#c4ac2e' : 'gray' }}">
                                {{ $building_room->is_reminder ? 'notifications' : 'notifications_off' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p style="width: 70px;flex:none">
                            <a class="dummy-link"
                                href="{{ route('admin.owner.edit', \Crypt::encrypt($building_room->owner_id)) }}"
                                style="font-weight: bold;display: block;width: 100%"
                                target="_blank">
                                {{ $building_room->owner->building_rooms->count() . '件' ?? '' }}
                            </a>
                        </p>
                        <p style="flex:1">
                            {{ $building_room->free_note ?? '' }}
                        </p>
                        <p style="width: 150px;flex:none">
                            {{ $building_room->charge_admin->name ?? '' }}
                        </p>
                        <p
                            style="width: 250px;flex:none;display: flex;justify-content: center;align-items: center;">
                            <input name="memo" type="text"
                                style="width: 100%;line-height:25px">
                            <button
                                class="basic-btn active list_memo_create_btn"
                                type="button"
                                style="margin:0px;padding:0px;width: 100px;height: 25px;line-height: 25px;"
                                csrf_token="{{ csrf_token() }}"
                                route="{{ route('admin.building_room.list_memo_create', $building_room->encrypt_id) }}">メモ作成</button>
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
    </div>
</div>
