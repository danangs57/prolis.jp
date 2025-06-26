<x-managements.container>
    <x-managements.main
        sideName="{{ $building_room->building->name . '_' . $building_room->room_number }}">
        <div class="flex"
            style="align-items: stretch;height: auto;overflow: auto;">
            <div class="left-container" style="margin-right: 10px;">
                @include('admin.building_room.parts.building')
            </div>
            <div style="flex:1">
                <x-managements.edit-form :data="$building_room"
                    route="admin.building_room" :head="['基本情報']">
                    @include('admin.building_room.parts.index')
                </x-managements.edit-form>
            </div>
            <div class="right-container">
                @include('admin.building_room.parts.memo')
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
