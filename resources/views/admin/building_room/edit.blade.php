<x-managements.container>

    <x-managements.main
        sideSubName="所有者一覧/{{ $building_room->building->name . '_' . $building_room->room_number }}">
        <div class="pc_div_flex sp_container building-room-edit-container flex"
            data-reminder-exclude-building-room-id="{{ $building_room->id }}"
            style="height: auto;overflow: auto;flex: 1;align-items: start;">
            <div class="building-room-left-container">
                <div class="left-container">
                    @include('admin.building_room.parts.building')
                </div>
                <div style="flex:1;box-sizing: border-box;">
                    <x-managements.edit-form :data="$building_room" isMargin="false"
                        route="admin.building_room" :head="['基本情報']">
                        @include('admin.building_room.parts.index')
                    </x-managements.edit-form>
                </div>
            </div>
            <div class="right-container building-room-right-container"
                style="">
                @include('admin.building_room.parts.memo')
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
