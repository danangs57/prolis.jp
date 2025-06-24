<x-managements.container>
    <x-managements.main sideName="所有者">
        <x-managements.create-form route="admin.owner" :head="['基本情報']">
            @include('admin.owner.parts.index')
        </x-managements.create-form>
    </x-managements.main>
</x-managements.container>
