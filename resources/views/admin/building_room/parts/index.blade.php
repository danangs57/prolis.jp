<div class="management_contents not_auto_resize {{ $building_room->status_type_id ?? false ? \App\Enums\BuildingRoomStatusEnum::from($building_room->status_type_id)->bg_class() : '' }} contents"
    style="position: relative;max-height: calc(100vh - 165px);"
    jsToggleName="edit" jsToggleValue="0">
    <div class="flex-4">
        <x-managements.form.select name="_status_type_id"
            value="{{ $building_room->status_type_id ?? '' }}" selectType="enum"
            label="ステータス（更新では反映されません）" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
        <button class="basic-btn active building_room_status_change"
            type="button"
            route="{{ route('admin.building_room.status_change', \Crypt::encrypt($building_room['id'])) }}"
            csrf_token="{{ csrf_token() }}">
            ステータス反映
        </button>
    </div>
    <div class="second-container">
        <div class="title">部屋情報</div>
        <div class="flex-4">
            <x-managements.form.select name="building_id" label="物件"
                :choices="\App\Services\BuildingService::get_all_data()" />
            <x-managements.form.select name="charge_admin_id" label="担当者"
                :choices="\App\Services\AdminService::get_all_data(
                    null,
                    false,
                )" />
        </div>
        <div class="flex-4">
            <x-managements.form.input name="room_number" label="号室"
                required />
            <x-managements.form.input name="area" type="number"
                label="㎡" />
            <x-managements.form.input name="co_owner_name" label="共有名義者" />
            <x-managements.form.input name="contract_price" type="number"
                label="成約価格" />
        </div>
        <x-managements.form.textarea name="free_note" label="フリーメモ欄" />
    </div>
    <div class="second-container">
        <div class="title">所有者情報
            @if ($building_room->owner_id)
                <a class="dummy-link"
                    href="{{ route('admin.owner.edit', \Crypt::encrypt($building_room->owner_id)) }}"
                    target="_blank">
                    (所有者情報を確認)
                </a>
            @endif
        </div>
        <x-managements.form.select name="owner_id"
            value="{{ $building_room->owner_id ?? '' }}" label="所有者名"
            :choices="\App\Services\OwnerService::get_all_data(null, false)" />
        <div class="flex-4" style="margin-top: 20px">
            <x-managements.form.input name="owner[postal_code]"
                value="{{ $building_room->owner->postal_code ?? '' }}" disabled
                label="所有者住所（郵便番号）" />
            <x-managements.form.select name="owner[prefecture_type_id]"
                value="{{ $building_room->owner->prefecture_type_id ?? '' }}"
                disabled readonly selectType="enum" label="所有者住所（都道府県）"
                :choices="\App\Enums\PrefTypeEnum::cases()" />
            <x-managements.form.input name="owner[address1]"
                value="{{ $building_room->owner->address1 ?? '' }}" readonly
                disabled label="所有者住所（住所1）" />
            <x-managements.form.input name="owner[address2]"
                value="{{ $building_room->owner->address2 ?? '' }}" readonly
                disabled label="所有者住所（住所2）" />
        </div>
        <div class="flex-4">
            <x-managements.form.input name="owner[home_phone_number]"
                value="{{ $building_room->owner->home_phone_number ?? '' }}"
                disabled readonly label="所有者自宅番号" />
            <x-managements.form.input name="owner[mobile_phone_number]"
                value="{{ $building_room->owner->mobile_phone_number ?? '' }}"
                disabled readonly label="所有者携帯番号" />
            <x-managements.form.input name="owner[employer_name]"
                value="{{ $building_room->owner->employer_name ?? '' }}"
                disabled readonly label="所有者勤務先名・所属先" />
            <x-managements.form.input name="owner[employer_phone_number]"
                value="{{ $building_room->owner->employer_phone_number ?? '' }}"
                disabled readonly label="所有者勤務先番号" />
        </div>
        <x-managements.form.textarea name="owner[employer_memo]"
            value="{{ $building_room->owner->employer_memo ?? '' }}" disabled
            readonly label="勤務先メモ" />
    </div>
    <p class="reminder_check flex"
        style="position: absolute;top: 20px;right: 10px;"
        csrf_token="{{ csrf_token() }}"
        route="{{ route('admin.building_room.reminder_toggle', $building_room->encrypt_id) }}">
        <span class="material-icons"
            style="color: {{ $building_room->is_reminder ? '#c4ac2e' : 'gray' }}">
            {{ $building_room->is_reminder ? 'notifications' : 'notifications_off' }}
        </span>
    </p>
</div>
