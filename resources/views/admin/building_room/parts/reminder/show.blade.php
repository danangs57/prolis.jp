<div class="reminder_container">
    <p class="title_under_line">リマインドリスト</p>
    <div class="reminder_create reminder_line" style="align-items: center;">
        <p class="left">次回連絡予定の登録</p>
        <div class="right flex" style="align-items: center;">
            <div class="inner_left">
                <input name="create_reminder_date" type="date"
                    value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                    min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                @php
                    // 現在時刻を取得し、10分単位で切り上げ
                    $now = \Carbon\Carbon::now();
                    $minute = $now->minute;
                    $rounded_minute = ceil($minute / 10) * 10;
                    if ($rounded_minute == 60) {
                        $rounded_minute = 0;
                        $now = $now->addHour();
                    }
                    $current_hour = $now->hour;
                @endphp
                <select name="create_reminder_hour">
                    @for ($i = 0; $i < 24; $i++)
                        <option value="{{ $i }}"
                            {{ $i == $current_hour ? 'selected' : '' }}>
                            {{ sprintf('%02d', $i) }}時
                        </option>
                    @endfor
                </select>
                <select name="create_reminder_minute">
                    @for ($i = 0; $i < 60; $i += 10)
                        <option value="{{ $i }}"
                            {{ $i == $rounded_minute ? 'selected' : '' }}>
                            {{ sprintf('%02d', $i) }}分
                        </option>
                    @endfor
                </select>
            </div>
            <div class="inner_right">
                <p class="btn btn-primary create_reminder_btn basic-btn active"
                    data-building_room_id="{{ $building_room->id }}"
                    style="background-color: #943827;"
                    route="{{ route('admin.building_room.reminder.create', $building_room->encrypt_id) }}"
                    csrf-token="{{ csrf_token() }}">予定登録</p>
            </div>
        </div>
    </div>
    <div class="reminder_register_list reminder_line">
        <p class="left">
            登録済
        </p>
        <div class="right reminder_show_list reminder_pending_list" style="flex:1">
            @foreach ($building_room->building_room_reminders_not_completed_order_by_id_desc as $building_room_reminder)
                @include(
                    'admin.building_room.parts.reminder.one',
                    compact('building_room_reminder'))
            @endforeach
        </div>
    </div>
    <div class="reminder_register_list reminder_line" style="margin-top: 20px;">
        <p class="left">
            対応済
        </p>
        <div class="right reminder_completed_list" style="flex:1">
            @forelse ($building_room->building_room_reminders_completed_order_by_completed_at as $building_room_reminder)
                @include('admin.building_room.parts.reminder.completed', compact('building_room_reminder'))
            @empty
                <p class="reminder-completed-empty" style="color: #777;">対応済みのリマインドはありません</p>
            @endforelse
        </div>
    </div>

</div>
<div class="close_btn">
    <i class="material-icons">close</i>
</div>
