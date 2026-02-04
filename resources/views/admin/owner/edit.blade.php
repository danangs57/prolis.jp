<x-managements.container>
    <x-managements.main sideName="{{ $owner->name }}">
        <div class="flex"
            style="align-items: stretch;height: auto;overflow: auto;">
            <div style="flex:1">
                <x-managements.edit-form :data="$owner" route="admin.owner"
                    :head="['所有者情報', '基本情報']">
                    @include('admin.owner.parts.index')
                    @include('admin.owner.parts.building_room')
                </x-managements.edit-form>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
