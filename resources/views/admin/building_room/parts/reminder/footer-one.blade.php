@foreach ($footer_building_room_reminders as $footer_building_room_reminder)
    <div class="reminder_footer_item"
        data-building_room_reminder_id="{{ $footer_building_room_reminder->id }}">
        <p class="title">
            <i class="material-icons">notifications</i>
            リマインド通知
        </p>
        <div class="reminder_footer_content">
            <p>{{ $footer_building_room_reminder->building_room->building->name ?? '' }}
            </p>
            <p>{{ $footer_building_room_reminder->building_room->room_number ?? '' }}　{{ $footer_building_room_reminder->building_room->main_owner->owner->name ?? '' }}
            </p>
            <p>{{ $footer_building_room_reminder->reminder_at }}</p>
            <div class="btn_list">
                <p>
                    <a href="{{ route('admin.building_room.edit', $footer_building_room_reminder->building_room->encrypt_id) }}"
                        style="width: 100%;display: inline-block;height: 100%;">
                        詳細情報
                    </a>
                </p>
                <p class="reminder_footer_item_complete"
                    style="background-color: #555c7f;"
                    route="{{ route('admin.building_room.reminder.complete', $footer_building_room_reminder->encrypt_id) }}"
                    csrf_token="{{ csrf_token() }}">対応済</p>
            </div>
        </div>
        <p class="reminder_footer_item_close">
            <i class="material-icons">close</i>
        </p>
    </div>
@endforeach
