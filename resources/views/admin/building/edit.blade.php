<x-managements.container>
    <x-managements.main sideName="{{ $building->name }}">
        <x-managements.edit-form :data="$building" route="admin.building"
            :head="['部屋情報', '基本情報']">
            @include('admin.building.parts.index')
            @include('admin.building.parts.room')
        </x-managements.edit-form>
    </x-managements.main>

</x-managements.container>
