<div class="management_contents contents" style="overflow:hidden"
    jsToggleName="edit" jsToggleValue="1">
    <div class="data-grid-container management_contents" style="box-shadow:none">
        <div class="management_contents_in">
            <div class="block-main data-grid building-room-data-grid">
                <div class="head">
                    <p jsOrderName="status_type_id">
                        ステータス
                    </p>
                    <p jsOrderName="building_id">物件名</p>
                    <p jsOrderName="room_number">号室</p>
                    <p jsOrderName="area">㎡</p>
                    <p jsOrderName="contract_price">成約金額
                    </p>
                    <p jsOrderName="owner_id">所有者名</p>
                    <p>バルク</p>
                    <p>自宅番号</p>
                    <p>携帯番号</p>
                    <p>住所</p>
                    <p>担当者</p>
                    <p>フリーメモ</p>
                </div>
                <div class="contents">
                    @if ($building->building_rooms->count() > 0)
                        @foreach ($building->building_rooms as $building_room)
                            <div class="line">
                                <div
                                    onclick="location.href='{{ route('admin.building_room.edit', \Crypt::encrypt($building_room['id'])) }}'">
                                    <p>{{ $building_room->status_type_label }}
                                    </p>
                                    <p>{{ $building_room->building->name ?? '' }}
                                    </p>
                                    <p>{{ $building_room['room_number'] }}
                                    </p>
                                    <p>{{ $building_room['area'] }}㎡
                                    </p>
                                    <p>{{ $building_room->contract_price_text() }}
                                    </p>
                                    <p>{{ $building_room->owner->name ?? '' }}
                                    </p>
                                    <p>{{ $building_room->owner->building_rooms->count() ?? '' }}
                                    </p>
                                    <p>{{ $building_room->owner->home_phone_number ?? '' }}
                                    </p>
                                    <p>{{ $building_room->owner->mobile_phone_number ?? '' }}
                                    </p>
                                    <p>{{ $building_room->owner->address1 ?? '' }}
                                    </p>
                                    <p>{{ $building_room->charge_admin->name ?? '' }}
                                    </p>
                                    <p>
                                        {{ $building_room->free_note ?? '' }}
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
            </div>
        </div>
    </div>
</div>
