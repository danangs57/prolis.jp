@php
    $pinIcon = asset(
        $building_room_memo->is_pinned
            ? 'images/icon/pin_on.svg'
            : 'images/icon/pin_off.svg',
    );
@endphp
<div class="memo-item {{ $building_room_memo->is_pinned ? 'is-pinned' : '' }}"
    data-is_pinned="{{ $building_room_memo->is_pinned ? '1' : '0' }}"
    data-memo-id="{{ $building_room_memo->id }}"
    data-building-room-id="{{ $building_room_memo->building_room_id }}"
    csrf_token="{{ csrf_token() }}"
    save_route="{{ route('admin.building_room.memo.save', ['building_room_memo_encrypt_id' => $building_room_memo->encrypt_id]) }}"
    delete_route="{{ route('admin.building_room.memo.delete', ['building_room_memo_encrypt_id' => $building_room_memo->encrypt_id]) }}">
    <button class="memo-pin-btn" type="button" aria-label="対応記録のピン留め切替"
        route="{{ route('admin.building_room.memo.pin_toggle', ['building_room_memo_encrypt_id' => $building_room_memo->encrypt_id]) }}">
        <img src="{{ $pinIcon }}" alt="ピンアイコン">
    </button>
    <div class="memo-item-in">
        <div class="flex" style="margin-bottom: 0px">
            <div style="box-sizing: border-box;width:120px">
                <x-managements.form.select name="_status_type_id"
                    value="{{ $building_room_memo->status_type_id ?? '' }}"
                    selectType="enum" label="ステータス" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
            </div>
            <div style="box-sizing: border-box;width:110px;padding-right:0px">
                <x-managements.form.select name="_phone_support_human_type_id"
                    value="{{ $building_room_memo->phone_support_human_type_id ?? '' }}"
                    selectType="enum" label="電話対応者" :choices="\App\Enums\PhoneSupportHumanEnum::cases()" />
            </div>
        </div>
        <textarea class="memo_textarea" name="_memo_content" style=""
            label="メモ" placeholder="メモを入力">{{ $building_room_memo->memo_content ?? '' }}</textarea>
    </div>
    <div class="flex">
        <p class="flex">
            <span class="material-icons"
                style="margin-bottom: 0px;font-size: 16px;color:gray;margin-top: 1px">
                access_time
            </span>
            {{ $building_room_memo->created_at->format('y-m-d H:i') }}
        </p>
        <p style="margin-left: auto">
            {{ $building_room_memo->admin->name }}
        </p>
        @if ($building_room_memo->admin_id == Auth::guard('admin')->user()->id)
            <p class="memo_delete_btn" style="margin-left: 5px">
                <span class="material-icons"
                    style="margin-bottom: 0px;">delete</span>
            </p>
        @endif
    </div>
</div>
