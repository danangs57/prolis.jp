<x-managements.container>
    <x-managements.main sideName="スタッフ">
        <x-managements.create-form route="admin.admin" :head="['基本情報']">
            @include('admin.admin.parts.index')
        </x-managements.create-form>
    </x-managements.main>
</x-managements.container>
