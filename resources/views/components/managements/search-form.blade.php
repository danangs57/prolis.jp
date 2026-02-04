<div>
    <form id="search-and-order" method="get">
        <div
            @if ($isHead) class="flex-4" style="padding: 0 5px;" @endif>
            <div style="display: none">
                <x-managements.input-form name="sort[name]" label="ソート名" />
                <x-managements.input-form name="sort[order]" label="昇順降順" />
            </div>
            {{ $slot }}
            <button class="basic-btn" type="submit"
                style=" display:none;
                @if (!$isHead) width: 100%; @else margin-top:20px ; @endif
                margin-bottom:20px">条件検索</button>
        </div>
    </form>
</div>
