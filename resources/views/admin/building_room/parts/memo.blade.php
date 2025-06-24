@include('admin.building_room.parts.memo_create_item')

<p class="title">メモ</p>
<div class="memo-list">
    @foreach ($building_room->building_room_memos_order_by_id_desc as $building_room_memo)
        @include('admin.building_room.parts.memo_item', [
            'building_room_memo' => $building_room_memo,
        ])
    @endforeach
</div>
