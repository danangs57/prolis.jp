<div class="block-main edit">
    <form
        @if ($fullRoute) action="{{ route($fullRoute) }}"
    @else
    action="{{ route($route . '.store') }}" @endif
        method="post" enctype='multipart/form-data'>
        @csrf
        <div class="head js-tab-head-area upsert-head">
            @foreach ($head as $key => $value)
                <p @if ($key == 0) class="select" @endif
                    onclick="changeToggle(this,'edit',{{ $key }})"
                    jsToggleName="edit">
                    {{ $value }}
                </p>
            @endforeach
            <button class="basic-btn green js-upsert-btn active" type="sumit"
                style="margin-left:auto;">作成実行</button>
        </div>
        {{ $slot }}
    </form>
</div>
