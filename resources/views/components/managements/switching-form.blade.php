<div
    class="input-form @if ($width) flex-width-{{ $width }} @endif @if ($fixedWidth) flex-width-fixed-{{ $fixedWidth }} @endif">
    <div>
        @if ($label)
            <p class="label">{{ $label }}</p>
        @endif
        <p class="form">
            <input name="{{ $name }}" type="hidden"
                value="{{ $value }}">
        <div class="switch @if ($value) checked @endif">
            <input class="check_box" name="check" type="checkbox"
                @if ($value) checked @endif />
        </div>
    </div>
</div>
