<x-managements.container>
    <x-managements.main sideSubName="物件一覧/{{ $building->name }}">
        @php
            $firstClickKey = request()->get('is_upsert') ? 1 : 0;
        @endphp
        <x-managements.edit-form :data="$building" route="admin.building"
            :firstClickKey="$firstClickKey" :head="['所有者一覧', $building->name . 'の詳細']">
            @include('admin.building.parts.index')
            @include('admin.building.parts.room')
        </x-managements.edit-form>
    </x-managements.main>
</x-managements.container>
<form id="building-delete-form" style="display: none;"
    action="{{ route('admin.building.destroy', \Crypt::encrypt($building->id)) }}"
    method="POST">
    @csrf
    @method('DELETE')
    <input id="building-delete-password" name="password" type="hidden">
</form>
