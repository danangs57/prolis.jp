<x-managements.search-form :data="$param">
    <div class="data-grid-header">
        <div class="search">
            <p class="search-input">
                <input name="etc_searches[building_name]" type="text"
                    value="{{ $param['etc_searches']['building_name'] ?? '' }}"
                    placeholder="物件名を入力">
            </p>
            <button class="basic-btn active">検索</button>
            <p class="search-detail-open js-slide-toggle" target=".search-detail">
                <span class="material-icons" style="margin-top:-2px">add</span>
                検索条件を表示/非表示
            </p>
        </div>
        {{-- <div class="create">
            <a class="basic-btn active green"
                href="{{ route('admin.building_room.create') }}">新規作成</a>
    </div> --}}
        <div class="pagination">
            {{ $building_rooms->appends(request()->query())->links() }}
        </div>
        <div class="search-detail"
            style="display: {{ $param['etc_searches'] || $param['searches'] ? 'block' : 'none' }};">
            <div class="flex" style="margin-bottom: -15px;">
                <div style="width: 20%;padding-right: 10px;">
                    <x-managements.input-form name="etc_searches[owner_name]"
                        label="所有者名" />
                </div>
                <div style="width: 20%;padding-right: 10px;">
                    <x-managements.input-form
                        name="etc_searches[owner_phone_number]"
                        label="所有者電話番号" />
                </div>
                <div style="width: 20%;padding-right: 10px;">
                    <x-managements.input-form
                        name="etc_searches[owner_postal_code]"
                        label="所有者郵便番号" />
                </div>
                <div style="width: 20%;padding-right: 10px;">
                    <x-managements.form.select
                        name="etc_searches[owner_prefecture_type_id]"
                        label="所有者都道府県" selectType="enum" :choices="\App\Enums\PrefTypeEnum::cases()" />
                </div>
                <div style="width: 20%;padding-right: 0px;">
                    <x-managements.input-form
                        name="etc_searches[owner_address1]" label="所有者住所" />
                </div>
            </div>
            <div class="flex-4" style="margin-top: 15px;">
                <x-managements.form.input
                    name="etc_searches[building_start_year]" type="month"
                    value="{{ $param['etc_searches']['building_start_year'] ?? '' }}"
                    label="築年数（開始）" placeholder="築年数を入力" />
                <div
                    style="width:20px;font-size: 20px;text-align: center;margin-top: 13px;">
                    ~</div>
                <x-managements.form.input name="etc_searches[building_end_year]"
                    type="month"
                    value="{{ $param['etc_searches']['building_end_year'] ?? '' }}"
                    label="築年数（終了）" placeholder="築年数を入力" />
            </div>
            <div class="flex" style="margin-bottom: -10px;">
                <div style="width: 20%;padding-right: 10px;">
                    <x-managements.form.select name="searches[status_type_id]"
                        value="{{ $param['searches']['status_type_id'] ?? '' }}"
                        selectType="enum" label="ステータス" :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
                </div>
                <div style="width: 20%;padding-right: 10px;">
                    <x-managements.form.select name="searches[charge_admin_id]"
                        value="{{ $param['searches']['charge_admin_id'] ?? '' }}"
                        label="担当者" :choices="\App\Models\Admin::all()" />
                </div>
                <div style="width: 60%;padding-right: 0px;">
                    <x-managements.input-form name="etc_searches[free_word]"
                        label="フリーワード" />
                </div>
            </div>
            <div style="padding-bottom: 20px;">
                <input id="is_reminder" name="searches[is_reminder]"
                    type="checkbox" value="1" style="margin:0px"
                    {{ $param['searches']['is_reminder'] ?? false ? 'checked' : '' }}>
                <label for="is_reminder">リマインドのみ表示</label>
            </div>
            <div
                style="display: flex;justify-content: center;padding:0px;margin:0px;padding: 15px;margin-top: -25px;  ">
                <button class="basic-btn active"
                    style="margin:0px;padding:0px;width: 300px;">条件検索</button>
            </div>
        </div>
    </div>
</x-managements.search-form>
