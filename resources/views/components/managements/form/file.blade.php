@aware(['modelData' => null])
@props([
    'width' => null,
    'label' => null,
    'name' => null,
    'parentClass' => null,
    'parentAttributes' => [],
    'inputFormAttributes' => [],
    'formAttributes' => [],
    'inputAttributes' => [],
    'value' => null,
    'isImgView' => false,
    'required' => false,
    'isDelete' => false,
    'labelTips' => null,
    'formTips' => null,
    'underText' => null,
    'maxSize' => 2,
    'accept' => null,
])
@php
    $data = $modelData;
    $parent_class = $width ? " flex-width-{$width}" : '';
    $value = old($name) ?? ($value ?? ($data[$name] ?? null));
@endphp
<div class="{{ $parent_class }}">
    <div class="input-form">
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
        <div style="display: flex;align-items: center;">
            <input name="{{ $name }}_file" type="file"
                @if ($formTips) tips="{{ $formTips }}" @endif
                @if ($isImgView) style="width: calc(100% - 150px);" @endif
                @if ($required) required @endif
                @if ($accept) accept="{{ $accept }}" @endif
                onChange="if(this.files[0].size > {{ $maxSize }} * 1024 * 1024) { alert('ファイルサイズは{{ $maxSize }}MB以下にしてください。'); this.value = ''; }">
            @if ($isImgView && $value)
                <div class="file-img" style="margin-left: 10px;">
                    <a href="{{ $value }}" target="_blank">
                        @if (in_array(pathinfo($value, PATHINFO_EXTENSION),
                                config('const.validation.IMAGE_ACCEPT')))
                            <img src="{{ $value }}"
                                style="max-width:100px;height: 50px;margin-top:-20px">
                        @else
                            <img src="{{ asset('images/icon/file_dummy.svg') }}"
                                style="max-width:100px;height: 50px;margin-top:-20px">
                        @endif
                    </a>
                    @if ($isDelete && $value)
                        <p class="material-icons js-delete-file delete-file-icon"
                            view-text="ファイル削除">
                            close
                        </p>
                    @endif
                </div>
            @elseif($isImgView)
                <p class="file-img" style="margin-left: 10px;color:lightgray">
                    ファイルなし
                </p>
            @endif
            <input name="{{ $name }}" type="hidden"
                value="{{ $value }}">
        </div>
        @if ($underText)
            <p>{!! $underText !!}</p>
        @endif
        @if ($errors->has($name . '_file'))
            @foreach ($errors->get($name . '_file') as $error)
                <p style="color: red">{{ $error }}<br /></p>
            @endforeach
        @endif
    </div>
</div>
