<div class="reminder_register_item"
    data-reminder_at="{{ $building_room_reminder->reminder_at }}">
    @php
        $reminderAt = \Carbon\Carbon::parse(
            $building_room_reminder->reminder_at,
        );
        $completedAt = \Carbon\Carbon::parse(
            $building_room_reminder->completed_at,
        );
    @endphp
    <div class="inner_left" style="display:flex;flex-direction:column;">
        <span style="font-size:13px;color:#555;">
            {{ $reminderAt->format('Y-m-d H:i') }}
            【対応：{{ $completedAt->format('Y-m-d H:i') }}】
        </span>
    </div>
</div>
