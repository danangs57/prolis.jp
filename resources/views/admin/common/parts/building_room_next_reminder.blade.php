@php
    $building_room_reminder =
        $building_room->building_room_reminder_not_completed_order_by_reminder_at;
@endphp
<div
    class="reminder_list_check {{ $building_room_reminder ? '' : 'completed' }} flex">
    @if ($building_room_reminder)
        @php
            $week = ['日', '月', '火', '水', '木', '金', '土'];
            $reminder_at = $building_room_reminder->reminder_at;
        @endphp
        <p>{{ date('m月d日', strtotime($reminder_at)) }}（{{ $week[date('w', strtotime($reminder_at))] }}）
        </p>
        <p>{{ date('H:i', strtotime($reminder_at)) }}</p>
        <p class="reminder_check_input">
            <input type="checkbox" csrf_token="{{ csrf_token() }}"
                route="{{ route('admin.building_room.reminder.complete', $building_room_reminder->encrypt_id) }}" />
        </p>
    @else
        <p>リマインドは</p>
        <p>ありません</p>
    @endif
</div>
