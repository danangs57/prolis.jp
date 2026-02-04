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
    'selectAttributes' => [],
    'value' => null,
    'choices' => [],
    'selectType' => 'db',
    'optionKeyValues' => [],
    'multiple' => false,
    'isNullOptionAdd' => true,
    'isPatternString' => false,
    'addOption' => false,
    'nullOptionText' => '',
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
    @foreach ($parentAttributes as $parentAttributeKey => $parentAttributeValue)
        {{ $parentAttributeKey }}="{{ $parentAttributeValue }}" @endforeach>
    <div class="input-form"
        @foreach ($inputFormAttributes as $inputFormAttributeKey => $inputFormAttributeValue)
            {{ $inputFormAttributeKey }}="{{ $inputFormAttributeValue }}" @endforeach>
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
        @endif
        <p class="form"
            @foreach ($formAttributes as $formAttributeKey => $formAttributeValue)
                {{ $formAttributeKey }}="{{ $formAttributeValue }}" @endforeach>
            <select
                style="
                    @if ($readonly) pointer-events: none; @endif
                    @if ($errors->has($name)) background-color:pink; @endif
                "
                @if ($formTips) tips="{{ $formTips }}" @endif
                @if ($multiple) name="{{ $name }}[]" multiple @else name="{{ $name }}" @endif
                @if ($required) required @endif
                @if ($disabled) disabled @endif
                @foreach ($selectAttributes as $selectAttributeKey => $selectAttributeValue)
                    {{ $selectAttributeKey }}="{{ $selectAttributeValue }}" @endforeach>
                @if (!$multiple && $isNullOptionAdd)
                    <option value="">{{ $nullOptionText }}</option>
                @endif
                @if ($addOption)
                    @foreach ($addOption as $key => $add_option_value)
                        <option value="{{ $add_option_value['key'] }}">
                            {{ $add_option_value['value'] }}</option>
                    @endforeach
                @endif
                @foreach ($choices as $key => $choice)
                    @php
                        if ($selectType == 'db') {
                            $id = is_object($choice) ? $choice['id'] : $key;
                            $option_name = is_object($choice)
                                ? $choice['name']
                                : $choice;
                        } elseif ($selectType == 'enum') {
                            $id = $choice->value;
                            $option_name = $choice->label();
                        } elseif ($selectType == 'array') {
                            $id = $key;
                            $option_name = $choice;
                        }
                    @endphp
                    @if (is_array($value))
                        <option value="{{ $id }}"
                            @if (in_array($id, $value)) selected @endif
                            @foreach ($optionKeyValues as $optionKeyValue)
                            {{ $optionKeyValue }}="{{ @$choice[$optionKeyValue] }}" @endforeach>
                            {{ $option_name }}</option>
                    @else
                        <option value="{{ $id }}"
                            @foreach ($optionKeyValues as $optionKeyValue)
                        {{ $optionKeyValue }}="{{ @$choice[$optionKeyValue] }}" @endforeach
                            @if ($isPatternString ? $value == $id : intval($value) === intval($id)) selected @endif>
                            {{ $option_name }}</option>
                    @endif
                @endforeach
            </select>
        </p>
        {{ $slot }}
        @if ($errors->has($name))
            @foreach ($errors->get($name) as $error)
                <p style="color: red">{{ $error }}<br /></p>
            @endforeach
        @endif
    </div>
</div>
