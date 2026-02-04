<x-managements.container>
    @php
        // リマインドページかどうか判定
        $hasReminderSearch =
            request()->routeIs('admin.building_room.*') &&
            request()->input('etc_searches.is_reminder') == 1;
    @endphp

    <x-managements.main
        sideSubName="{{ $hasReminderSearch ? 'リマインド / 物件' : '物件一覧' }}">
        <div class="data-grid-container management_contents sp_container">
            <div class="management_contents_in">
                @include('admin.building_room.list.search')
                @include('admin.building_room.list.contents')
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
