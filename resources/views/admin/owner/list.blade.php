<x-managements.container>
    <x-managements.main sideName="" sideSubName="所有者一覧">
        <div class="data-grid-container management_contents sp_container">
            <div class="management_contents_in">
                <x-managements.search-form :data="$param">
                    <div class="data-grid-header">
                        <div class="search">
                            <p style="margin-right: 10px;width: 135px;">
                                <select class="clone_same_name"
                                    name="etc_searches[status_type_id]"
                                    style="height: 30px;">
                                    <option value="">ステータス選択</option>
                                    @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                                        <option value="{{ $status->value }}"
                                            {{ ($param['etc_searches']['status_type_id'] ?? '') == $status->value ? 'selected' : '' }}>
                                            {{ $status->label() }}</option>
                                    @endforeach
                                </select>
                            </p>
                            <p class="search-input" style="width: 145px;">
                                <input class="clone_same_name"
                                    name="searches[name/%LIKE%]" type="text"
                                    value="{{ $param['searches']['name/%LIKE%'] ?? '' }}"
                                    placeholder="所有者名を入力">
                            </p>

                            <button class="basic-btn active">検索</button>
                            <div class="sp_none">
                                <x-managements.search-detail-toggle
                                    target=".search-detail" />
                            </div>
                            <div class="pc_none flex"
                                style="width:100%;padding-right:20px;box-sizing: border-box;">
                                <x-managements.search-detail-toggle
                                    target=".search-detail" />
                                <div class="create"
                                    style="width:30%;padding-top:10px;">
                                    <a class="basic-btn active"
                                        href="{{ route('admin.owner.export', request()->except('page')) }}"
                                        style="width: 150px;">
                                        所有者情報DL
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="pagination">
                            @if (Auth::guard('admin')->user()?->isManager() ||
                                    Auth::guard('admin')->user()?->isSubManager())
                                <div class="sp_none">
                                    <div class="create"
                                        style="margin-left: auto;">
                                        <a class="basic-btn active"
                                            href="{{ route('admin.owner.export', request()->except('page')) }}"
                                            style="width: 150px;margin-right: 15px;">
                                            所有者情報DL
                                        </a>
                                    </div>
                                </div>
                            @endif
                            {{ $owners->appends(request()->query())->links() }}
                        </div>
                    </div>
                    <div class="search-detail"
                        style="display: {{ $param['etc_searches'] || $param['searches'] ? 'block' : 'none' }};">
                        <div class="building_search">
                            <div class="flex-4">
                                <x-managements.form.input
                                    name="searches[name/%LIKE%]"
                                    value="{{ $param['searches']['name/%LIKE%'] ?? '' }}"
                                    :inputAttributes="['class' => 'clone_same_name']" label="所有者名"
                                    placeholder="所有者名を入力" />
                                <x-managements.form.select
                                    name="etc_searches[status_type_id]"
                                    value="{{ $param['etc_searches']['status_type_id'] ?? '' }}"
                                    :selectAttributes="['class' => 'clone_same_name']" selectType="enum"
                                    label="ステータス" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
                                <x-managements.form.select
                                    name="etc_searches[charge_admin_id]"
                                    value="{{ $param['etc_searches']['charge_admin_id'] ?? '' }}"
                                    label="担当者" :choices="\App\Models\Admin::all()->pluck(
                                        'name',
                                        'id',
                                    )" />
                                <x-managements.form.input
                                    name="searches[postal_code/%LIKE%]"
                                    value="{{ $param['searches']['postal_code/%LIKE%'] ?? '' }}"
                                    label="所有者郵便番号" placeholder="郵便番号を入力" />
                            </div>
                            <div class="flex-4">
                                <x-managements.form.select
                                    name="searches[prefecture_type_id]"
                                    value="{{ $param['searches']['prefecture_type_id'] ?? '' }}"
                                    selectType="enum" label="所有者都道府県"
                                    :choices="\App\Enums\PrefTypeEnum::cases()" />
                                <x-managements.form.input
                                    name="searches[address1/%LIKE%]"
                                    value="{{ $param['searches']['address1/%LIKE%'] ?? '' }}"
                                    label="所有者住所" placeholder="住所を入力" />
                                <x-managements.form.input
                                    name="searches[home_phone_number/%LIKE%]"
                                    value="{{ $param['searches']['home_phone_number/%LIKE%'] ?? '' }}"
                                    label="自宅番号" placeholder="自宅番号を入力" />
                                <x-managements.form.input
                                    name="searches[mobile_phone_number/%LIKE%]"
                                    value="{{ $param['searches']['mobile_phone_number/%LIKE%'] ?? '' }}"
                                    label="携帯番号" placeholder="携帯番号を入力" />
                            </div>
                            <div
                                style="margin-top: 10px;padding-bottom: 10px;text-align: center;">
                                <button class="basic-btn active"
                                    style="margin: 0px auto;width:300px">条件検索</button>
                            </div>
                        </div>
                    </div>
                </x-managements.search-form>
                <div class="data-grid-container">
                    <div class="block-main data-grid building-room-data-grid"
                        data-latest-memo-route="{{ route('admin.building_room.memo.latest_list') }}"
                        data-latest-memo-csrf="{{ csrf_token() }}">
                        @include(
                            'admin.common.building_room_list',
                            [
                                'building_rooms' => $building_rooms,
                                'is_sort' => false,
                                'is_owner_list' => true,
                            ]
                        )
                        <div class="data-grid-header"
                            style="padding: 5px 15px 20px 0;display: flex;justify-content:end;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
