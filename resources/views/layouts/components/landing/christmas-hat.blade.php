{{-- Santa hat perched on the logo, Christmas phase only (see App\Support\FestiveSeason). --}}
@if($festive['is_christmas'] ?? false)
    <svg class="xmas-hat" viewBox="0 0 64 52" aria-hidden="true">
        <path d="M6 40 C10 22 22 6 40 6 C50 6 56 14 58 24 C52 18 46 17 42 20 C40 28 44 36 50 40 Z" fill="#b3121f"/>
        <path d="M40 6 C50 6 56 14 58 24 C54 20 49 19 45 21 C44 14 43 9 40 6 Z" fill="#8c0e18"/>
        <rect x="2" y="37" width="52" height="11" rx="5.5" fill="#fff" stroke="#0a0a0a" stroke-width="1.5"/>
        <circle cx="58" cy="26" r="5.5" fill="#fff" stroke="#0a0a0a" stroke-width="1.5"/>
    </svg>
@endif
