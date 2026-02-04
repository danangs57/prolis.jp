{{-- スタッフ一覧タブ --}}
<div class="management_contents admin_manage_contents data-grid-container management_contents sp_container contents"
    style="{{ $activeTab === 'staff' ? '' : 'display:none;' }};padding:0px"
    jsToggleName="admin_manage_tab" jsToggleValue="0">
    <div class="management_contents_in">
        @php
            $authAdmin = \Illuminate\Support\Facades\Auth::guard(
                'admin',
            )->user();
            $canManageStaff = $authAdmin?->canManageStaff() ?? false;
            $canToggleStaffVisibility =
                $authAdmin &&
                method_exists($authAdmin, 'canToggleStaffVisibility')
                    ? $authAdmin->canToggleStaffVisibility()
                    : false;
            $canCreateGeneralStaff =
                $authAdmin && method_exists($authAdmin, 'canCreateGeneralStaff')
                    ? $authAdmin->canCreateGeneralStaff()
                    : false;
            $canEditGeneralAsSubManager = $authAdmin?->isSubManager() ?? false;
            // 行の編集可否は管理権限のみ許可（一般/リーダーは閲覧専用）
            $showHidden = isset($showHiddenStaff)
                ? (bool) $showHiddenStaff
                : data_get($staffParam['etc_searches'] ?? [], 'show_hidden') ===
                    '1';
            $showHiddenValue = $showHidden ? '1' : '0';
        @endphp
        <form id="search-and-order" method="get">
            <input name="active_tab" type="hidden" value="staff">
            <input name="staff[sort][name]" type="hidden"
                value="{{ $staffSort['name'] ?? '' }}">
            <input name="staff[sort][order]" type="hidden"
                value="{{ $staffSort['order'] ?? '' }}">
            <input id="staff-show-hidden-input"
                name="staff[etc_searches][show_hidden]" type="hidden"
                value="{{ $showHiddenValue }}">
            <div class="data-grid-header">
                <div class="search">
                    <p class="search-input">
                        <input name="staff[searches][name/%LIKE%]"
                            type="text"
                            value="{{ $staffSearches['name/%LIKE%'] ?? '' }}"
                            placeholder="スタッフ名を入力">
                    </p>
                    <button class="basic-btn active">条件検索</button>
                </div>

                @if ($canCreateGeneralStaff)
                    <div class="create">
                        <a class="basic-btn active green"
                            href="{{ route('admin.admin.create') }}">新規作成</a>
                    </div>
                @endif
                <div class="pagination">
                    {{ $admins->links() }}
                </div>
                <div class="visibility-toggle"
                    style="margin-left: auto;margin-right: 10px;">
                    @if (!$showHidden)
                        <button class="basic-btn visibility-toggle__btn active"
                            data-staff-show-hidden="1" type="button">
                            非表示をすべて表示
                        </button>
                    @else
                        <button class="basic-btn visibility-toggle__btn active"
                            data-staff-show-hidden="0" type="button">
                            非表示をすべて非表示
                        </button>
                    @endif
                </div>
            </div>
        </form>
        <div class="data-grid-container">
            <div class="block-main data-grid admin-data-grid"
                style="min-width: 900px;">
                <div class="head">
                    <p style="width:60px;">アイコン</p>
                    <p class="order-btn" jsOrderName="employee_number">
                        社員No
                    </p>
                    <p class="order-btn" style="flex:1" jsOrderName="name">
                        スタッフ名
                    </p>
                    <p>生年月日</p>
                    <p>入社日</p>
                    <p>雇用形態</p>
                    <p>役職</p>
                    <p class="order-btn" jsOrderName="role_type_id">
                        権限
                    </p>
                    <p>状態</p>
                    @if ($canToggleStaffVisibility)
                        <p style="width:90px;">操作</p>
                    @endif
                </div>
                <div class="data-grid-contents contents"
                    style="padding-right: 13px;">
                    @if ($admins->count() > 0)
                        @foreach ($admins as $admin)
                            @php
                                $rowUrl = route(
                                    'admin.admin.edit',
                                    \Crypt::encrypt($admin['id']),
                                );
                                $isRowClickable =
                                    $canManageStaff ||
                                    ($authAdmin &&
                                        $authAdmin->id == $admin->id) ||
                                    ($canEditGeneralAsSubManager &&
                                        $admin->isGeneral());
                            @endphp
                            <div class="line">
                                <div
                                    @if ($isRowClickable) onclick="location.href='{{ $rowUrl }}'"
                                        style="cursor:pointer;"  @else style="cursor:default;" @endif>
                                    <p
                                        style="width:60px; display:flex; align-items:center; ">
                                        @if ($admin->icon_path)
                                            <img src="{{ $admin->icon_path }}"
                                                alt="{{ $admin->name }}"
                                                style="width:40px;height:40px;object-fit:cover;border-radius:50%;">
                                        @else
                                            <span class="material-icons"
                                                style="color:#ccc;font-size: 40px;border-radius:50%;border:1px solid #ccc;">person</span>
                                        @endif
                                    </p>
                                    <p>
                                        {{ $admin->employee_number }}
                                    </p>
                                    <p>{{ $admin->name }}</p>
                                    <p>{{ $admin->birth_date }}</p>
                                    <p>{{ $admin->joined_at }}</p>
                                    <p>
                                        {{ $admin->employment_type_id ? \App\Enums\AdminEmploymentTypeEnum::from($admin->employment_type_id)->label() : '' }}
                                    </p>
                                    <p>
                                        {{ $admin->position_type_id ? \App\Enums\AdminPositionTypeEnum::from($admin->position_type_id)->label() : '' }}
                                    </p>
                                    <p>{{ $admin->role_type_label }}
                                    </p>
                                    <p>
                                        {{ $admin->is_enabled ? '有効' : '無効' }}
                                    </p>
                                    @if ($canToggleStaffVisibility)
                                        <p>
                                            @if ($admin->isManager())
                                                <span
                                                    style="color:#999;">-</span>
                                            @else
                                                @php
                                                    $hideActionUrl = route(
                                                        'admin.admin.toggle_hidden',
                                                        \Crypt::encrypt(
                                                            $admin->id,
                                                        ),
                                                    );
                                                    $isHidden =
                                                        (bool) $admin->is_hidden;
                                                    $confirmMessage = $isHidden
                                                        ? "{$admin->name}さんの非表示を解除します。よろしいですか？"
                                                        : "{$admin->name}さんを非表示にします。よろしいですか？";
                                                    $buttonLabel = $isHidden
                                                        ? '表示'
                                                        : '非表示';
                                                    $buttonClass = $isHidden
                                                        ? 'basic-btn dark-gray very-short'
                                                        : 'basic-btn red very-short';
                                                    $actionMode = $isHidden
                                                        ? 'unhide'
                                                        : 'hide';
                                                    $warningMessage =
                                                        'パスワードを入力してください。';
                                                @endphp
                                                <button
                                                    class="{{ $buttonClass }}"
                                                    data-admin-hide-trigger
                                                    data-admin-hide-action="{{ $hideActionUrl }}"
                                                    data-admin-hide-mode="{{ $actionMode }}"
                                                    data-confirm-message="{{ $confirmMessage }}"
                                                    data-confirm-warning="{{ $warningMessage }}"
                                                    type="button"
                                                    onclick="event.stopPropagation();">
                                                    {{ $buttonLabel }}
                                                </button>
                                            @endif
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="no-data-text">
                            スタッフはまだありません
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@if ($canToggleStaffVisibility)
    <form id="admin-hide-form" style="display:none;" method="POST">
        @csrf
        <input id="admin-hide-password" name="password" type="hidden">
        <input id="admin-hide-action" name="action" type="hidden">
    </form>
@endif
