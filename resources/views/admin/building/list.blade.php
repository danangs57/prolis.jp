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
                <div class="block-main data-grid agent-data-grid">
                    <div class="head">
                        <p class="order-btn" jsOrderName="name">物件名</p>
                        <p class="order-btn" jsOrderName="created_at">登録日</p>
                    </div>
                    <div class="contents">
                        @if ($buildings->count() > 0)
                            @foreach ($buildings as $building)
                                <div class="line">
                                    <div
                                        onclick="location.href='{{ route('admin.building.edit', \Crypt::encrypt($building['id'])) }}'">
                                        <p>{{ $building['name'] }}
                                        </p>
                                        <p>{{ $building['created_at'] }}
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
