<x-managements.container>
    <x-managements.main sideName="物件">
        <x-managements.create-form route="admin.building_room" :head="['基本情報']">
            @include('admin.building_room.parts.index')
        </x-managements.create-form>
    </x-managements.main>
</x-managements.container>
