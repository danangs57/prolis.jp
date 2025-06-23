<x-managements.container>
    <x-managements.main sideName="物件">
        <x-managements.create-form route="admin.building" :head="['基本情報']">
            @include('admin.building.parts.index')
        </x-managements.create-form>
    </x-managements.main>
</x-managements.container>
