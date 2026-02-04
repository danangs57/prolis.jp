@php
    $showLoginHistory = $isManager ?? false;
    $heads = ['基本情報'];
    if ($showLoginHistory) {
        $heads[] = 'ログイン履歴';
    }
@endphp
<x-managements.container>
    <x-managements.main sideName="{{ $admin->name }}">
        <div class="flex"
            style="align-items: stretch;height: auto;overflow: auto;">
            <div style="flex:1">
                <x-managements.edit-form :data="$admin" route="admin.admin"
                    :head="$heads">
                    @include('admin.admin.parts.index')
                    @if ($showLoginHistory)
                        @include('admin.admin.parts.login_history', [
                            'loginLogs' => $loginLogs,
                        ])
                    @endif
                </x-managements.edit-form>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
