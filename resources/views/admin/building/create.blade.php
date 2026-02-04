<x-managements.container>
    <x-managements.main sideName="物件">
        <x-managements.create-form route="admin.building" :head="['基本情報']">
            @include('admin.building.parts.index')
        </x-managements.create-form>
    </x-managements.main>
</x-managements.container>
<form id="building-delete-form" style="display: none;"
    action="{{ route('admin.building.destroy', \Crypt::encrypt($building->id)) }}"
    method="POST">
    @csrf
    @method('DELETE')
    <input id="building-delete-password" name="password" type="hidden">
</form>
