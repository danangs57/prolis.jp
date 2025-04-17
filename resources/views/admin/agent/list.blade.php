<x-managements.container>
    <x-managements.main sideName="代理店">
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
                                href="{{ route('admin.agent.create') }}">新規作成</a>
                        </div>
                        <div class="pagination">
                            {{ $agents->appends(request()->query())->links() }}
                        </div>
                    </div>
                </x-managements.search-form>
                <div class="block-main data-grid agent-data-grid">
                    <div class="head">
                        <p class="order-btn" jsOrderName="name">代理店名</p>
                        <p class="order-btn" jsOrderName="created_at">登録日</p>
                    </div>
                    <div class="contents">
                        @if ($agents->count() > 0)
                            @foreach ($agents as $agent)
                                <div class="line">
                                    <div
                                        onclick="location.href='{{ route('admin.agent.edit', \Crypt::encrypt($agent['id'])) }}'">
                                        <p>{{ $agent['name'] }}</p>
                                        <p>{{ $agent['created_at'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="no-data-text">
                                代理店はまだありません
                            </p>
                        @endif
                    </div>
                    @if ($agents->hasPages())
                        <div class="data-grid-header">
                            <div class="pagination">
                                {{ $agents->appends(request()->query())->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
