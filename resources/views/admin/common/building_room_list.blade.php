<div class="head building-room-list-data-grid"
    style="padding-bottom: 0px;flex:none;padding-top: 5px;">
    @if ($is_room_name ?? true)
        <p class="order-btn" style="width: 250px;flex:none"
            jsOrderName="building_id">
            物件名</p>
    @endif

    <p style="width: 70px;flex:none"
        @if ($is_sort ?? true) class="order-btn" jsOrderName="room_number" @endif>
        号室
    </p>
    <p style="width: 70px;flex:none"
        @if ($is_sort ?? true) class="order-btn" jsOrderName="area" @endif>
        ㎡
    </p>
    <p style="width: 180px;flex:none"
        @if ($is_sort ?? true) class="order-btn" jsOrderName="owner_id" @endif>
        所有者名</p>
    <p style="width: 70px;flex:none;">バルク</p>
    <p style="width: 110px;flex:none;">自宅番号</p>
    <p style="width: 120px;flex:none;">携帯番号</p>
    <p style="width: 110px;flex:none;">勤務先番号</p>
    <p style="width: 190px;flex:none">勤務先</p>
    <p style="flex:1">住所</p>
    <p style="width: 150px;flex:none"
        @if ($is_sort ?? true) class="order-btn" jsOrderName="status_type_id" @endif>
        ステータス
    </p>
    <p style="width: 150px;flex:none">通知</p>
    <p style="width: 42px;flex:none">記録</p>
</div>
@once
    <div class="memo-side-panel" id="memo-side-panel" aria-hidden="true">
        <button class="memo-side-panel__close" type="button" aria-label="対応記録を閉じる">
            <span class="material-icons">close</span>
        </button>
        <iframe class="memo-side-panel__frame" src="about:blank" title="対応記録"
            loading="lazy"></iframe>
    </div>
@endonce
<div class="head" style="flex:none;padding-top: 0px;padding-bottom: 0px;">
    @if ($is_room_name ?? true)
        <p style="width: 250px;flex:none"></p>
    @endif
    <p style="width: 140px;flex: none;"></p>
    <p style="flex:1">対応記録(日付 ステータス メモ内容)</p>
    <p style="width: 150px;flex:none">担当者</p>
    <p style="width: 192px;flex:none"></p>
</div>
<div class="data-grid-contents contents"
    style="padding-top:0px;padding-right: 0px;">
    @if ($building_rooms->count() > 0)
        @php
            $now_building_name = null;
        @endphp
        @foreach ($building_rooms as $building_room)
            @include('admin.common.building_room_line', [
                'building_room' => $building_room,
                'now_building_name' => $now_building_name,
            ])
        @endforeach
    @else
        <p class="no-data-text">
            @php
                $is_building_edit =
                    request()->routeIs('admin.building.edit') ||
                    request()->routeIs('admin.owner.*');
            @endphp
            @if ($is_building_edit)
                所有者情報がまだありません
            @else
                物件はまだありません
            @endif
        </p>
    @endif
</div>
