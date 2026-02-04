<div class="input-form-parent @if ($width) flex-width-{{ $width }} @endif @if ($fixedWidth) flex-width-fixed-{{ $fixedWidth }} @endif"
    style="@if ($isHide) display: none @endif  ">
    <div class="input-form">
        <p class="input_label">
            {{ $label }}
            @if ($required && $required !== 'false')
                <span style="color: red">※必須</span>
            @endif
        </p>
        <div class="form">
            <select name="{{ $name }}"
                @if ($selectClass) class="{{ $selectClass }}" @endif
                @if ($isReadOnly) style="pointer-events: none;" @endif
                @if ($multiple) name="{{ $name }}[]" multiple @endif
                @if ($required && $required !== 'false') required @endif
                @if ($disabled) disabled @endif>
                @if (!$multiple && $isNullOptionAdd)
                    <option value=""></option>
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
                            @if (intval($value) === intval($id)) selected @endif>
                            {{ $option_name }}</option>
                    @endif
                @endforeach
            </select>
            @if ($errors->has($name))
                <p style="color: red">{{ $errors->first($name) }}</p>
            @endif
        </div>
    </div>
</div>
