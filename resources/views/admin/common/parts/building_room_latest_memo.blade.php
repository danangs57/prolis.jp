@php
    $collection = collect($latest_memos ?? []);
    if ($collection->isEmpty()) {
        $fallback =
            $latest_memo ?? ($building_room->latest_display_memo ?? null);
        if ($fallback) {
            $collection = collect([$fallback]);
        }
    }
@endphp
@if ($collection->isEmpty())
    -
@else
    @foreach ($collection as $memo)
        <span class="latest-memo-item" title="{{ $memo->memo_content }}">
            <span class="latest-memo-date">
                {{ $memo->created_at?->format('Y/m/d') }}
            </span>
            @if ($memo->status_type_label)
                <span class="status-type-label"
                    style="border: 1px solid gray;padding: 4px;border-radius: 5px;margin: 0px 5px 0px 5px;">
                    {{ $memo->status_type_label ?? '-' }}
                </span>
            @endif
            <span
                class="latest-memo-content-text">{{ $memo->memo_content }}</span>
        </span>
        @if (!$loop->last)
            <span class="latest-memo-separator">｜</span>
        @endif
    @endforeach
@endif
