@php
    $building_room_reminder =
        $building_room->building_room_reminder_not_completed_order_by_reminder_at;
    $latest_memo = $building_room->latest_display_memo;
    $owner = $building_room->owner;
    $ownerRoomCount = $owner?->building_rooms?->count();
    $relatedRoomCount = max(($ownerRoomCount ?? 0) - 1, 0);
    $ownerPrefLabel = null;
    if ($owner?->prefecture_type_id) {
        try {
            $ownerPrefLabel = \App\Enums\PrefTypeEnum::from(
                $owner->prefecture_type_id,
            )->label();
        } catch (\Throwable $th) {
            $ownerPrefLabel = null;
        }
    }
    $ownerAddressText = trim(
        ($ownerPrefLabel ?? '') . ($owner?->address1 ?? ''),
    );
    $ownerEditUrl = $building_room->owner_id
        ? route('admin.owner.edit', \Crypt::encrypt($building_room->owner_id))
        : null;
@endphp
<div class="building-room-list-data-grid line building-room-line {{ $building_room_reminder ? 'reminder' : '' }} {{ $building_room->status_type_id ? \App\Enums\BuildingRoomStatusEnum::from($building_room->status_type_id)->bg_class() : '' }}"
    data-building-room-id="{{ $building_room->id }}" style="position: relative">
    <div style="border-bottom: 2px dotted #e4e4e4;">
        @if ($is_room_name ?? true)
            <p style="width: 250px;flex:none">
                @if (
                    $now_building_name != $building_room->building->name ||
                        ($is_owner_list ?? false))
                    {{ $building_room->building->name ?? '' }}
                    @php
                        $now_building_name = $building_room->building->name;
                    @endphp
                @endif
            </p>
        @endif
        <p style="width: 70px;flex:none">
            <a class="dummy-link"
                href="{{ route('admin.building_room.edit', \Crypt::encrypt($building_room['id'])) }}"
                style="font-weight: bold;font-size: 16px;">
                {{ $building_room['room_number'] }}
            </a>
        </p>
        <p style="width: 70px;flex:none;font-size:14px;">
            {{ $building_room['area'] }}㎡
        </p>
        <p style="width: 180px;flex:none;font-size: 14px;">
            {{ $owner?->name }}
        </p>
        <p style="width: 70px;flex:none">
            @if ($relatedRoomCount > 0 && $ownerEditUrl)
                <a href="{{ $ownerEditUrl }}"
                    style="font-weight: bold;display: block;width: 100%;font-size: 12px;color:unset;"
                    target="_blank">
                    <span
                        style="border: 1px solid;padding: 4px;border-radius: 4px;">
                        {{ $relatedRoomCount }}件
                    </span>
                </a>
            @elseif ($relatedRoomCount > 0)
                <span
                    style="font-weight: bold;display: block;width: 100%;font-size: 12px;color:unset;">
                    <span
                        style="border: 1px solid;padding: 4px;border-radius: 4px;">
                        {{ $relatedRoomCount }}件
                    </span>
                </span>
            @elseif ($relatedRoomCount === 0 && !is_null($ownerRoomCount))
                <span
                    style="font-weight: bold;display: block;width: 100%;font-size: 12px;color:unset;">
                    0件
                </span>
            @else
                <span
                    style="font-weight: bold;display: block;width: 100%;font-size: 12px;color:unset;">
                    -
                </span>
            @endif
        </p>
        <p style="width: 110px;flex:none;font-size:14px;">
            {{ $owner?->home_phone_number }}
        </p>
        <p style="width: 120px;flex:none;font-size:14px;">
            {{ $owner?->mobile_phone_number }}
        </p>
        <p style="width: 110px;flex:none;font-size:14px;">
            {{ $owner?->employer_phone_number }}
        </p>
        <p style="width: 190px;flex:none">
            {{ $owner?->employer_name }}
        </p>
        <p style="flex:1">
            {{ $ownerAddressText }}
        </p>
        <p style="width: 150px;flex:none">
            <select class="list_status_change" name="status_type_id"
                style="height: 25px;line-height: 25px;"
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
            data-building_room_id="{{ $building_room->id }}"
            style="width: 50px;flex:none" csrf_token="{{ csrf_token() }}"
            route="{{ route('admin.building_room.reminder.show', $building_room->encrypt_id) }}">
            <span class="material-icons"
                style="color: {{ $building_room_reminder ? '#c4ac2e' : 'gray' }}">
                {{ $building_room_reminder ? 'notifications' : 'notifications_off' }}
            </span>
        </p>
        <p style="width: 150px;flex:none"></p>
    </div>
    <div class="building-room-line-under" style="height: 32px;">
        @if ($is_room_name ?? true)
            <p style="width: 250px;flex:none"></p>
        @endif
        <p style="width: 140px;flex: none;"></p>
        @php
            $latestMemos = $building_room->latest_display_memos ?? collect();
            if ($latestMemos->isEmpty() && isset($latest_memo)) {
                $latestMemos = collect([$latest_memo]);
            }
            $latestMemoIdsAttr = $latestMemos
                ->pluck('id')
                ->filter()
                ->implode(',');
        @endphp
        <p class="building-room-latest-memo"
            data-latest-memo-ids="{{ $latestMemoIdsAttr }}" style="flex:1">
            <span class="latest-memo-content">
                @include(
                    'admin.common.parts.building_room_latest_memo',
                    [
                        'building_room' => $building_room,
                        'latest_memos' => $latestMemos,
                    ]
                )
            </span>
        </p>
        <p style="width: 200px;flex:none">
            {{ $building_room->charge_admin->name ?? '' }}
        </p>
        <p style="width: 150px;flex:none"></p>
    </div>

    @include('admin.common.parts.building_room_next_reminder', [
        'building_room' => $building_room,
    ])
    <p
        style="position: absolute;top: 6px;right: 14px;width: 20px;height: 60px;display: flex;justify-content: center;align-items: center;">
        <button class="basic-btn active memo-panel-open-btn"
            data-memo-url="{{ route('admin.building_room.list_memo_create', $building_room->encrypt_id) }}"
            type="button"
            style="height:auto;line-height: 110%;padding-top:2px;padding-bottom:2px;">
            対応記録
        </button>
    </p>
</div>
