<div class="memo-item" csrf_token="{{ csrf_token() }}"
    data-building-room-id="{{ $building_room->id }}"
    create_route="{{ route('admin.building_room.memo.create', ['building_room_encrypt_id' => $building_room->encrypt_id]) }}">
    <button class="basic-btn active memo_create_btn" type="button"
        style="width:100%;margin-bottom: 20px">
        記録する
    </button>
</div>
