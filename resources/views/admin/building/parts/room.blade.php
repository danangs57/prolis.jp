<div class="management_contents contents"
    style="overflow:hidden;margin-top:0px;padding-right:0px;" jsToggleName="edit"
    jsToggleValue="0">
    <div class="data-grid-container management_contents"
        style="box-shadow:none;margin-top:0px;">
        <div class="management_contents_in">
            <div class="data-grid-container">
                <div class="block-main data-grid building-room-data-grid"
                    data-latest-memo-route="{{ route('admin.building_room.memo.latest_list') }}"
                    data-latest-memo-csrf="{{ csrf_token() }}">
                    @include('admin.common.building_room_list', [
                        'building_rooms' => $building->building_rooms,
                        'is_room_name' => false,
                        'is_sort' => false,
                    ])
                </div>
            </div>
        </div>
    </div>
</div>
