<div class="main">
    <x-managements.main-head sideName="{{ $sideName ?? '' }}"
        sideSubName="{{ $sideSubName ?? '' }}" />
    {{ $slot }}
</div>
