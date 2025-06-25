<div class="building-container">
    <p class="title">物件情報</p>
    <div class="building-info">
        <p style="font-size: 14px;font-weight: bold;margin-bottom: 15px">
            {{ $building_room->building->name }}
        </p>
        <p>〒{{ $building_room->building->postal_code }}</p>
        <p>{{ $building_room->building->prefecture_type_label }}
            {{ $building_room->building->address1 }}
        </p>
        <p>最寄駅：{{ $building_room->building->nearest_station }}</p>
        <div class="google_map"
            data-address="{{ $building_room->building->address1 . $building_room->building->address2 }}"
            style="width: 100%; height: 200px; margin: 20px 0;">
        </div>
        <p>築年月：{{ date('Y年m月', strtotime($building_room->building->built_date)) }}
        </p>
        <p>構造：{{ $building_room->building->structure }}</p>
        <p>階数：{{ $building_room->building->floor_count }}</p>
    </div>
</div>
