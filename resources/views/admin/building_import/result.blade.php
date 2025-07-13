<x-managements.container>
    <x-managements.main sideName="物件">
        <div
            class="data-grid-container management_contents building_import_result">
            <div class="management_contents_in">
                <form action="{{ route('admin.building_import.store') }}"
                    method="post">
                    @csrf
                    <div class="flex" style="padding: 10px 10px;">
                        <input name="building[name]" type="text"
                            value="{{ $create_data['building']['name'] }}"
                            style="width: 300px;" readonly>
                        <button class="basic-btn active" type="submit"
                            style="margin-left: 10px;">物件・部屋情報を登録</button>
                    </div>
                    <p class="import_result_count"
                        style="margin-left: 10px;font-size:16px;font-weight:bold">
                        読み取り完了<span class="register_count">0</span>件
                        /
                        <span style="color: red;">エラー</span>
                        <span class="error_count" style="color: red;">0</span>
                        <span style="color: red;">件</span>
                    </p>
                    <div class="building_area" style="display:none">

                        <input name="building[postal_code]" type="text"
                            value="{{ $create_data['building']['postal_code'] }}">
                        <input name="building[prefecture_type_id]"
                            type="text"
                            value="{{ $create_data['building']['prefecture_type_id'] }}">
                        <input name="building[address1]" type="text"
                            value="{{ $create_data['building']['address1'] }}">
                        <input name="building[nearest_station]" type="text"
                            value="{{ $create_data['building']['nearest_station'] }}">
                        <input name="building[built_date]" type="text"
                            value="{{ $create_data['building']['built_date'] }}">
                        <input name="building[unit_count]" type="text"
                            value="{{ $create_data['building']['unit_count'] }}">
                        <input name="building[floor_count]" type="text"
                            value="{{ $create_data['building']['floor_count'] }}">
                        <input name="building[structure]" type="text"
                            value="{{ $create_data['building']['structure'] }}">
                    </div>
                    <div class="block-main data-grid building-import-result">
                        <div class="head">
                            <p style="text-align: center;">登録</p>
                            <p>物件名</p>
                            <p>部屋番号</p>
                            <p>面積</p>
                            <p>備考</p>
                            <p>所有者名</p>
                            <p>郵便番号</p>
                            <p>都道府県</p>
                            <p>住所1</p>
                            <p>電話番号</p>
                            <p>携帯電話番号</p>
                            <p>勤務地</p>
                            <p>勤務地電話番号</p>
                            <p>勤務地備考</p>
                        </div>
                        <div class="contents">
                            @if (count($create_data['building_room']) > 0)
                                @foreach ($create_data['building_room'] as $index => $building)
                                    @php
                                        $building_room = $building['data'];
                                        $owner = $building['owner'];
                                    @endphp
                                    <div class="line">
                                        <div>
                                            <p style="text-align: center;">
                                                <input
                                                    name="building_room[{{ $index }}][is_register]"
                                                    type="checkbox"
                                                    value="1"
                                                    style="margin:0"
                                                    check_type="1">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][data][building_name]"
                                                    type="text"
                                                    value="{{ $building_room['building_name'] }}"
                                                    check_type="building_name">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][data][room_number]"
                                                    type="text"
                                                    value="{{ $building_room['room_number'] }}"
                                                    check_type="is_number_only is_room_number">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][data][area]"
                                                    type="text"
                                                    value="{{ $building_room['area'] }}"
                                                    check_type="1">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][data][free_note]"
                                                    type="text"
                                                    value="{{ $building_room['free_note'] }}"
                                                    check_type="1">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][name]"
                                                    type="text"
                                                    value="{{ $owner['name'] }}"
                                                    check_type="is_required is_string_only">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][postal_code]"
                                                    type="text"
                                                    value="{{ $owner['postal_code'] }}"
                                                    check_type="is_postal_code">
                                            </p>
                                            <p>
                                                <select
                                                    name="building_room[{{ $index }}][owner][prefecture_type_id]"
                                                    check_type="1">
                                                    @foreach (\App\Enums\PrefTypeEnum::cases() as $prefecture_type)
                                                        <option
                                                            value="{{ $prefecture_type->value }}"
                                                            @if ($owner['prefecture_type_id'] == $prefecture_type->value) selected @endif>
                                                            {{ $prefecture_type->label() }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][address1]"
                                                    type="text"
                                                    value="{{ $owner['address1'] }}"
                                                    check_type="1">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][home_phone_number]"
                                                    type="text"
                                                    value="{{ $owner['home_phone_number'] }}"
                                                    check_type="is_required is_number_only">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][mobile_phone_number]"
                                                    type="text"
                                                    value="{{ $owner['mobile_phone_number'] }}"
                                                    check_type="is_number_only">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][employer_name]"
                                                    type="text"
                                                    value="{{ $owner['employer_name'] }}"
                                                    check_type="1">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][employer_phone_number]"
                                                    type="text"
                                                    value="{{ $owner['employer_phone_number'] }}"
                                                    check_type="1">
                                            </p>
                                            <p>
                                                <input
                                                    name="building_room[{{ $index }}][owner][employer_memo]"
                                                    type="text"
                                                    value="{{ $owner['employer_memo'] }}"
                                                    check_type="1">
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p class="no-data-text">
                                    登録はありませんでした
                                </p>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
