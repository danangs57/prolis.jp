<x-managements.input-form name="{{ $name }}[id]"
    value="{{ @$value['id'] }}" label="id" isHide />
<x-managements.input-form name="{{ $name }}[deleted_at]"
    value="{{ @$value['deleted_at'] }}" label="deleted_at" isHide />
@if ($isDeleteButton !== 'false')
    <button class="basic-btn red" type="button"
        style="width: 100%;margin-top: 10px;display: block;" jsDisplay="delete">
        削除</button>
@endif
