<div class="management_contents not_auto_resize {{ $building_room->status_type_id ?? false ? \App\Enums\BuildingRoomStatusEnum::from($building_room->status_type_id)->bg_class() : '' }} contents"
    style="position: relative;max-height: calc(100vh - 165px);padding:0px"
    jsToggleName="edit" jsToggleValue="0">
    <div class="building-room-line-under building-room-sticky"
        style="position:sticky;top:0;background-color:white;z-index:2;padding:10px;">
        <div class="flex-2">
            <x-managements.form.select name="_status_type_id"
                value="{{ $building_room->status_type_id ?? '' }}"
                selectType="enum" label="ステータス" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
            <button class="basic-btn active building_room_status_change"
                type="button" style="margin-top: 22px;"
                route="{{ route('admin.building_room.status_change', \Crypt::encrypt($building_room['id'])) }}"
                csrf_token="{{ csrf_token() }}">
                ステータス反映
            </button>
        </div>
        <p>※更新では反映されません</p>
    </div>
    <div class="second-container" style="padding:10px;margin:10px 0px">
        <div class="flex-4">
            <x-managements.form.select name="building_id" readonly disabled
                label="物件" :choices="\App\Services\BuildingService::get_all_data(
                    null,
                    false,
                )" />
            <x-managements.form.select name="charge_admin_id" label="担当者"
                :choices="\App\Services\AdminService::get_all_data(
                    null,
                    false,
                )" />
        </div>
        <div class="flex-4">
            <x-managements.form.input name="room_number" label="号室"
                required />
            <x-managements.form.input name="area" type="text"
                label="㎡" />
            <x-managements.form.input name="contract_price" type="number"
                label="成約価格" />
        </div>
    </div>
    <div class="second-container" style="padding:10px;margin:10px 0px">
        @php
            $owners = [];
            if ($building_room->owner) {
                $owners[] = $building_room->owner;
            }
            foreach ($building_room->owners as $building_room_owner) {
                if (
                    $building_room->owner_id ==
                        $building_room_owner->owner_id ||
                    !$building_room_owner->owner
                ) {
                    continue;
                }

                $owners[] = $building_room_owner->owner;
            }
            $currentOwnerIds = collect($owners)
                ->filter()
                ->pluck('id')
                ->filter();
            $pastOwners = $building_room->pastOwners
                ? $building_room->pastOwners
                    ->filter(function ($relation) use ($currentOwnerIds) {
                        return $relation->owner &&
                            !$currentOwnerIds->contains($relation->owner_id);
                    })
                    ->sortByDesc(function ($relation) {
                        return $relation->updated_at ?? $relation->created_at;
                    })
                    ->unique('owner_id')
                : collect();
        @endphp
        @foreach ($owners as $key => $owner)
            <div style="margin-bottom: 20px">
                <div class="title">
                    {{ $key ? '共有者情報' : '所有者情報' }}
                    @if ($owner->id)
                        <a class="dummy-link"
                            href="{{ route('admin.owner.edit', \Crypt::encrypt($owner->id)) }}"
                            target="_blank">
                            ({{ $key ? '共有名義情報' : '所有者情報' }}を確認)
                        </a>
                    @endif
                </div>
                @php
                    $selectOwners = \App\Services\OwnerService::get_all_data_for_select(
                        $owner->id,
                    );
                @endphp

                @if (!$key)
                    <x-managements.form.select name="owner_id"
                        value="{{ $owner->id ?? '' }}" isNullOptionAdd=0
                        label="所有者名" :choices="$selectOwners" />
                @else
                    <div class="flex-2">
                        <x-managements.form.select name="owner_id"
                            value="{{ $owner->id ?? '' }}" disabled
                            label="所有者名" :choices="$selectOwners" />
                        <a class="basic-btn active"
                            href="{{ route('admin.building_room.owner_change', [
                                'building_room_encrypt_id' => $building_room->encrypt_id,
                                'owner_encrypt_id' => \Crypt::encrypt($owner->id),
                            ]) }}"
                            style="margin-top:20px">
                            所有者に変更
                        </a>
                    </div>
                @endif
                <div class="flex-4" style="margin-top: 20px">
                    <x-managements.form.input name="owner[postal_code]"
                        value="{{ $owner->postal_code ?? '' }}" disabled
                        label="所有者住所（郵便番号）" />
                    <x-managements.form.select name="owner[prefecture_type_id]"
                        value="{{ $owner->prefecture_type_id ?? '' }}" disabled
                        readonly selectType="enum" label="所有者住所（都道府県）"
                        :choices="\App\Enums\PrefTypeEnum::cases()" />
                    <x-managements.form.input name="owner[address1]"
                        value="{{ $owner->address1 ?? '' }}" readonly disabled
                        label="所有者住所（住所1）" />
                    <x-managements.form.input name="owner[address2]"
                        value="{{ $owner->address2 ?? '' }}" readonly disabled
                        label="所有者住所（住所2）" />
                </div>
                <div class="flex-4">
                    <x-managements.form.input name="owner[home_phone_number]"
                        value="{{ $owner->home_phone_number ?? '' }}" disabled
                        readonly label="所有者自宅番号" />
                    <x-managements.form.input name="owner[mobile_phone_number]"
                        value="{{ $owner->mobile_phone_number ?? '' }}"
                        disabled readonly label="所有者携帯番号" />
                    <x-managements.form.input name="owner[employer_name]"
                        value="{{ $owner->employer_name ?? '' }}" disabled
                        readonly label="所有者勤務先名・所属先" />
                    <x-managements.form.input
                        name="owner[employer_phone_number]"
                        value="{{ $owner->employer_phone_number ?? '' }}"
                        disabled readonly label="所有者勤務先番号" />
                </div>
                <x-managements.form.textarea name="owner[employer_memo]"
                    value="{{ $owner->employer_memo ?? '' }}" disabled readonly
                    label="勤務先メモ" />
            </div>
        @endforeach
        @if ($pastOwners->isNotEmpty())
            <div style="margin-top: 10px;">
                <div class="title">
                    過去の所有者一覧
                </div>
                <ul style="list-style: disc;">
                    @foreach ($pastOwners as $history)
                        <li style="margin-bottom: 6px;">
                            @if ($history->owner?->id)
                                <a class="dummy-link"
                                    href="{{ route('admin.owner.edit', \Crypt::encrypt($history->owner->id)) }}"
                                    target="_blank">
                                    {{ $history->owner->name }}
                                </a>
                            @else
                                <span>{{ $history->owner->name ?? '不明' }}</span>
                            @endif
                            <span
                                style="margin-left: 6px;font-size: 12px;color:#555;">
                                ({{ optional($history->updated_at ?? $history->created_at)->format('Y/m/d') }}
                                過去化)
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @php
        $building_room_reminder =
            $building_room->building_room_reminder_not_completed_order_by_reminder_at;
    @endphp
    <p class="reminder_check flex"
        style="position: absolute;top: 20px;right: 10px;z-index: 101;"
        csrf_token="{{ csrf_token() }}"
        route="{{ route('admin.building_room.reminder.show', $building_room->encrypt_id) }}">
        <span class="material-icons"
            style="color: {{ $building_room_reminder ? '#c4ac2e' : 'gray' }}">
            {{ $building_room_reminder ? 'notifications' : 'notifications_off' }}
        </span>
    </p>
</div>
