<x-managements.container>
    <x-managements.main
        sideName="{{ $building_room->building->name . '_' . $building_room->room_number }}">
        <div class="flex"
            style="height: auto;overflow: auto;flex: 1;align-items: start;">
            <div
                style="display: flex;width:calc(100% - 300px);align-items: stretch;margin-bottom:0px">
                <div class="left-container"
                    style="margin-right: 10px;height: auto;">
                    @include('admin.building_room.parts.building')
                </div>
                <div style="flex:1;box-sizing: border-box;">
                    <x-managements.edit-form :data="$building_room"
                        route="admin.building_room" :head="['基本情報']">
                        @include('admin.building_room.parts.index')
                    </x-managements.edit-form>
                </div>
            </div>
            <div class="right-container"
                style="height: calc(100% - 30px);margin-bottom:30px">
                @include('admin.building_room.parts.memo')
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
