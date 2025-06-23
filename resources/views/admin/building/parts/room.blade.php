<div class="management_contents contents" jsToggleName="edit" jsToggleValue="1">
    @foreach ($building->building_rooms as $building_room)
        <a class="flex"
            href="{{ route('admin.building_room.edit', \Crypt::encrypt($building_room->id)) }}">
            <p>{{ $building_room->room_number }}</p>
        </a>
    @endforeach
</div>
