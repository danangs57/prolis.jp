<div class="block-main edit" jsEditId="{{ $modelData['id'] }}">
    <form
        @if ($fullRoute) action="{{ $fullRoute }}"
    @else
    action="{{ route($route . '.update', \Crypt::encrypt($modelData['id'])) }}" @endif
        method="POST" enctype='multipart/form-data'>
        @csrf
        <input name="_method" type="hidden" value="PUT">
        <div class="head js-tab-head-area upsert-head">
            @foreach ($head as $key => $value)
                <p @if ($key == 0) class="select" @endif
                    onclick="changeToggle(this,'edit',{{ $key }})"
                    jsToggleName="edit">
                    {{ $value }}
                </p>
            @endforeach
            <div
                style="margin-left:auto;width: 220px;display: flex;align-items: center;">
                @if ($isBackButton && Illuminate\Support\Facades\Route::has($route . '.index'))
                    <a class="basic-btn dark-gray active"
                        href="{{ route($route . '.index') }}"
                        style="margin-left:auto;width: 100px;">
                        一覧に戻る</a>
                @endif
                @if ($isUpdateButton)
                    <button class="basic-btn sp_none js-upsert-btn active"
                        type="submit" style="margin-left:auto;width: 100px;">
                        更新</button>
                @endif
            </div>
        </div>
        {{ $slot }}
    </form>
</div>
