<div class="block-main edit @if ($isMargin !== 'false') sp_margin @endif"
    jsEditId="{{ $modelData['id'] }}">
    <form
        @if ($fullRoute) action="{{ $fullRoute }}"
    @else
    action="{{ route($route . '.update', \Crypt::encrypt($modelData['id'])) }}" @endif
        method="POST" enctype='multipart/form-data'>
        @csrf
        <input name="_method" type="hidden" value="PUT">
        <div class="head js-tab-head-area upsert-head">
            @foreach ($head as $key => $value)
                @php
                    $tabClasses = [];
                    if ($key === 0) {
                        $tabClasses[] = 'select';
                    }
                    if ($firstClickKey === $key) {
                        $tabClasses[] = 'first-click';
                    }
                    $tabClassAttr = implode(' ', $tabClasses);
                @endphp
                <p @if ($tabClassAttr !== '') class="{{ $tabClassAttr }}" @endif
                    data-target-value="{{ $key }}" jsToggleTarget="edit"
                    onclick="changeToggle(this,'edit',{{ $key }})">
                    {{ $value }}
                </p>
            @endforeach
            <div
                style="margin-left:auto;display: flex;align-items: center;gap: 10px;">

                @if ($isBackButton)
                    @if (request()->routeIs('admin.building_room.edit'))
                        <a class="basic-btn dark-gray active"
                            href="{{ route('admin.building.edit', \Crypt::encrypt($modelData['building_id'])) }}"
                            style="width: 100px;">
                            一覧に戻る</a>
                    @else
                        <a class="basic-btn dark-gray active"
                            href="{{ route($route . '.index') }}"
                            style="width: 100px;">
                            一覧に戻る</a>
                    @endif
                @endif
                @if (
                    $route === 'admin.building' &&
                        ($modelData['id'] ?? false) &&
                        !Auth::guard('admin')->user()?->isGeneral())
                    <a class="basic-btn active"
                        href="{{ route('admin.building.download', \Crypt::encrypt($modelData['id'])) }}"
                        style="width: 110px;">
                        所有者情報DL</a>
                @endif
                @if ($isUpdateButton)
                    <button class="basic-btn js-upsert-btn active"
                        type="submit" style="width: 100px;">
                        更新</button>
                @endif
            </div>
        </div>
        {{ $slot }}
    </form>
</div>
