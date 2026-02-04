<div class="data-grid-container">
    <div class="block-main data-grid building-room-data-grid"
        data-latest-memo-route="{{ route('admin.building_room.memo.latest_list') }}"
        data-latest-memo-csrf="{{ csrf_token() }}">
        @include('admin.common.building_room_list', [
            'is_sort' => false,
        ])
        <div class="data-grid-header" style="padding: 5px 15px 20px 0;display: flex;justify-content:end;">
        </div>
    </div>
</div>
