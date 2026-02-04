<x-managements.search-form :data="$param">
    <div class="data-grid-header">
        <div class="search">
            <p class="search-input">
                <input name="etc_searches[building_name]" type="text"
                    value="{{ $param['etc_searches']['building_name'] ?? '' }}" placeholder="物件名を入力">
            </p>
            <button class="basic-btn active">検索</button>
            <x-managements.search-detail-toggle target=".search-detail" />
        </div>
        {{-- <div class="create">
            <a class="basic-btn active green"
                href="{{ route('admin.building_room.create') }}">新規作成</a>
    </div> --}}
        <div class="pagination">
            {{ $building_rooms->appends(request()->query())->links() }}
        </div>
    </div>
    <div class="search-detail" style="display: none;">
        <div class="flex-4" style="margin-bottom: 15px;">
            <x-managements.form.select name="searches[status_type_id]"
                value="{{ $param['searches']['status_type_id'] ?? '' }}" selectType="enum" label="ステータス"
                :choices="\App\Enums\BuildingRoomStatusEnum::cases()" />
            <x-managements.form.input name="searches[room_number/%LIKE%]"
                value="{{ $param['searches']['room_number/%LIKE%'] ?? '' }}" label="号室" placeholder="号室を入力" />
            <x-managements.form.input name="etc_searches[owner_name]"
                value="{{ $param['etc_searches']['owner_name'] ?? '' }}" label="所有者名前" placeholder="名前を入力" />
            <x-managements.form.select name="searches[charge_admin_id]"
                value="{{ $param['searches']['charge_admin_id'] ?? '' }}" label="担当者" :choices="\App\Models\Admin::all()->pluck('name', 'id')" />
        </div>
        <div class="flex-4" style="margin-top: -10px;margin-bottom: 15px;">
            <x-managements.form.input name="etc_searches[owner_postal_code]"
                value="{{ $param['etc_searches']['owner_postal_code'] ?? '' }}" label="所有者郵便番号" placeholder="郵便番号を入力" />
            <x-managements.form.select name="etc_searches[owner_prefecture_type_id]"
                value="{{ $param['etc_searches']['owner_prefecture_type_id'] ?? '' }}" selectType="enum" label="所有者都道府県"
                :choices="\App\Enums\PrefTypeEnum::cases()" />
            <x-managements.form.input name="etc_searches[owner_address1]"
                value="{{ $param['etc_searches']['owner_address1'] ?? '' }}" label="所有者住所" placeholder="住所を入力" />
            <x-managements.form.input name="etc_searches[owner_phone_number]"
                value="{{ $param['etc_searches']['owner_phone_number'] ?? '' }}" label="所有者電話番号"
                placeholder="電話番号を入力" />
        </div>
        <div class="flex-4" style="margin-top: -10px;margin-bottom: 15px;padding-bottom: 10px;">
            <x-managements.input-form name="etc_searches[free_word]"
                value="{{ $param['etc_searches']['free_word'] ?? '' }}"
                inputAttributes="['class' => 'clone_same_name']" width="75" label="フリーワード（半角スペース入力で複数ワード検索可能）" />
            <div style="margin-top: 20px;">
                <input id="is_reminder" name="etc_searches[is_reminder]" type="checkbox" value="1"
                    style="margin:0px;transform: scale(1.3);"
                    {{ $param['etc_searches']['is_reminder'] ?? false ? 'checked' : '' }}>
                <label for="is_reminder">リマインドのみ表示</label>
            </div>
        </div>
        <div style="display: flex;justify-content: center;padding:0px;margin:0px;padding: 15px;margin-top: -25px;  ">
            <button class="basic-btn active" style="margin:0px;padding:0px;width: 300px;">条件検索</button>
        </div>
    </div>
</x-managements.search-form>
