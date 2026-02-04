<div class="reminder_register_item"
    data-reminder_at="{{ $building_room_reminder->reminder_at }}">
    @php
        $reminder_at = \Carbon\Carbon::parse(
            $building_room_reminder->reminder_at,
        );
    @endphp
    <p class="inner_left"
        style="color: {{ $reminder_at->isPast() ? '#943827' : 'black' }}">
        {{ $reminder_at->format('Y-m-d H:i') }}
    </p>
    <div class="inner_right"
        style="margin-left:auto;display:flex;align-items:center;">
        <p class="btn btn-primary complete_reminder_btn basic-btn active"
            style="background-color: #2559A7;font-size: 10px;padding: 0 10px;height: 20px;margin-right: 10px;line-height: 1;"
            route="{{ route('admin.building_room.reminder.complete', $building_room_reminder->encrypt_id) }}"
            csrf-token="{{ csrf_token() }}">対応済</p>

        <p class="building_room_reminder_delete" type="button"
            route="{{ route('admin.building_room.reminder.delete', $building_room_reminder->encrypt_id) }}"
            csrf_token="{{ csrf_token() }}">
            <i class="material-icons">close</i>
        </p>
    </div>
</div>
