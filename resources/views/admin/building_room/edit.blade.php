<x-managements.container>
    <x-managements.main
        sideName="{{ $building_room->building->name . '_' . $building_room->room_number }}">
        <x-managements.edit-form :data="$building_room" route="admin.building_room"
            :head="['基本情報']">
            @include('admin.building_room.parts.index')
        </x-managements.edit-form>
    </x-managements.main>
</x-managements.container>
