<div class="left-side">
    <p class="left-title">
        <img src="{{ asset('/images/logo.png') }}">
    </p>
    <ul>
        @foreach ($sideList as $value)
            <li @if (request()->routeIs(@$value['routeIs'])) class="select" @endif
                @if (@$value['toggleName']) onclick="changeToggle(this,'side','{{ $value['toggleName'] }}','multi','slide')" @endif>
                @if (@$value['href'])
                    <a href="{{ $value['href'] }}">
                @endif
                <span class="material-icons">{{ $value['icon'] }}</span>
                {{ $value['name'] }}
                @if (@$value['href'])
                    </a>
                @endif
            </li>
            @if (@$value['children'])
                <li class="left-side-sub" {{--  @if (@$sideName !== $value['name']) style="display:none" @endif  --}}
                    jsToggleName="side"
                    jsToggleValue="{{ $value['toggleName'] }}">
                    <ul>
                        @foreach ($value['children'] as $child)
                            <li
                                @if (@$sideSubName == $child['name']) class="select" @endif>
                                <a
                                    href="{{ $child['href'] }}">{{ $child['name'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endif
        @endforeach
    </ul>
</div>
