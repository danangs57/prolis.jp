@props(['target', 'label' => '詳細検索'])

<button class="search-detail-open js-slide-toggle" type="button"
    style="margin-left: 10px;" target="{{ $target }}" {{ $attributes }}>
    <span class="material-icons" aria-hidden="true">filter_alt</span>
    <span class="search-detail-open__label">{{ $label }}</span>
</button>
