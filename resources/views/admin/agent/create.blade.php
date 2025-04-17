<x-managements.container>
    <x-managements.main sideName="代理店">
        <x-managements.create-form route="admin.agent" :head="['基本情報']">
            <div class="management_contents contents" jsToggleName="edit"
                jsToggleValue="0">
                @include('management.agent.upsert')
            </div>
        </x-managements.create-form>
    </x-managements.main>
</x-managements.container>
