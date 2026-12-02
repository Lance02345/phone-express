{{-- Decorative snowfall. Pass $count (default 28). Positions are deterministic so the markup is cache-friendly. --}}
<div class="xmas-snow" aria-hidden="true">
    @for ($i = 0; $i < ($count ?? 28); $i++)
        @php
            $left = ($i * 37 + 11) % 100;
            $size = 3 + ($i * 7) % 6;
            $duration = 11 + ($i * 13) % 12;
            $delay = -(($i * 17) % 20);
            $sway = (($i % 2) ? 1 : -1) * (10 + ($i * 5) % 22);
            $opacity = 0.45 + (($i * 3) % 5) / 10;
            $rest = 8 + ($i * 29) % 84;
        @endphp
        <i style="left: {{ $left }}%; --s: {{ $size }}px; --d: {{ $duration }}s; --delay: {{ $delay }}s; --sway: {{ $sway }}px; --o: {{ $opacity }}; --rest: {{ $rest }}%;"></i>
    @endfor
</div>
