<div class="head-container" style="margin-bottom: 10px;">
    <div class="main-header">
        <p class="flex">
            <a class="flex" href="{{ route('admin.dashboard') }}"
                style="margin-right: 10px;">
                <img src="{{ asset('images/common/logo.svg') }}" alt="Prolis"
                    style="width: 110px;">
            </a>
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
        </p>
        @if (session('error') || $errors->any())
            <p class="warning-area">{{ session('error') ?? '完了できませんでした' }}</p>
        @endif
        @if (session('success'))
            <p class="success-area">{{ session('success') ?? '完了しました' }}</p>
        @endif
        <div class="flex" style="margin-left:auto">
            {{--  <p style="margin-bottom: 0px;">
                <a href="{{ route('admin.building.index') }}">建物</a>
            </p>
            <p style="margin-bottom: 0px;">
                <a href="{{ route('admin.building_room.index') }}">部屋情報</a>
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
            <p class="flex" style="margin-bottom: 0px;">
                <span class="material-icons sp_none"
                    style="margin-bottom: 0px;">person</span>
            </p>
            <p class="flex" style="margin-bottom: 0px;">
                <span>{{ \Auth::guard('admin')->user()->name ?? '' }}</span>
            </p>
            <p class="flex" style="margin-bottom: 0px;">
                <span class="material-icons sp_none" style="margin-left: 10px;">
                    <a href="{{ route('auth.logout') }}">logout</a>
                </span>
            </p>
        </div>
    </div>
    <div class="main-heder-line">
        <img src="{{ asset('images/common/head_line.png') }}" alt="">
    </div>
    <div class="head-menu">
        <ul>
            <li>
                <a href="{{ route('admin.building.index') }}">
                    <span class="material-icons"
                        style="margin-right: 7px;">home_work</span>物件一覧
                </a>
            </li>
            <li>
                <a href="{{ route('admin.owner.index') }}">
                    <span class="material-icons">person</span>所有者一覧
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.building_room.index', ['searches[is_reminder]' => 1, 'searches[charge_admin_id]' => \Auth::guard('admin')->user()->id]) }}">
                    <span class="material-icons">notifications</span>リマインドリスト
                </a>
            </li>
            <li>
                <a href="{{ route('admin.loan_system') }}"
                    onclick="return open_loan_sim_window(this.href);">
                    <span class="material-icons">calculate</span>ローンシミュレーション
                </a>
            </li>
            <li>
                <a href="{{ route('admin.building_import.index') }}">
                    <span class="material-icons">upload_file</span>物件取り込み
                </a>
            </li>
        </ul>
    </div>
</div>
@if (env('APP_ENV') == 'local')
    @dump($errors)
@endif
