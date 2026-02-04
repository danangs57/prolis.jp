@props([
    'isSecondContainer' => false,
    'isFlex4' => false,
    'target' => null,
    'label' => null,
])

<div class="{{ $isSecondContainer ? 'second-container' : '' }}">
    <div class="{{ $isFlex4 ? 'flex-4' : '' }} {{ $target }}">
        {{ $slot }}
    </div>
    <p class="basic-btn active js-dom-add" target=".{{ $target }}">
        {{ $label }}追加</p>
</div>
