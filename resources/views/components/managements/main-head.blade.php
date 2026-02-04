@php
    $adminUser = \Auth::guard('admin')->user();
    // リマインダーの検索があるか見て
    $hasReminderSearch = false;
    $request = request();
    // etc_searches[is_reminder]が1ならリマインダー検索
    if (
        ($request->has('etc_searches') &&
            is_array($request->input('etc_searches')) &&
            isset($request->input('etc_searches')['is_reminder']) &&
            $request->input('etc_searches')['is_reminder'] == 1) ||
        $request->input('etc_searches[is_reminder]') == 1
    ) {
        $hasReminderSearch = true;
    }

    $inactiveTimeoutMinutes = config('const.util.ADMIN.INACTIVITY_TIMEOUT_MINUTES', 60);
    $activeWindowMinutes = config('const.util.ADMIN.ACTIVE_WINDOW_MINUTES', 5);
    $menuLinks = [
        [
            'href' => route('admin.dashboard'),
            'icon' => 'dashboard',
            'label' => 'HOME',
            'icon_style' => 'margin-right: 7px;margin-top: 1px;',
            'active' => request()->routeIs('admin.dashboard'),
        ],
        [
            'href' => route('admin.building.index'),
            'icon' => 'home_work',
            'label' => '物件一覧',
            'icon_style' => 'margin-right: 7px;margin-top: 1px;',
            'active' => request()->routeIs('admin.building.*'),
        ],
        [
            'href' => route('admin.owner.index'),
            'icon' => 'person',
            'label' => '所有者一覧',
            'icon_style' => 'margin-top: 1px;',
            'active' =>
                request()->routeIs('admin.owner.*') ||
                (!$hasReminderSearch && request()->routeIs('admin.building_room.*')),
        ],
        [
            'href' => route('admin.building_room.index', [
                'etc_searches[is_reminder]' => 1,
                'searches[charge_admin_id]' => $adminUser->id ?? null,
            ]),
            'icon' => 'notifications',
            'label' => 'リマインドリスト',
            'icon_style' => 'margin-top: 1px;',
            'active' => request()->routeIs('admin.building_room.*') && $hasReminderSearch,
        ],
        [
            'href' => route('admin.loan_system'),
            'icon' => 'calculate',
            'label' => 'ローンシミュレーション',
            'icon_style' => 'margin-top: 1px;',
            'active' => request()->routeIs('admin.loan_system'),
            'attributes' => [
                'onclick' => 'return open_loan_sim_window(this.href);',
            ],
        ],
    ];

    // 物件取り込みはマスター/サブ管理者のみアクセス可
    if ($adminUser && $adminUser->canBuildingImport()) {
        $menuLinks[] = [
            'href' => route('admin.building_import.index'),
            'icon' => 'upload_file',
            'label' => '物件取り込み',
            'icon_style' => 'margin-top: 1px;',
            'active' => request()->routeIs('admin.building_import.*'),
        ];
    }

    // スタッフ一覧は全権限に公開（画面側で閲覧専用を制御）
    if ($adminUser) {
        $menuLinks[] = [
            'href' => route('admin.admin.index'),
            'icon' => 'settings',
            'label' => 'スタッフ一覧',
            'icon_style' => 'margin-top: 1px;',
            'active' => request()->routeIs('admin.admin.*'),
        ];
    }
@endphp

