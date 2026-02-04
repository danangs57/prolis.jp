<x-managements.container :hideReminder="true">
    <div class="right-container" style="width: 100%;height: 100%;">
        <div class="memo-container"
            style="padding-bottom: 20px;box-sizing: border-box;position: relative;">
            <div class="memo-header" style="height:auto">
                <p
                    style="background-color: black;color: white;padding: 5px;border-radius: 5px;text-align: center;font-weight: bold;margin-bottom: 10px;">
                    {{ $building_room->building->name }}
                    {{ $building_room->room_number }}</p>
                <p class="title">対応記録</p>
                @include('admin.building_room.parts.memo_create_item')
            </div>
            <div class="memo-list">
                @foreach ($building_room->building_room_memos_order_by_id_desc as $building_room_memo)
                    @include(
                        'admin.building_room.parts.memo_item',
                        [
                            'building_room_memo' => $building_room_memo,
                        ]
                    )
                @endforeach
            </div>
        </div>
    </div>
</x-managements.container>
