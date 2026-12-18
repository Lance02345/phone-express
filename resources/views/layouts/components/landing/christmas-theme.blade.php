{{--
    Christmas touches, layered over the editorial theme only while AppServiceProvider::isChristmasSeason()
    is true (see config/seasonal.php). Keeps the black & white look and adds a single festive red, a
    candy-stripe hairline under the nav, gentle snowfall and the "Christmas offers" teaser styles.
--}}
<style>
    :root { --xmas-red: #b3121f; --xmas-red-dark: #8c0e18; }

    /* Candy-stripe hairline under the fixed nav (header bar on phones, menu bar on desktop). */
    .xmas .app-header,
    .xmas .app-sidebar { border-bottom: 0 !important; }
    .xmas .app-header::after,
    .xmas .app-sidebar::after {
        content: '';
        position: absolute;
        right: 0; bottom: -4px; left: 0;
        height: 4px;
        background: repeating-linear-gradient(-45deg, var(--xmas-red) 0 8px, #fff 8px 16px);
        border-top: 1px solid #0a0a0a;
        pointer-events: none;
    }
    @media (min-width: 992px) { .xmas .app-header::after { display: none; } }
    @media (max-width: 991.98px) { .xmas .app-sidebar::after { display: none; } }

    /* A single red accent on the editorial hero. */
    html[data-look="editorial"] .xmas .hero-kicker::before { background: var(--xmas-red); }
    html[data-look="editorial"] .xmas .hero-kicker:hover { color: var(--xmas-red); }
    html[data-look="editorial"] .xmas .landing-banner .hero-highlight { color: var(--xmas-red); }
    html[data-look="editorial"] .xmas .landing-nav-cta:hover { color: #fff; background: var(--xmas-red); outline-color: var(--xmas-red); }

    /* Snowfall: decorative flakes positioned by the markup, falling behind the content. */
    .xmas-snow { position: absolute; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .xmas-snow i {
        position: absolute;
        top: -12px;
        width: var(--s, 6px);
        height: var(--s, 6px);
        border-radius: 50% !important;
        background: currentColor;
        opacity: var(--o, .7);
        animation: xmas-fall var(--d, 14s) linear var(--delay, 0s) infinite;
    }
    /* The editorial theme squares every corner; flakes stay round. */
    html[data-look="editorial"] .landing-body .xmas-snow i { border-radius: 50% !important; }
    .landing-banner .xmas-snow { color: #d0d0d0; }
    .landing-banner .main-banner-container { position: relative; z-index: 1; }
    @keyframes xmas-fall {
        0%   { transform: translate3d(0, 0, 0); }
        50%  { transform: translate3d(var(--sway, 18px), 50vh, 0); }
        100% { transform: translate3d(0, 105vh, 0); }
    }
    @media (prefers-reduced-motion: reduce) {
        .xmas-snow i { animation: none; top: var(--rest, 40%); }
    }

    /* "Christmas offers coming soon" teaser */
    .xmas-offers { position: relative; overflow: hidden; color: #fff; background: #0a0a0a !important; }
    .xmas-offers .xmas-snow { color: #fff; }
    .xmas-offers .container { position: relative; z-index: 1; }
    .xmas-offers__kicker { display: inline-flex; align-items: center; gap: .75rem; color: #fff; font-size: .7rem; font-weight: 800; letter-spacing: .3em; text-transform: uppercase; }
    .xmas-offers__kicker::before { content: ''; width: 48px; height: 1px; background: var(--xmas-red); }
    .landing-body .xmas-offers h2 { color: #fff !important; }
    .landing-body .xmas-offers h2 em { color: #ff5a64; font-style: italic; }
    .xmas-offers__copy { max-width: 520px; color: rgba(255,255,255,.72); font-size: 1.05rem; line-height: 1.7; }
    .xmas-perks { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem 1.25rem; max-width: 520px; margin: 1.25rem 0 0; padding: 0; list-style: none; }
    .xmas-perks li { display: flex; align-items: center; gap: .55rem; color: #fff; font-size: .9rem; font-weight: 600; }
    .xmas-perks i { color: #ff5a64; font-size: 1.1rem; }
    @media (max-width: 575.98px) { .xmas-perks { grid-template-columns: 1fr; } }

    .xmas-countdown { display: flex; gap: 0; margin-top: 2rem; border: 1px solid rgba(255,255,255,.3); width: fit-content; }
    .xmas-countdown div { min-width: 86px; padding: .85rem 1rem; text-align: center; }
    .xmas-countdown div + div { border-left: 1px solid rgba(255,255,255,.3); }
    .xmas-countdown strong { display: block; font-family: 'Instrument Serif', serif; font-size: 2.4rem; font-weight: 400; line-height: 1; font-variant-numeric: tabular-nums; }
    .xmas-countdown span { color: rgba(255,255,255,.6); font-size: .62rem; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; }
    .xmas-countdown__label { margin-top: .6rem; color: rgba(255,255,255,.55); font-size: .72rem; letter-spacing: .14em; text-transform: uppercase; }

    .xmas-offers__actions .btn { min-height: 52px; display: inline-flex; align-items: center; padding: .8rem 1.25rem; font-size: .74rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .xmas-offers__actions .btn-xmas { color: #fff; background: var(--xmas-red); border: 1px solid var(--xmas-red); }
    .xmas-offers__actions .btn-xmas:hover { color: #fff; background: var(--xmas-red-dark); border-color: var(--xmas-red-dark); }
    .xmas-offers__actions .btn-outline-light { color: #fff; border: 1px solid rgba(255,255,255,.5); }
    .xmas-offers__actions .btn-outline-light:hover { color: #0a0a0a; background: #fff; }

    /* Wrapped "gift" cards hinting at what's coming. */
    .xmas-gifts { display: grid; grid-template-columns: 1.15fr 1fr; gap: 1rem; }
    .xmas-gift {
        position: relative;
        display: flex;
        min-height: 230px;
        flex-direction: column;
        justify-content: flex-end;
        padding: 1.1rem;
        overflow: hidden;
        color: #0a0a0a;
        background: #fff;
        border: 1px solid #fff;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .xmas-gift:hover { transform: translate(-4px, -4px); box-shadow: 6px 6px 0 var(--xmas-red); }
    /* Ribbon: one vertical and one horizontal band, with a bow where they cross. */
    .xmas-gift::before,
    .xmas-gift::after { content: ''; position: absolute; background: var(--xmas-red); }
    .xmas-gift::before { top: 0; bottom: 0; left: 50%; width: 14px; transform: translateX(-50%); }
    .xmas-gift::after { top: 38%; right: 0; left: 0; height: 14px; }
    .xmas-gift__bow { position: absolute; z-index: 1; top: calc(38% - 15px); left: 50%; color: var(--xmas-red-dark); font-size: 2.6rem; line-height: 1; transform: translateX(-50%); }
    .xmas-gift__tag { position: relative; z-index: 1; align-self: flex-start; padding: .5rem .7rem; background: #fff; border: 1px solid #0a0a0a; }
    .xmas-gift__tag small { display: block; color: #6b6b6b; font-size: .6rem; font-weight: 800; letter-spacing: .2em; text-transform: uppercase; }
    .xmas-gift__tag strong { display: block; font-family: 'Instrument Serif', serif; font-size: 1.35rem; font-weight: 400; line-height: 1.1; }
    .xmas-gift--tall { grid-row: span 2; min-height: 100%; }

    @media (max-width: 991.98px) {
        .xmas-gifts { margin-top: 2.5rem; }
    }
    @media (max-width: 575.98px) {
        .xmas-gifts { grid-template-columns: 1fr 1fr; }
        .xmas-gift--tall { grid-row: auto; grid-column: span 2; min-height: 200px; }
        .xmas-gift { min-height: 180px; }
        .xmas-countdown div { min-width: 0; flex: 1; padding: .75rem .5rem; }
        .xmas-countdown { width: 100%; }
        .xmas-countdown strong { font-size: 2rem; }
    }

    /* Santa hat perched on the logo. */
    .xmas .header-logo { position: relative; display: inline-block; }
    .xmas .xmas-hat { position: absolute; z-index: 2; top: -14px; left: -16px; width: 46px; height: auto; transform: rotate(-22deg); pointer-events: none; filter: drop-shadow(0 2px 2px rgba(0,0,0,.12)); }

    .xmas .mobile-brand .xmas-hat { top: -5px; left: -12px; width: 30px; }

    /* Shop page header: snow and the red accent. */
    .xmas .catalogue-hero { position: relative; overflow: hidden; }
    .catalogue-hero .xmas-snow { color: #d0d0d0; }
    html[data-look="editorial"] .xmas .catalogue-eyebrow::before { background: var(--xmas-red); }
    html[data-look="editorial"] .xmas .catalogue-title span { color: var(--xmas-red); }

    /* Accessories as gift ideas. */
    .landing-body .xmas-accent { color: var(--xmas-red); font-style: italic; }
    .accessory-card__media { position: relative; }
    .xmas-gift-tag { position: absolute; z-index: 1; top: .6rem; left: .6rem; display: inline-flex; align-items: center; gap: .3rem; padding: .25rem .5rem; color: #fff; background: var(--xmas-red); font-size: .6rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }

    .landing-body .accessory-card__media .xmas-gift-tag i { color: #fff; font-size: .8rem; opacity: 1; transform: none; }

    .xmas-gift-tag--catalogue { top: auto; bottom: .6rem; }

    /* Gift finder: budget chips that open the shop with its price filter set. */
    .xmas-finder { display: grid; grid-template-columns: minmax(220px, 1fr) 2.6fr; gap: 1.5rem 2.5rem; align-items: center; margin-top: 3.5rem; padding-top: 2.25rem; border-top: 1px solid rgba(255,255,255,.18); }
    html[data-look="editorial"] .landing-body .xmas-offers .xmas-finder__head h3 { margin: 0 0 .35rem; color: #fff !important; font-size: 2.1rem; line-height: 1.05; }
    .xmas-finder__head p { margin: 0; color: rgba(255,255,255,.6); font-size: .92rem; }
    .xmas-finder__chips { display: grid; grid-template-columns: repeat(5, 1fr); gap: .6rem; }
    .xmas-finder__chip { position: relative; display: flex; min-height: 92px; flex-direction: column; justify-content: space-between; gap: .75rem; padding: .85rem .9rem; color: #fff; text-decoration: none; border: 1px solid rgba(255,255,255,.3); transition: background-color .2s ease, border-color .2s ease, color .2s ease; }
    .xmas-finder__chip > i:first-child { color: #ff5a64; font-size: 1.2rem; transition: color .2s ease; }
    .xmas-finder__chip span { font-size: .78rem; font-weight: 800; letter-spacing: .06em; }
    .xmas-finder__go { position: absolute; top: .75rem; right: .75rem; opacity: .45; transition: opacity .2s ease, transform .2s ease; }
    .xmas-finder__chip:hover { color: #0a0a0a; background: #fff; border-color: #fff; }
    .xmas-finder__chip:hover > i:first-child { color: var(--xmas-red); }
    .xmas-finder__chip:hover .xmas-finder__go { opacity: 1; transform: translate(2px, -2px); }
    @media (max-width: 1199.98px) {
        .xmas-finder { grid-template-columns: 1fr; }
    }
    @media (max-width: 767.98px) {
        .xmas-finder__chips { grid-template-columns: repeat(2, 1fr); }
        .xmas-finder__chip:last-child { grid-column: span 2; }
        .xmas-finder__chip { min-height: 78px; }
    }

    /* Festive floating WhatsApp button. */
    .xmas .floating-whatsapp--festive { color: #fff !important; background: var(--xmas-red) !important; border-color: var(--xmas-red) !important; }
    .xmas .floating-whatsapp--festive:hover { background: var(--xmas-red-dark) !important; border-color: var(--xmas-red-dark) !important; }

    /* Gift-wrap hover: cards lift with a red shadow instead of the black one. */
    html[data-look="editorial"] .xmas :is(.category-tile, .phone-card, .catalogue-card, .related-card, .accessory-card, .pairing-card, .new-card):hover { box-shadow: 6px 6px 0 var(--xmas-red) !important; }

    /* Footer greeting. */
    .xmas-footer-greeting { display: flex; align-items: center; justify-content: center; gap: .6rem; margin-bottom: 1.25rem; padding-bottom: 1.25rem; color: #fff; border-bottom: 1px solid rgba(255,255,255,.08); font-family: 'Instrument Serif', serif; font-size: 1.35rem; font-style: italic; text-align: center; }
    .xmas-footer-greeting i { color: #ff5a64; font-size: 1.1rem; font-style: normal; }
</style>
