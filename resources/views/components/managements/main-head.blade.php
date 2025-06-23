<div class="main-header">
    <p class="left">
        <span
            style="font-size: 18px;font-weight: bold;color: white;">Prolis</span>
        <span class="pc_none" style="margin:0 5px" onclick="leftToggle(true)">
            {{--  <img src="{{ asset('img/management/menu.svg') }}"
                style="height: 25px;margin-top: 15px;">  --}}
        </span>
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
    <p class="right">
        @if (env('APP_ENV') == 'local')
            <span class="js-insert-disable-none-value">非必須__</span>
            <span class="js-insert-delete-value">削除__</span>
            <span class="js-insert-all-value">全挿__</span>
            <span class="js-insert-min-value">最小挿__</span>
        @endif
        <span class="material-icons sp_none">person</span>
        <span>{{ \Auth::guard('admin')->user()->name ?? '' }}</span>
        <span class="material-icons sp_none" style="margin-left: 10px;">
            <a href="{{ route('admin.auth.logout') }}">logout</a>
        </span>
    </p>
</div>
@if (env('APP_ENV') == 'local')
    @dump($errors)
@endif
