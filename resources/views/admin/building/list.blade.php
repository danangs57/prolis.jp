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
                                href="{{ route('admin.building.create') }}">新規作成</a>
                        </div>
                        <div class="pagination">
                            {{ $buildings->appends(request()->query())->links() }}
                        </div>
                    </div>
                </x-managements.search-form>
                <div class="block-main data-grid building-data-grid">
                    <div class="head">
                        <p class="order-btn" jsOrderName="name">物件名</p>
                        <p class="order-btn" jsOrderName="postal_code">郵便番号</p>
                        <p class="order-btn" jsOrderName="prefecture_type_id">
                            都道府県</p>
                        <p class="order-btn" jsOrderName="address1">住所1</p>
                        <p class="order-btn" jsOrderName="built_date">築年月日</p>
                        <p class="order-btn" jsOrderName="structure">構造</p>
                        <p class="order-btn" jsOrderName="floor_count">階層</p>
                        <p class="order-btn" jsOrderName="unit_count">戸数</p>
                        <p>最寄り駅
                        </p>
                    </div>
                    <div class="contents">
                        @if ($buildings->count() > 0)
                            @foreach ($buildings as $building)
                                <div class="line">
                                    <div
                                        onclick="location.href='{{ route('admin.building.edit', \Crypt::encrypt($building['id'])) }}'">
                                        <p class="order-btn">
                                            {{ $building['name'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['postal_code'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building->prefecture_type_label }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['address1'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['built_date'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['structure'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['floor_count'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['unit_count'] }}
                                        </p>
                                        <p class="order-btn">
                                            {{ $building['nearest_station'] }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="no-data-text">
                                代理店はまだありません
                            </p>
                        @endif
                    </div>
                    <div class="data-grid-header"
                        style="padding: 5px 15px 20px 0;display: flex;justify-content:end;">
                    </div>
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
