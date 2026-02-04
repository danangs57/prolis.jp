@props([
    'hideReminder' => false,
])

@php
    $authAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $shouldDisableCopy = $authAdmin?->isLeader() || $authAdmin?->isGeneral();
    $heartbeatIntervalSeconds = config('const.util.ADMIN.HEARTBEAT_INTERVAL_SECONDS', 5);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="none">
    <link href="{{ asset('images/favicon.ico') }}" rel="icon">
    <title>
    </title>
    <link
        href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp"
        rel="stylesheet">
    @vite(['resources/sass/management/index.scss', 'resources/js/app.js'])
    <script src="https://ajaxzip3.github.io/ajaxzip3.js" charset="UTF-8"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

    {{--  summernote  --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/lang/summernote-ja-JP.min.js"
        type="text/javascript"></script>

    <!-- Google Maps API 読み込み（YOUR_API_KEY は自分のに置き換え）-->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}"></script>
</head>

<body @if ($shouldDisableCopy) data-disable-copy="1" @endif @if ($authAdmin)
        data-admin-heartbeat-route="{{ route('admin.heartbeat') }}"
        data-admin-heartbeat-interval="{{ $heartbeatIntervalSeconds }}"
        data-csrf-token="{{ csrf_token() }}"
    @endif>
    @php
        $bg_image = 'https://prolis.jp/images/common/bg_0.webp';
        $bg_image =
            request()->routeIs('admin.dashboard') || request()->routeIs('auth.*')
                ? 'https://prolis.jp/images/common/bg_1.webp'
                : $bg_image;
        $bg_image =
            request()->routeIs('admin.building_room.create') || request()->routeIs('admin.building_room.edit')
                ? 'https://prolis.jp/images/common/bg_2.webp'
                : $bg_image;
    @endphp
    <div class="admin-container" style="background-image: url('{{ $bg_image }}');">
        {{ $slot }}
        <div id="head-toast">toast-area</div>
        <div id="loading"
            style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); z-index: 9999;">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                <p style="color: white;">●●●</p>
            </div>
        </div>
        <div id="popup-container">
            <div id="popup-container-in">
                <p>テスト</p>
            </div>
        </div>
        <div class="custom-confirm" id="custom-confirm">
            <div class="custom-confirm-content">
                <p class="title_under_line blue" id="confirm-message">テキスト</p>
                <p id="confirm-warning"></p>
                <div class="confirm-btn-area">
                    <button class="confirm-yes basic-btn active">実行</button>
                    <button class="confirm-no basic-btn active gray" style="background-color: gray">キャンセル</button>
                </div>
            </div>
        </div>
        @unless ($hideReminder)
            <div id="reminder-footer-list-container" route="{{ route('admin.building_room.reminder.footer_list') }}"
                csrf_token="{{ csrf_token() }}">
            </div>
        @endunless
        <audio id="reminder-audio" src="{{ asset('images/reminder.mp3') }}" preload="auto"
            style="display: none;"></audio>
    </div>
</body>

</html>
