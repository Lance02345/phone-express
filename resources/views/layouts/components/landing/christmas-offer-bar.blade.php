{{--
    Red Christmas offers strip pinned above the header on every storefront page while the offers are live
    (App\Support\ChristmasOffers::live()). The header and page content move down by its height.
--}}
@php $biggestSaving = \App\Support\ChristmasOffers::biggestSaving(); @endphp
<style>
    .offer-bar { position: fixed; z-index: 1101; top: 0; right: 0; left: 0; display: flex; height: 40px; align-items: center; justify-content: center; gap: .9rem; padding: 0 1rem; overflow: hidden; color: #fff; background: #c8102e; font-size: .78rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; text-decoration: none; }
    .offer-bar:hover { color: #fff; background: #a00d25; }
    .offer-bar__sep { opacity: .5; }
    .offer-bar__deal strong { color: #ffd166; }
    .offer-bar__cta { display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .6rem; color: #c8102e; background: #fff; }
    .offer-bar i.ri-gift-2-fill { font-size: 1rem; animation: offer-bar-wiggle 2.4s ease-in-out infinite; }
    @keyframes offer-bar-wiggle { 0%, 80%, 100% { transform: rotate(0); } 85% { transform: rotate(-14deg); } 90% { transform: rotate(12deg); } 95% { transform: rotate(-6deg); } }
    @media (prefers-reduced-motion: reduce) { .offer-bar i.ri-gift-2-fill { animation: none; } }

    .has-offer-bar .app-header,
    .has-offer-bar .app-sidebar { top: 40px !important; }
    .has-offer-bar .landing-main { padding-top: 40px; }

    @media (max-width: 991.98px) {
        .offer-bar { gap: .6rem; font-size: .7rem; letter-spacing: .03em; }
        .offer-bar__extra { display: none; }
    }
    @media (max-width: 400px) {
        .offer-bar__lead { display: none; }
    }
</style>
<a href="{{ route('pricing', ['offers' => 1]) }}" class="offer-bar" data-analytics-label="Offer bar">
    <i class="ri-gift-2-fill" aria-hidden="true"></i>
    <span class="offer-bar__lead">Christmas price drops</span>
    <span class="offer-bar__sep offer-bar__lead" aria-hidden="true">·</span>
    <span class="offer-bar__deal">@if($biggestSaving)Up to <strong>KES {{ number_format($biggestSaving) }} off</strong>@else Samsung &amp; Pixel deals @endif</span>
    <span class="offer-bar__sep offer-bar__extra" aria-hidden="true">·</span>
    <span class="offer-bar__extra">Samsung &amp; Google Pixel · Free accessories + fast charger</span>
    <span class="offer-bar__cta">Shop offers <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
</a>
