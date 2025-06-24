<div class="memo-item" csrf_token="{{ csrf_token() }}"
    create_route="{{ route('admin.building_room.memo.create', ['building_room_encrypt_id' => $building_room->encrypt_id]) }}">
    <div class="flex" style="margin-bottom: -10px">
        <div style="box-sizing: border-box;width:130px">
            <x-managements.form.select name="_status_type_id" selectType="enum"
                label="ステータス" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
        </div>
        <div style="box-sizing: border-box;width:130px;padding-right:0px">
            <x-managements.form.select name="_phone_support_human_type_id"
                selectType="enum" label="電話対応者" :choices="\App\Enums\PhoneSupportHumanEnum::cases()" />
        </div>
    </div>
    <x-managements.form.textarea name="_memo_content" label="メモ" />
    <button class="basic-btn active memo_create_btn" type="button"
        style="width:100%;margin-bottom: 20px">
        メモ作成
    </button>
</div>
