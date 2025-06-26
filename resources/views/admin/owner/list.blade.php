<x-managements.container>
    <x-managements.main sideName="所有者">
        <div class="data-grid-container management_contents">
            <div class="management_contents_in">
                <x-managements.search-form :data="$param">
                    <div class="data-grid-header">
                        <div class="search">
                            <p class="search-input">
                                <input name="searches[name/%LIKE%]" type="text"
                                    value="{{ $param['searches']['name/%LIKE%'] ?? '' }}"
                                    placeholder="所有者名を入力">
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
                            {{ $owners->appends(request()->query())->links() }}
                        </div>
                    </div>
                </x-managements.search-form>
                <div class="block-main data-grid owner-data-grid">
                    <div class="head">
                        <p class="order-btn" jsOrderName="name">
                            所有者名
                        </p>
                        <p class="order-btn" jsOrderName="postal_code">
                            郵便番号
                        </p>
                        <p class="order-btn" jsOrderName="address1">
                            住所
                        </p>
                        <p class="order-btn" jsOrderName="home_phone_number">
                            自宅番号
                        </p>
                        <p class="order-btn" jsOrderName="mobile_phone_number">
                            携帯番号
                        </p>
                        <p class="order-btn" jsOrderName="employer_name">
                            勤務先
                        </p>
                        <p class="order-btn"
                            jsOrderName="employer_phone_number">
                            勤務先電話番号
                        </p>
                        <p class="order-btn" jsOrderName="employer_memo">
                            勤務先メモ
                        </p>
                    </div>
                    <div class="contents">
                        @if ($owners->count() > 0)
                            @foreach ($owners as $owner)
                                <div class="line">
                                    <div
                                        onclick="location.href='{{ route('admin.owner.edit', \Crypt::encrypt($owner['id'])) }}'">
                                        <p>{{ $owner->name ?? '' }}
                                        </p>
                                        <p>{{ $owner->postal_code ?? '' }}
                                        </p>
                                        <p>{{ $owner->address1 ?? '' }}
                                        </p>
                                        <p>{{ $owner->home_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $owner->mobile_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $owner->employer_name ?? '' }}
                                        </p>
                                        <p>{{ $owner->employer_phone_number ?? '' }}
                                        </p>
                                        <p>{{ $owner->employer_memo ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="no-data-text">
                                所有者はまだありません
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-managements.main>
</x-managements.container>
