<x-managements.container>
    @php
        $share_count = 0;
        foreach ($share_owners as $share_owner) {
            if ($share_owner) {
                $share_count++;
            }
        }
        $plus_width = $share_count * 780 + 1900;
    @endphp
    <x-managements.main sideName="物件">
        <div
            class="data-grid-container management_contents building_import_result">
            <div class="management_contents_in building-import-result-container">
                <form action="{{ route('admin.building_import.store') }}"
                    method="post">
                    @csrf
                    @if (!empty($folder_name))
                        <input name="import_folder_name" type="hidden"
                            value="{{ $folder_name }}">
                    @endif
                    @if (!empty($imported_files_payload))
                        <input name="imported_files_payload" type="hidden"
                            value="{{ $imported_files_payload }}">
                    @endif
                    <div class="flex" style="padding: 10px 10px;">
                        <input name="building[name]" type="text"
                            value="{{ $create_data['building']['name'] }}"
                            style="width: 300px;">
                        <div style="margin-left:auto;">
                            <button class="basic-btn active"
                                type="submit">物件・所有者情報を登録</button>

                        </div>
                    </div>
                    @if (!empty($folder_name))
                        <p style="margin-left:10px;font-weight:bold;">
                            フォルダ名：{{ $folder_name }}
                        </p>
                    @endif
                    <div class="flex" style="padding: 0px 10px 0 0;">
                        <p class="import_result_count"
                            style="margin-left: 10px;font-size:16px;font-weight:bold">
                            読み取り完了<span class="register_count">0</span>件
                            /
                            <span style="color: red;">エラー</span>
                            <span class="error_count"
                                style="color: red;">0</span>
                            <span style="color: red;">件</span>
                            /
                            <span style="color: red;">重複</span>
                            <span class="duplicate_count"
                                style="color: red;">0</span>
                            <span style="color: red;">件</span>
                        </p>
                        <div style="margin-left:auto;">
                            <button class="basic-btn dark-gray active"
                                formaction="{{ route('admin.building_import.preview_download') }}"
                                formtarget="_blank"
                                type="submit">所有者情報DL</button>
                        </div>
                    </div>
                    <div class="building_area" style="display:none">

                        <input name="building[postal_code]" type="text"
                            value="{{ $create_data['building']['postal_code'] ?? '' }}">
                        <input name="building[prefecture_type_id]"
                            type="text"
                            value="{{ $create_data['building']['prefecture_type_id'] ?? '' }}">
                        <input name="building[address1]" type="text"
                            value="{{ $create_data['building']['address1'] ?? '' }}">
                        <input name="building[nearest_station]" type="text"
                            value="{{ $create_data['building']['nearest_station'] ?? '' }}">
                        <input name="building[built_date]" type="text"
                            value="{{ $create_data['building']['built_date'] ?? '' }}">
                        <input name="building[unit_count]" type="text"
                            value="{{ $create_data['building']['unit_count'] ?? '' }}">
                        <input name="building[floor_count]" type="text"
                            value="{{ $create_data['building']['floor_count'] ?? '' }}">
                        <input name="building[structure]" type="text"
                            value="{{ $create_data['building']['structure'] ?? '' }}">
                    </div>
                    <div class="data-grid-container">
                        <div class="block-main data-grid building-import-result"
                            style="width: {{ $plus_width }}px;">
                            <div class="head" style="padding-left: 5px;">
                                <p
                                    style="text-align: center;display: flex;align-items: center;">
                                    登録
                                    <input class="js-select-all-checkbox"
                                        type="checkbox"
                                        style="margin: 0px;margin-left: 3px;margin-top: 0px;"
                                        checked target="[name*=is_register]">
                                </p>
                                <p>物件名</p>
                                <p>部屋番号</p>
                                <p>面積</p>
                                <p>所有者名</p>
                                <p>郵便番号</p>
                                <p>都道府県</p>
                                <p>住所1</p>
                                <p>自宅番号</p>
                                <p>携帯番号</p>
                                <p>備考</p>
                                <p>勤務先</p>
                                <p>勤務先電話番号</p>
                                <p>勤務先備考</p>
                                @for ($i = 1; $i <= 10; $i++)
                                    @if ($share_owners[$i] ?? false)
                                        <p>共有{{ $i }}名前</p>
                                        <p>共有{{ $i }}郵便番号</p>
                                        <p>共有{{ $i }}都道府県</p>
                                        <p>共有{{ $i }}住所</p>
                                        <p>共有{{ $i }}自宅番号</p>
                                    @endif
                                @endfor
                            </div>
                            <div class="data-grid-contents contents"
                                style="width: {{ $plus_width }}px;">
                                @php
                                    $share_columns = [
                                        'name',
                                        'postal_code',
                                        'prefecture_type_id',
                                        'address1',
                                        'home_phone_number',
                                    ];
                                @endphp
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
                                                        maxlength="100"
                                                        check_type="1">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][data][building_name]"
                                                        type="text"
                                                        value="{{ mb_substr($building_room['building_name'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="building_name">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][data][room_number]"
                                                        type="text"
                                                        value="{{ mb_substr($building_room['room_number'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="is_number_only is_room_number">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][data][area]"
                                                        type="text"
                                                        value="{{ mb_substr($building_room['area'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="is_area_numeric">
                                                </p>

                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][name]"
                                                        type="text"
                                                        value="{{ mb_substr($owner['name'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="is_required is_string_only">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][postal_code]"
                                                        type="text"
                                                        value="{{ mb_substr($owner['postal_code'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="is_postal_code">
                                                </p>
                                                <p>
                                                    <select
                                                        name="building_room[{{ $index }}][owner][prefecture_type_id]"
                                                        check_type="1">
                                                        <option value="">
                                                            --
                                                        </option>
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
                                                        value="{{ mb_substr($owner['address1'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="1">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][home_phone_number]"
                                                        type="text"
                                                        value="{{ mb_substr($owner['home_phone_number'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="is_required is_number_only">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][mobile_phone_number]"
                                                        type="text"
                                                        value="{{ mb_substr($owner['mobile_phone_number'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="is_number_only">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][data][free_note]"
                                                        type="text"
                                                        value="{{ $building_room['free_note'] ?? '' }}"
                                                        check_type="1">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][employer_name]"
                                                        type="text"
                                                        value="{{ mb_substr($owner['employer_name'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="1">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][employer_phone_number]"
                                                        type="text"
                                                        value="{{ mb_substr($owner['employer_phone_number'] ?? '', 0, 100) }}"
                                                        maxlength="100"
                                                        check_type="1">
                                                </p>
                                                <p>
                                                    <input
                                                        name="building_room[{{ $index }}][owner][employer_memo]"
                                                        type="text"
                                                        value="{{ $owner['employer_memo'] ?? '' }}"
                                                        check_type="1">
                                                </p>
                                                @for ($i = 1; $i <= 10; $i++)
                                                    @if ($share_owners[$i] ?? false)
                                                        @php
                                                            $share_owner =
                                                                $building[
                                                                    'share_owners'
                                                                ][$i] ?? null;
                                                        @endphp
                                                        @foreach ($share_columns as $column)
                                                            <p>
                                                                @if ($share_owner)
                                                                    @if ($column == 'prefecture_type_id')
                                                                        <select
                                                                            name="building_room[{{ $index }}][share_owners][{{ $i }}][{{ $column }}]"
                                                                            check_type="1">
                                                                            <option
                                                                                value="">
                                                                                --
                                                                            </option>
                                                                            @foreach (\App\Enums\PrefTypeEnum::cases() as $prefecture_type)
                                                                                <option
                                                                                    value="{{ $prefecture_type->value }}"
                                                                                    @if (($share_owner[$column] ?? '') == $prefecture_type->value) selected @endif>
                                                                                    {{ $prefecture_type->label() }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    @else
                                                                        <input
                                                                            name="building_room[{{ $index }}][share_owners][{{ $i }}][{{ $column }}]"
                                                                            type="text"
                                                                            value="{{ $share_owner[$column] ?? '' }}"
                                                                            check_type="1">
                                                                    @endif
                                                                @endif
                                                            </p>
                                                        @endforeach
                                                    @endif
                                                @endfor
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
                    </div>
                </form>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
