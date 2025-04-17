@aware(['modelData' => null])
@props([
    'width' => null,
    'fixedWidth' => null,
    'hide' => false,
    'label' => null,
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
    'label_after' => null,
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
        @foreach ($inputFormAttributes as $key => $value)
            {{ $key }}="{{ $value }}" @endforeach>
        @if ($label)
            <p class="label" style="display: flex; align-items: center; ">
                {!! $label !!}
                @if ($required && $required !== 'false')
                    <span style="color: red">※必須</span>
                @endif
                @if ($label_after)
                    {!! $label_after !!}
                @endif
            </p>
        @endif
        <p class="form"
            @foreach ($formAttributes as $key => $value)
                {{ $key }}="{{ $value }}" @endforeach>
            <textarea name="{{ $name }}"
                data-upload-url="{{ route('management.upload_image') }}"
                csrf="{{ csrf_token() }}" rows="5"
                @if ($errors->has($name)) style="background-color:pink" @endif
                @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                @if ($required) required @endif
                @if ($disabled) disabled @endif
                @if ($readonly) readonly @endif
                @foreach ($inputAttributes as $key => $inputAttributeValue)
                    {{ $key }}="{{ $inputAttributeValue }}" @endforeach>{!! $value !!}</textarea>
        </p>
        {{ $slot }}
        @if ($errors->has($name))
            @foreach ($errors->get($name) as $error)
                <p style="color: red">{{ $error }}<br /></p>
            @endforeach
        @endif
    </div>
</div>
