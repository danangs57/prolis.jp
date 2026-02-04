<div class="block-main edit">
    <form
        @if ($fullRoute) action="{{ route($fullRoute) }}"
    @else
    action="{{ route($route . '.store') }}" @endif
        method="post" enctype='multipart/form-data'>
        @csrf
        <div class="head js-tab-head-area upsert-head">
            @foreach ($head as $key => $value)
                @php
                    $tabClass = $key === 0 ? 'select' : '';
                @endphp
                <p @if ($tabClass !== '') class="{{ $tabClass }}" @endif
                    data-target-value="{{ $key }}" jsToggleTarget="edit"
                    onclick="changeToggle(this,'edit',{{ $key }})">
                    {{ $value }}
                </p>
            @endforeach
            <button class="basic-btn green js-upsert-btn active" type="sumit"
                style="margin-left:auto;">作成実行</button>
        </div>
        {{ $slot }}
    </form>
</div>
