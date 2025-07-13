<x-managements.container>
    <x-managements.main sideName="物件">
        <div class="data-grid-container management_contents">
            <div class="management_contents_in">
                @include('admin.building_room.list.search')
                @include('admin.building_room.list.contents')
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
