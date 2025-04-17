<x-managements.container>
    <x-managements.main sideName="{{ $agent['name'] }}">
        <x-managements.edit-form :data="$agent" route="admin.agent"
            :head="['基本情報']">
            <div class="management_contents contents" jsToggleName="edit"
                jsToggleValue="0">
                @include('management.agent.upsert')
            </div>
        </x-managements.edit-form>
    </x-managements.main>
</x-managements.container>
