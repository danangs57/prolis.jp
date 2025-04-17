<div class="input-form-parent @if ($width) flex-width-{{ $width }} @endif @if ($fixedWidth) flex-width-fixed-{{ $fixedWidth }} @endif"
    style="@if ($isHide) display: none @endif">
    <div class="input-form">
        @if ($label)
            <p class="label">{!! $label !!}
                @if ($required && $required !== 'false')
                    <span style="color: red">※必須</span>
                @endif
            </p>
        @endif
        <p class="form">
            @if ($type == 'textarea')
                <textarea class="{{ $className }}" name="{{ $name }}" rows="5"
                    @if ($errors->has($name)) style="background-color:pink" @endif
                    @if ($placeHolder) placeholder="{{ $placeHolder }}" @endif
                    @if ($required && $required !== 'false') required @endif
                    @if ($disabled) disabled @endif
                    @if ($isReadOnly) readonly @endif
                    @if ($isNotDisabled) jsDisabled="isNotDisabled" @endif
                    @if ($alwaysDisabled) jsName="alwaysDisabled" @endif>{!! old($name) ?? $value !!}</textarea>
            @else
                @php
                    $type = $type == 'select' ? 'number' : $type;
                @endphp
                @if ($changeColumnName && $addressName)
                    <input name="_copy_ref" type="hidden" disabled>
                    <input name="_copy_post" type="hidden" disabled>
                    <input class="{{ $className }}"
                        name="{{ $name }}" type="{{ $type }}"
                        changeColumnName="{{ $changeColumnName }}"
                        jsName="postChange" inputmode="numeric"
                        onKeyUp="
                            $('[name=_copy_post]').val($(this).val().replace('-',''));
                            AjaxZip3.zip2addr('_copy_post','','_copy_ref','{{ $addressName }}');
                        "
                        @if ($errors->has($name)) style="background-color:pink" @endif
                        @if ($value != null || old($name)) value="{{ old($name) ?? $value }}" @endif
                        @if ($required && $required !== 'false') required @endif
                        @if ($disabled) disabled @endif
                        @if ($isReadOnly) readonly @endif
                        @if ($placeHolder) placeholder="{{ $placeHolder }}" @endif
                        @if ($isNotDisabled) jsDisabled="isNotDisabled" @endif
                        @if ($alwaysDisabled) jsName="alwaysDisabled" @endif>
                @else
                    <input class="{{ $className }}"
                        name="{{ $name }}" type="{{ $type }}"
                        @if ($errors->has($name)) style="background-color:pink" @endif
                        @if ($value != null || old($name)) value="{{ old($name) ?? $value }}" @endif
                        @if ($required && $required !== 'false') required @endif
                        @if ($disabled) disabled @endif
                        @if ($isReadOnly) readonly @endif
                        @if ($placeHolder) placeholder="{{ $placeHolder }}" @endif
                        @if ($isNotDisabled) jsDisabled="isNotDisabled" @endif
                        @if ($alwaysDisabled) jsName="alwaysDisabled" @endif>
                @endif
            @endif
        </p>
        @if ($isSlot)
            {{ $slot }}
        @endif
        @if ($errors->has($name))
            <p style="color: red">{{ $errors->first($name) }}</p>
        @endif
    </div>
</div>
