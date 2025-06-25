<x-managements.container>
    <x-managements.main sideName="物件">
        <div class="data-grid-container management_contents">
            <div class="management_contents_in">
                <x-managements.search-form :data="$param">
                    <div class="data-grid-header">
                        <div class="search">
                            <p class="search-input">
                                <input name="searches[name/%LIKE%]" type="text"
                                    value="{{ $param['searches']['name/%LIKE%'] ?? '' }}"
                                    placeholder="代理店名を入力">
                            </p>
                            <button class="basic-btn active">検索</button>
                            <p class="search-detail-open js-slide-toggle"
                                target=".search-detail">
                                <span class="material-icons"
                                    style="margin-top:-2px">add</span>
                                検索条件を表示/非表示
                            </p>
                        </div>
                        <div class="create">
                            <a class="basic-btn active green"
                                href="{{ route('admin.building_room.create') }}">新規作成</a>
                        </div>
                        <div class="pagination">
                            {{ $building_rooms->appends(request()->query())->links() }}
                        </div>
                    </div>
                </x-managements.search-form>
                <div class="block-main data-grid building-room-data-grid">
                    <div class="head">
                        <p class="order-btn" jsOrderName="status_type_id">
                            ステータス
                        </p>
                        <p class="order-btn" jsOrderName="building_id">物件名</p>
                        <p class="order-btn" jsOrderName="room_number">号室</p>
                        <p class="order-btn" jsOrderName="area">㎡</p>
                        <p class="order-btn" jsOrderName="contract_price">成約金額
                        </p>
                        <p class="order-btn" jsOrderName="owner_id">所有者名</p>
                        <p class="order-btn">自宅番号</p>
                        <p class="order-btn">携帯番号</p>
                        <p class="order-btn">住所</p>
                        <p>バルク</p>
                        <p class="order-btn">フリーメモ</p>
                    </div>
                    <div class="contents">
                        @if ($building_rooms->count() > 0)
                            @foreach ($building_rooms as $building_room)
                                <div class="line">
                                    <div>
                                        <p>
                                            <select class="list_status_change"
                                                name="status_type_id"
                                                style="height: 25px;"
                                                csrf_token="{{ csrf_token() }}"
                                                route="{{ route('admin.building_room.status_change', $building_room->encrypt_id) }}">
                                                <option value="">
                                                    ステータス選択
                                                </option>
                                                @foreach (\App\Enums\BuildingRoomStatusEnum::cases() as $status)
                                                    <option
                                                        value="{{ $status->value }}"
                                                        {{ $building_room->status_type_id == $status->value ? 'selected' : '' }}>
                                                        {{ $status->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </p>
                                        <p>
                                            <a class="dummy-link"
                                                href="{{ route('admin.building_room.edit', \Crypt::encrypt($building_room['id'])) }}"
                                                style="font-weight: bold">
                                                {{ $building_room->building->name ?? '' }}
                                            </a>
                                        </p>
                                        <p>{{ $building_room['room_number'] }}
                                        </p>
                                        <p>{{ $building_room['area'] }}
                                        </p>
                                        <p>{{ $building_room['contract_price'] }}
                                        </p>
                                        <p>{{ $building_room->owner->name ?? '' }}
                                        </p>
                                        <p>{{ $building_room->owner->home_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $building_room->owner->mobile_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $building_room->owner->address1 ?? '' }}
                                        </p>
                                        <p>
                                            <a class="dummy-link"
                                                href="{{ route('admin.building_room.edit', \Crypt::encrypt($building_room['id'])) }}"
                                                style="font-weight: bold;display: block;width: 100%">
                                                {{ $building_room->owner->building_rooms->count() ?? '' }}
                                            </a>
                                        </p>
                                        <p>
                                            {{ $building_room->free_note ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="no-data-text">
                                物件はまだありません
                            </p>
                        @endif
                    </div>
                    <div class="data-grid-header"
                        style="padding: 5px 15px 20px 0;display: flex;justify-content:end;">
                        <div class="building-room-import">
                            <form
                                style="display: flex;align-items: end;margin-left: 30px;"
                                action="{{ route('admin.building_room.import') }}"
                                method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="input-form" style="margin: 0">
                                    <p class="label">物件データアップロード
                                    </p>
                                    <div
                                        style="display: flex;align-items: center;">
                                        <input name="import_file" type="file"
                                            style="line-height: 40px;" required>
                                    </div>
                                </div>
                                <button
                                    class="export-btn basic-btn orange active"
                                    style="height: 42px;margin-left: 10px">
                                    <p class="material-icons"
                                        style="color: white;">
                                        file_upload</p>
                                    <p style="color: white;">
                                        アップロード
                                    </p>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
