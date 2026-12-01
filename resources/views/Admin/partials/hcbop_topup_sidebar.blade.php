@php
    $nav = [
        [
            'route' => 'hcbop.topup-schedule.index',
            'label' => 'TopUp Schedule',
            'match' => ['hcbop.topup-schedule.*'],
        ],
        [
            'route' => 'hcbop.topup-inquiry.index',
            'label' => 'Registration Inquiry',
            'match' => ['hcbop.topup-inquiry.*'],
        ],
    ];
@endphp
<aside class="topup-sidebar">
    <div class="brand">
        <strong>HCBOP Ops</strong>
        <small>TopUp / Inquiry</small>
    </div>
    @foreach($nav as $item)
        @php
            $active = false;
            foreach ($item['match'] as $pattern) {
                if (request()->routeIs($pattern)) {
                    $active = true;
                    break;
                }
            }
        @endphp
        <a href="{{ route($item['route']) }}" class="{{ $active ? 'active' : '' }}">
            {{ $item['label'] }}
        </a>
    @endforeach
</aside>
