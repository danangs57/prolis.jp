<div class="sp_m_b_20 container"
    style="flex:1;height: calc(100% - 15px);overflow-y: auto;">
    <p class="sub-title">{{ $contractHomeTitle ?? '成約数ランキング' }}</p>
    <ul class="ranking-list">
        <li
            style="display: flex;align-items: center;line-height: 30px;padding-top:7px">
            <span class="rank-badge"
                style="margin-left: 3px;margin-right: 10px;background-color: white;"></span>
            <span
                style="width: 50px;display: inline-block;text-align: right;margin-right: 10px;padding-top: 4px;">
                成約数
            </span>
            <span
                style="display: inline-block;padding-top: 4px;flex:1;margin-left: 40px;">
                スタッフ名
            </span>
        </li>
        @php
            $rankings = $contractRanking ?? collect();
            $minLoop = 5;
            $maxLoop = max($minLoop, $rankings->count());
        @endphp
        @for ($i = 0; $i < $maxLoop; $i++)
            @php
                $ranking = $rankings[$i] ?? null;
                $total = $ranking
                    ? $ranking->total_contracts ??
                        ($ranking->contract_count ?? 0)
                    : 0;
            @endphp
            <li
                style="display: flex;align-items: center;line-height: 30px;padding-top:7px">
                @if ($i + 1 <= 3)
                    <img src="{{ asset('images/icon/NO' . ($i + 1) . '.svg') }}"
                        alt="NO{{ $i + 1 }}"
                        style="height: 16px; vertical-align: middle; margin-right: 6px;height: 24px;margin-top: -4px;">
                @else
                    <span class="rank-badge"
                        style="margin-left: 3px;margin-right: 10px;">{{ $i + 1 }}</span>
                @endif
                <span
                    style="width: 50px;display: inline-block;text-align: right;margin-right: 10px;padding-top: 4px;">
                    {{ $ranking ? number_format($total) . '件' : '-' }}
                </span>
                <span
                    style="display: inline-block;padding-top: 4px;flex:1;margin-left: 40px;">
                    @if ($ranking)
                        <a class="dummy-link"
                            href="{{ route('admin.building_room.index', [
                                'searches[charge_admin_id]' => $ranking->admin->id,
                                'searches[status_type_id]' =>
                                    \App\Enums\BuildingRoomStatusEnum::CONTRACT->value,
                            ]) }}">
                            {{ $ranking->admin->name }}
                        </a>
                    @else
                        -
                    @endif
                </span>
            </li>
        @endfor
    </ul>
</div>
