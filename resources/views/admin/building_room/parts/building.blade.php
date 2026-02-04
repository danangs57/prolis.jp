<div class="building-container">
    <p class="title">物件情報
        @if ($building_room->building->brochure_file_path ?? false)
            <a class="dummy-link"
                href="{{ $building_room->building->brochure_file_path }}"
                style="float: right;" target="_blank">
                (分譲時パンフDL)
            </a>
        @endif
    </p>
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
        <p>階数：{{ $building_room->building->floor_count }}階</p>
        <p>総戸数：{{ $building_room->building->unit_count }}戸</p>
        <p>管理費：{{ number_format($building_room->building->management_fee) }}円
        </p>
        <p>修繕積立金：{{ number_format($building_room->building->reserve_fund) }}円
        </p>
        <p>事例提示価格：{{ number_format($building_room->building->case_suggested_price) }}円
        </p>
        <p>参考価格：{{ number_format($building_room->building->reference_price) }}円
        </p>
        <p>成約価格：{{ number_format($building_room->building->contract_price) }}円
        </p>
        <p>家賃相場：{{ number_format($building_room->building->rent_market_price) }}円
        </p>
    </div>
</div>
