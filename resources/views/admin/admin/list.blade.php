@php
    $staffSearches = $staffParam['searches'] ?? [];
    $staffSort = $staffParam['sort'] ?? [];
    $logSearches = $logInput['searches'] ?? [];
    $inactiveTimeoutMinutes = config('const.util.ADMIN.INACTIVITY_TIMEOUT_MINUTES', 60);
    $logReason = $logSearches['logout_reason'] ?? '';
    $logDateFrom = $logSearches['login_date_from'] ?? '';
    $logDateTo = $logSearches['login_date_to'] ?? '';
    $logDetailOpen =
        $logDateFrom ||
        $logDateTo ||
        $logReason ||
        old('logs.searches.login_date_from') ||
        old('logs.searches.login_date_to') ||
        old('logs.searches.logout_reason');
    $logReasonChoices = [
        'manual' => '手動',
        'timeout_inactive' => "自動（{$inactiveTimeoutMinutes}分無操作）",
        'timeout_heartbeat' => '自動（タブ全閉でログアウト）',
        'relogin' => '再ログインで終了',
    ];
    $authAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $isManager = $authAdmin?->isManager() ?? false;
    $canManageStaff = $authAdmin?->canManageStaff() ?? false;
    $canViewLogs = $authAdmin?->canViewStaffLogs() ?? false;
    $canViewSales = $authAdmin?->canViewStaffSales() ?? false;
    $canViewContracts = $authAdmin?->canViewStaffContracts() ?? false;
    $salesMonth = $salesMonth ?? \Carbon\Carbon::now()->startOfMonth();
    $salesMonthFormatted = $salesMonth->format('Y-m');
    $activeTab = $activeTab ?? 'staff';
@endphp
<x-managements.container>
    <x-managements.main sideName="スタッフ">
        <div class="head js-tab-head-area upsert-head admin-manage-tab-head staff-tab-head"
            style="margin-bottom: -15px;justify-content: left;">
            <p class="js-admin-tab-btn {{ $activeTab === 'staff' ? 'select' : '' }}"
                data-target-value="0" style="text-align: center;"
                jsToggleTarget="admin_manage_tab"
                onclick="changeToggle(this,'admin_manage_tab',0)">
                スタッフ一覧</p>
            @if ($canViewLogs)
                <p class="js-admin-tab-btn {{ $activeTab === 'logs' ? 'select' : '' }}"
                    data-target-value="1" style="text-align: center;"
                    jsToggleTarget="admin_manage_tab"
                    onclick="changeToggle(this,'admin_manage_tab',1)">
                    ログイン履歴</p>
            @endif
            @if ($canViewSales)
                <p class="js-admin-tab-btn {{ $activeTab === 'sales' ? 'select' : '' }}"
                    data-target-value="2" style="text-align: center;"
                    jsToggleTarget="admin_manage_tab"
                    onclick="changeToggle(this,'admin_manage_tab',2)">
                    売上管理</p>
            @endif
            @if ($canViewContracts)
                <p class="js-admin-tab-btn {{ $activeTab === 'contracts' ? 'select' : '' }}"
                    data-target-value="3" style="text-align: center;"
                    jsToggleTarget="admin_manage_tab"
                    onclick="changeToggle(this,'admin_manage_tab',3)">
                    成約件数管理</p>
            @endif
        </div>
        @include('admin.admin.parts.list_admin')
        @if ($canViewLogs)
            @include('admin.admin.parts.list_login_history')
        @endif
        @if ($canViewSales)
            @include('admin.admin.parts.list_sale')
        @endif
        @if ($canViewContracts)
            @include('admin.admin.parts.list_contract')
        @endif
    </x-managements.main>
</x-managements.container>
