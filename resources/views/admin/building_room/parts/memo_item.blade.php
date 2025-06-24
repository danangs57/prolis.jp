<div class="memo-item" csrf_token="{{ csrf_token() }}"
    save_route="{{ route('admin.building_room.memo.save', ['building_room_memo_encrypt_id' => $building_room_memo->encrypt_id]) }}"
    delete_route="{{ route('admin.building_room.memo.delete', ['building_room_memo_encrypt_id' => $building_room_memo->encrypt_id]) }}">
    <div class="flex" style="margin-bottom: -10px">
        <div style="box-sizing: border-box;width:130px">
            <x-managements.form.select name="_status_type_id"
                value="{{ $building_room_memo->status_type_id ?? '' }}"
                selectType="enum" label="ステータス" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
        </div>
        <div style="box-sizing: border-box;width:130px;padding-right:0px">
            <x-managements.form.select name="_phone_support_human_type_id"
                value="{{ $building_room_memo->phone_support_human_type_id ?? '' }}"
                selectType="enum" label="電話対応者" :choices="\App\Enums\PhoneSupportHumanEnum::cases()" />
        </div>
    </div>
    <x-managements.form.textarea name="_memo_content"
        value="{{ $building_room_memo->memo_content ?? '' }}" label="メモ" />
    <div class="flex">
        <p>
            {{ $building_room_memo->admin->name }}
        </p>
        <p style="margin-left: auto">
            {{ $building_room_memo->created_at->format('y-m-d H:i') }}
        </p>
        <p class="memo_save_btn">
            <span class="material-icons" style="margin-bottom: 0px;">save</span>
        </p>
        <p class="memo_delete_btn" style="margin-left: 5px">
            <span class="material-icons"
                style="margin-bottom: 0px;">delete</span>
        </p>
    </div>
</div>
