@aware(['modelData' => null])
@props([
    'width' => null,
    'fixedWidth' => null,
    'hide' => false,
    'label' => null,
    'isLabelDisplay' => true,
    'type' => 'text',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'placeholder' => null,
    'name' => null,
    'parentClass' => null,
    'parentAttributes' => [],
    'inputFormAttributes' => [],
    'formAttributes' => [],
    'inputAttributes' => [],
    'value' => null,
    'labelTips' => null,
    'formTips' => null,
])
@php
    $data = $modelData;
    $parent_class = $parentClass ? " {$parentClass}" : '';
    $parent_class .= ' input-form-parent';
    $parent_class .= $width ? " flex-width-{$width}" : '';
    $parent_class .= $fixedWidth ? " flex-width-fixed-{$fixedWidth}" : '';
    $parent_style = $hide ? ' display: none' : '';
    $value = old($name) ?? ($value ?? ($data[$name] ?? null));
@endphp
<div class="{{ $parent_class }}" style="{{ $parent_style }}"
    @foreach ($parentAttributes as $key => $value)
        {{ $key }}="{{ $value }}" @endforeach>
    <div class="input-form"
        @foreach ($inputFormAttributes as $key => $input_form_value)
            {{ $key }}="{{ $input_form_value }}" @endforeach>
        @if ($label)
            <p class="label">{!! $label !!}
                @if ($labelTips)
                    <span class="material-icons font-unset tips"
                        tips="{{ $labelTips }}">
                        info
                    </span>
                @endif
                @if ($required && $required !== 'false')
                    <span style="color: red">※必須</span>
                @endif
            </p>
        @elseif ($isLabelDisplay !== 'false')
            <p class="label">　</p>
        @endif
        <p class="form"
            @foreach ($formAttributes as $key => $form_value)
                {{ $key }}="{{ $form_value }}" @endforeach>
            <input name="{{ $name }}" type="{{ $type }}"
                value="{{ old($name) ?? $value }}"
                @if ($formTips) tips="{{ $formTips }}" @endif
                @if ($errors->has($name)) style="background-color:pink" @endif
                @if ($required) required @endif
                @if ($disabled) disabled @endif
                @if ($readonly) readonly @endif
                placeholder="{{ $placeholder }}"
                @foreach ($inputAttributes as $key => $value)
                    {{ $key }}="{{ $value }}" @endforeach>
        </p>
        {{ $slot }}
        @if ($errors->has($name))
            @foreach ($errors->get($name) as $error)
                <p style="color: red">{{ $error }}<br /></p>
            @endforeach
        @endif
    </div>
</div>