<div class="head-container" style="margin-bottom: 10px;">
    <div class="main-header">
        <p class="flex">
            <a class="flex" href="{{ route('admin.dashboard') }}" style="margin-right: 10px;">
                <img src="{{ asset('images/common/logo.svg') }}" alt="Prolis" style="width: 110px;">
            </a>
            <span class="sp_none">
                {{ @$sideName }}
                @if (@$sideSubName)
                    {{ @$sideSubName }}
                @elseif (request()->is('*edit*'))
                    /【編集】
                @elseif (request()->is('*create*'))
                    /【作成】
                @else
                    /【一覧】
                @endif
            </span>
        </p>
        @if (session('error') || $errors->any())
            <p class="warning-area">{{ session('error') ?? '完了できませんでした' }}</p>
        @endif
        @if (session('success'))
            <p class="success-area">{{ session('success') ?? '完了しました' }}</p>
        @endif
        <div class="sp_none flex" style="margin-left:auto">
            {{--  <p style="margin-bottom: 0px;">
                <a href="{{ route('admin.building.index') }}">建物</a>
            </p>
            <p style="margin-bottom: 0px;">
                <a href="{{ route('admin.building_room.index') }}">所有者情報</a>
            </p>
            <p style="margin-bottom: 0px;">
                <a href="{{ route('admin.owner.index') }}">所有者</a>
            </p>  --}}
            <p class="right" style="margin-bottom: 0px;">
                @if (env('APP_ENV') == 'local')
                    <span class="js-insert-disable-none-value">非必須__</span>
                    <span class="js-insert-delete-value">削除__</span>
                    <span class="js-insert-all-value">全挿__</span>
                    <span class="js-insert-min-value">最小挿__</span>
                @endif
            </p>
            @php
                $activeAdmins = \App\Models\Admin::query()
                    ->where('last_active_at', '>=', now()->subMinutes($activeWindowMinutes))
                    ->where('is_inactivity_timed_out', false)
                    ->where('is_heartbeat_timed_out', false)
                    ->whereHas('loginLogs', function ($query) {
                        $query->whereNull('logout_at');
                    })
                    ->orderByDesc('last_active_at')
                    ->get();

                if ($adminUser) {
                    $selfAdmin = $activeAdmins->firstWhere('id', $adminUser->id);

                    $activeAdmins = $activeAdmins
                        ->filter(function ($admin) use ($adminUser) {
                            return $admin->id !== $adminUser->id;
                        })
                        ->values();

                    if ($selfAdmin) {
                        $activeAdmins = $activeAdmins->push($selfAdmin);
                    }
                }
            @endphp
            <p class="flex" style="margin-bottom: 0px; gap:6px;margin-top: -2px;">
                @forelse ($activeAdmins as $activeAdmin)
                    @php
                        $iconSrc = $activeAdmin->icon_path ?: asset('images/icon.png');
                        $isMe = $activeAdmin->id == \Auth::guard('admin')->user()->id;
                    @endphp
                    <span class="sp_none" style="display:flex;align-items:center;">
                        @if ($isMe)
                            <a href="{{ route('admin.admin.edit', \Crypt::encrypt($adminUser->id)) }}"
                                style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:1px solid white;padding-bottom:2px;">
                                <img src="{{ $iconSrc }}" alt="{{ $activeAdmin->name }}"
                                    style="width:28px;height:28px;border-radius:50%;object-fit:cover;border:1px solid white;"
                                    tips="{{ $activeAdmin->name }}">
                            </a>
                        @else
                            <img src="{{ $iconSrc }}" alt="{{ $activeAdmin->name }}"
                                style="width:22px;height:22px;border-radius:50%;object-fit:cover;border:1px solid white;"
                                tips="{{ $activeAdmin->name }}">
                        @endif
                    </span>
                @empty
                    <span class="material-icons sp_none" style="margin-bottom: 0px;">person</span>
                @endforelse
            </p>
            <p class="flex" style="margin-bottom: 0px;font-size: 16px;">
                <a href="{{ route('admin.admin.edit', \Crypt::encrypt($adminUser->id)) }}">
                    <span>{{ \Auth::guard('admin')->user()->name ?? '' }}</span>
                </a>
            </p>
            <p class="flex" style="margin-bottom: 0px;">
                <span class="material-icons sp_none" style="margin-left: 10px;">
                    <a href="{{ route('auth.logout') }}" onclick="return confirm('ログアウトしますか？');">logout</a>
                </span>
            </p>
        </div>
        <div class="head-menu-sp">
            <p class="material-icons sp_head_menu_btn">menu</p>
            <div class="head-menu-sp-in">
                @php
                    $me = \Auth::guard('admin')->user();
                    $spIcon = $me?->icon_path ?: asset('images/icon.png');
                @endphp
                <p style="display: flex;align-items: center;margin-left: 10px;gap:10px;">
                    <span
                        style="display: inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:50%;overflow:hidden;">
                        @if (!empty($me?->icon_path))
                            <img src="{{ $spIcon }}" alt="{{ $me->name }}"
                                style="width:100%;height:100%;object-fit:cover;border:1px solid #d1d5db;">
                        @else
                            <span class="material-icons" style="font-size:38px;">account_circle</span>
                        @endif
                    </span>
                    <span style="font-size: 18px;padding-bottom: 2px;">{{ $me->name ?? '' }}</span>
                </p>
                <p style="position: absolute;right: 10px;bottom: 5px;">
                    <span class="material-icons" style="margin-left: 10px;">
                        <a href="{{ route('auth.logout') }}" onclick="return confirm('ログアウトしますか？');">logout</a>
                    </span>
                </p>
                <ul>
                    @foreach ($menuLinks as $link)
                        <li @class(['is-active' => $link['active']])>
                            <a href="{{ $link['href'] }}"
                                @if (!empty($link['attributes'])) @foreach ($link['attributes'] as $attr => $value)
                                        {{ $attr }}="{{ $value }}"
                                    @endforeach @endif>
                                <span class="material-icons"
                                    style="{{ $link['icon_style'] ?? '' }}">{{ $link['icon'] }}</span>{{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="menu-close-btn">
                    <span class="material-icons">close</span>
                </p>
            </div>
        </div>
    </div>
    <div class="main-heder-line">
        <img src="{{ asset('images/common/head_line.png') }}" alt="">
    </div>
    <div class="head-menu">
        <ul>
            @foreach ($menuLinks as $link)
                <li @class(['is-active' => $link['active']])>
                    <a href="{{ $link['href'] }}"
                        @if (!empty($link['attributes'])) @foreach ($link['attributes'] as $attr => $value)
                                {{ $attr }}="{{ $value }}"
                            @endforeach @endif>
                        <span class="material-icons"
                            style="{{ $link['icon_style'] ?? '' }}">{{ $link['icon'] }}</span>{{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
<div class="sp_none">
    @if (env('APP_ENV') == 'local')
        @dump($errors)
    @endif
</div>
