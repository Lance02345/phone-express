@php
// Pre-calculate values for better performance
$whatsappBase = 'https://wa.me/254721920545?text=';
$priceDrops = $priceDrops ?? collect();
$biggestSaving = $biggestSaving ?? 0;

// Optimize image paths
$landingImage = asset('Images/iphone18promax-burgundy.jpg');
$aboutImage = asset('Images/phoniana.jpeg');
$logoImage = asset('Images/digital-district-kenya-logo.png');

// Prepare phone data with optimized calculations
$fullPhonesOptimized = $fullPhones->map(function($phone) use ($whatsappBase) {
    $phone->whatsapp_url = $whatsappBase . urlencode("Hello, I am interested in {$phone->name} (Full Payment)");
    $phone->image_url = asset($phone->image_path);
    $phone->image_available = filled($phone->image_path) && is_file(public_path($phone->image_path));
    return $phone;
});

$lipaPhonesOptimized = $lipaPhones->map(function($phone) use ($whatsappBase) {
    $phone->whatsapp_url = $whatsappBase . urlencode("Hello, I am interested in {$phone->name} (Lipa PolePole)");
    $phone->image_url = asset($phone->image_path);
    $phone->image_available = filled($phone->image_path) && is_file(public_path($phone->image_path));
    return $phone;
});
@endphp

@extends('layouts.landing-master')

@section('styles')
    <!-- SWIPERJS CSS - Load after critical content -->
    <link rel="stylesheet" href="{{ asset('build/assets/libs/swiper/swiper-bundle.min.css') }}" media="print" onload="this.media='all'">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@1&family=Manrope:wght@600;700;800&display=swap');

        :root {
            --primary-color: #0a0a0a;
            --primary-dark: #000000;
            --primary-light: #f2f2f2;
            --accent-color: #ffffff;
            --page-bg: #fafafa;
            --surface: #ffffff;
            --ink: #0a0a0a;
            --muted: #6b6b6b;
            --border: #e8e8e8;
        }

        body.landing-body {
            background: var(--page-bg);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }
        h1, h2, h3, h4, h5, h6,
        .landing-banner-heading { font-family: 'Manrope', sans-serif; letter-spacing: -0.035em; }
        .section { padding-block: clamp(4rem, 7vw, 7rem); }
        .section-bg { background: #f4f4f4 !important; }

        .landing-banner {
            min-height: calc(100vh - 84px);
            display: flex;
            align-items: center;
            background:
                radial-gradient(ellipse 45% 60% at 74% 48%, rgba(255, 255, 255, .16), transparent 70%),
                radial-gradient(ellipse 50% 40% at 0% 100%, rgba(255, 255, 255, .05), transparent 70%),
                #000000 !important;
            padding-top: 82px !important;
            position: relative;
            overflow: hidden;
        }
        .landing-banner .section { width: 100%; padding: 3.25rem 0 !important; }
        .landing-body .landing-banner .main-banner-container { padding: 0 1.5rem !important; }
        .landing-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            width: auto;
            height: auto;
            background-color: transparent !important;
background-image:
                linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, #000 30%, transparent 80%);
            mask-image: radial-gradient(ellipse 70% 60% at 50% 40%, #000 30%, transparent 80%);
            opacity: 1;
            pointer-events: none;
        }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .55rem .9rem;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 999px;
            background: rgba(255,255,255,.08);
            color: #e5e5e5;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .1em;
        }
        .hero-kicker::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--accent-color); }
        .landing-body .landing-banner .landing-banner-heading {
            max-width: 760px;
            font-size: clamp(3rem, 5vw, 4.5rem);
            font-weight: 800 !important;
            line-height: 1.04;
            color: #ffffff;
            text-wrap: balance;
            text-shadow: none;
        }
        .hero-highlight { color: #ffffff; font-family: 'Instrument Serif', serif; font-style: italic; font-weight: 400; letter-spacing: -.01em; }
        .hero-copy { max-width: 650px; font-size: 1.12rem; line-height: 1.75; color: rgba(255,255,255,.72); }
        .hero-actions .btn {
            min-height: 54px;
            display: inline-flex;
            align-items: center;
            border-radius: 12px;
            padding: .8rem 1.25rem;
            font-size: .95rem;
            font-weight: 700;
        }
        .hero-actions .btn-primary { background: var(--accent-color) !important; border-color: var(--accent-color) !important; color: #0a0a0a !important; box-shadow: 0 12px 34px rgba(255,255,255,.12); }
        .hero-actions .btn-primary:hover { background: #e5e5e5 !important; transform: translateY(-2px); }
        .hero-actions .btn-outline-light { border-color: rgba(255,255,255,.28) !important; background: rgba(255,255,255,.04); }
        .hero-trust { display: flex; flex-wrap: wrap; gap: .7rem 1.4rem; color: rgba(255,255,255,.74); font-size: .88rem; }
        .hero-trust span { display: inline-flex; align-items: center; gap: .45rem; }
        .hero-trust i { color: #ffffff; font-size: 1rem; }
        .hero-visual { position: relative; padding: 10px 12px 10px 24px; }
        .hero-photo-frame {
            position: relative;
            overflow: hidden;
            min-height: 460px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 28px;
            background: rgba(255,255,255,.08);
            box-shadow: 0 0 0 8px rgba(255,255,255,.04), 0 40px 120px rgba(255,255,255,.1);
        }
        .hero-photo-frame img { width: 100%; height: 460px; padding: 1.75rem 1.5rem; object-fit: contain; object-position: center; background: #fff; }
        .hero-photo-frame::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 55%, rgba(0,0,0,.5)); }
        .hero-price-card {
            position: absolute;
            z-index: 3;
            left: -4px;
            bottom: 34px;
            padding: 1rem 1.1rem;
            width: 210px;
            text-align: left;
            background: rgba(255,255,255,.96);
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(0,0,0,.2);
        }
        .hero-price-card small { color: var(--muted); }
        .hero-price-card strong { display: block; color: var(--ink); font-family: 'Manrope', sans-serif; font-size: 1.05rem; }
        .hero-rating { position: absolute; z-index: 3; right: -2px; top: 34px; padding: .65rem .85rem; border-radius: 999px; background: #fff; color: var(--ink); font-weight: 700; box-shadow: 0 14px 35px rgba(0,0,0,.18); }
        .hero-rating i { color: var(--ink); }

        .landing-section-heading {
            display: inline-block;
            color: var(--muted) !important;
            font-weight: 800;
            letter-spacing: .14em;
        }
        .landing-section-heading::before { background-image: linear-gradient(to right, #0a0a0a, rgba(10,10,10,.1)) !important; opacity: .85 !important; }
        .section-intro { max-width: 680px; margin-inline: auto; }
        .section-intro h2, .section-intro h3 { font-size: clamp(2rem, 3.2vw, 3rem); line-height: 1.12; }
        .category-grid { margin-top: 2.25rem; }
        .category-tile { position: relative; display: flex; min-height: 210px; padding: 1.5rem; overflow: hidden; color: var(--ink); text-align: left; text-decoration: none; background: #fff; border: 1px solid var(--border); border-radius: 20px; box-shadow: 0 12px 38px rgba(0,0,0,.05); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .category-tile:hover { color: var(--ink); transform: translateY(-5px); border-color: #cfcfcf; box-shadow: 0 22px 50px rgba(0,0,0,.1); }
        .category-tile--dark { color: #fff; background: linear-gradient(145deg, #0a0a0a, #262626); border-color: transparent; }
        .category-tile--dark:hover { color: #fff; }
        .category-tile--dark h4 { color: #fff !important; }
        .category-tile--light { background: linear-gradient(145deg, #f7f7f7, #e6e6e6); }
        .category-tile__content { position: relative; z-index: 2; display: flex; flex-direction: column; align-items: flex-start; }
        .category-tile__count { padding: .35rem .65rem; border-radius: 999px; background: rgba(0,0,0,.06); color: var(--ink); font-size: .72rem; font-weight: 800; }
        .category-tile--dark .category-tile__count { color: #f5f5f5; background: rgba(255,255,255,.1); }
        .category-tile h4 { margin: auto 0 .25rem; font-size: 1.5rem; }
        .category-tile__link { font-size: .82rem; font-weight: 700; opacity: .72; }
        .category-tile__icon { position: absolute; right: 1.25rem; top: 1.3rem; font-size: 4.75rem; opacity: .1; transform: rotate(-8deg); }
        .text-fixed-white {
            color: #ffffff !important;
        }

        /* New arrivals */
        .new-arrivals__kicker { color: #0a0a0a; font-size: .72rem; font-weight: 800; letter-spacing: .3em; text-transform: uppercase; }
        .new-arrivals__copy { max-width: 620px; margin: 0 auto; color: #444; font-size: 1.05rem; }
        .new-arrivals__grid { margin-top: 2.5rem; }
        /* Christmas price drops */
        .btn-offer { color: #fff !important; background: #c8102e !important; border: 1px solid #c8102e !important; }
        .btn-offer:hover { color: #fff !important; background: #a00d25 !important; border-color: #a00d25 !important; }
        .hero-save { color: #c8102e; white-space: nowrap; }
        a.hero-price-card--offer { color: var(--ink); border: 2px solid #c8102e !important; }
        .hero-price-card--offer small { color: #c8102e !important; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; font-size: .62rem; }
        .hero-price-card--offer strong { margin: .2rem 0 .35rem; font-size: .92rem !important; line-height: 1.25; }
        .hero-price-card__was { margin-right: .4rem; color: #8a8a8a; font-size: .82rem; font-weight: 700; text-decoration: line-through; text-decoration-color: #c8102e; text-decoration-thickness: 2px; }
        .hero-price-card__was { display: block; }
        .hero-price-card__now { display: block; color: #c8102e; font-size: 1.35rem; font-weight: 800; line-height: 1.1; }
        .price-drops { background: #fff5f6 !important; border-top: 4px solid #c8102e; border-bottom: 4px solid #c8102e; }
        .price-drops__head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.25rem; margin-bottom: 2rem; text-align: left; }
        .price-drops__kicker { display: inline-flex; align-items: center; gap: .45rem; margin-bottom: .6rem; color: #c8102e; font-size: .74rem; font-weight: 800; letter-spacing: .22em; text-transform: uppercase; }
        .landing-body .price-drops h2 { margin: 0; color: #0a0a0a !important; font-size: clamp(2rem, 4vw, 3.2rem); line-height: 1.05; }
        .landing-body .price-drops h2 em { color: #c8102e; font-style: italic; }
        .drop-card { position: relative; display: flex; height: 100%; flex-direction: column; color: #0a0a0a; text-align: left; text-decoration: none; background: #fff; border: 1px solid #0a0a0a; transition: transform .25s ease, box-shadow .25s ease; }
        .drop-card:hover { color: #0a0a0a; transform: translate(-4px, -4px); box-shadow: 6px 6px 0 #c8102e; }
        .drop-card__flag { position: absolute; z-index: 2; top: .75rem; right: .75rem; padding: .45rem .65rem; color: #fff; background: #c8102e; font-size: .66rem; font-weight: 800; line-height: 1.1; letter-spacing: .06em; text-align: center; text-transform: uppercase; transform: rotate(4deg); box-shadow: 0 8px 18px rgba(200,16,46,.35); }
        .drop-card__flag strong { display: block; color: #ffd166; font-size: 1rem; letter-spacing: 0; }
        .drop-card__media { display: grid; aspect-ratio: 1 / 1; place-items: center; padding: 1.25rem; background: #f4f4f4; }
        .drop-card__media img { width: 100%; height: 100%; object-fit: contain; mix-blend-mode: multiply; }
        .drop-card__body { display: flex; flex: 1; flex-direction: column; padding: 1rem 1.1rem 1.15rem; }
        .drop-card__brand { color: #737373; font-size: .66rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .landing-body .drop-card__name { margin: .3rem 0 .6rem; color: #0a0a0a !important; font-family: 'Manrope', sans-serif !important; font-size: 1rem !important; font-weight: 800; line-height: 1.3; letter-spacing: -.01em; }
        .drop-card__was { margin-top: auto; color: #8a8a8a; font-size: .9rem; font-weight: 700; text-decoration: line-through; text-decoration-color: #c8102e; text-decoration-thickness: 2px; }
        .drop-card__now { color: #c8102e; font-family: 'Manrope', sans-serif; font-size: 1.45rem; font-weight: 800; letter-spacing: -.02em; }
        .drop-card__perk { margin-top: .5rem; color: #404040; font-size: .72rem; font-weight: 700; }
        .drop-card__perk i { color: #c8102e; }
        .price-drops__perks { display: flex; flex-wrap: wrap; justify-content: center; gap: .6rem 2rem; margin: 2rem 0 0; padding: 0; list-style: none; font-size: .9rem; font-weight: 700; }
        .price-drops__perks i { margin-right: .4rem; color: #c8102e; }
        @media (max-width: 575.98px) {
            .drop-card__flag { top: .45rem; right: .45rem; padding: .3rem .45rem; font-size: .56rem; }
            .drop-card__flag strong { font-size: .8rem; }
            .drop-card__body { padding: .75rem .7rem .85rem; }
            .landing-body .drop-card__name { font-size: .84rem !important; }
            .drop-card__now { font-size: 1.15rem; }
            .drop-card__perk { display: none; }
            .price-drops__head .btn { width: 100%; justify-content: center; }
        }

        .new-card { display: flex; height: 100%; flex-direction: column; color: #0a0a0a; text-align: left; text-decoration: none; background: #fff; border: 1px solid #0a0a0a; transition: transform .25s ease, box-shadow .25s ease; }
        .new-card:hover { color: #0a0a0a; transform: translate(-4px, -4px); box-shadow: 6px 6px 0 #0a0a0a; }
        .new-card__media { display: grid; aspect-ratio: 1 / 1; place-items: center; padding: 1.25rem; background: #f4f4f4; }
        .new-card__media img { width: 100%; height: 100%; object-fit: contain; mix-blend-mode: multiply; }
        .new-card__body { display: flex; flex: 1; flex-direction: column; padding: 1.1rem 1.25rem 1.25rem; }
        .new-card__tag { color: #525252; font-size: .68rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .landing-body #new-arrivals .new-card__name { margin: .35rem 0 .5rem; color: #0a0a0a !important; font-size: 1.9rem; line-height: 1.1; }
        .new-card__price { font-size: 1.05rem; font-weight: 800; }
        .new-card__price small { color: #737373; font-size: .72rem; font-weight: 700; }
        .new-card__cta { display: flex; align-items: center; justify-content: space-between; margin-top: 1rem; padding: .75rem .9rem; color: #fff; background: #0a0a0a; font-size: .74rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }

        /* Accessories & wearables */
        .accessory-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1.5rem; text-align: left; }
        .accessory-head .section-intro { margin: 0; }
        .accessory-head__links { display: flex; flex-wrap: wrap; gap: .5rem; }
        .accessory-pill { display: inline-flex; align-items: center; gap: .45rem; padding: .7rem 1rem; color: var(--ink); background: #fff; border: 1px solid var(--border); border-radius: 999px; font-size: .85rem; font-weight: 800; text-decoration: none; transition: .2s ease; }
        .accessory-pill small { color: var(--muted); font-size: .72rem; font-weight: 700; }
        .accessory-pill:hover { color: #fff; background: #0a0a0a; border-color: #0a0a0a; }
        .accessory-pill:hover small { color: rgba(255,255,255,.6); }
        .accessory-pill i { font-size: 1.05rem; }
        .accessory-strip { display: grid; grid-auto-columns: minmax(220px, 1fr); grid-auto-flow: column; gap: 1rem; margin: 2.25rem -.75rem 0; padding: .75rem .75rem 1.25rem; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: thin; text-align: left; }
        .accessory-card { display: flex; flex-direction: column; padding: .65rem; color: var(--ink); background: #fff; border: 1px solid var(--border); border-radius: 18px; box-shadow: 0 10px 30px rgba(0,0,0,.045); text-decoration: none; scroll-snap-align: start; transition: transform .25s ease, box-shadow .25s ease; }
        .accessory-card:hover { color: var(--ink); transform: translateY(-4px); box-shadow: 0 20px 44px rgba(0,0,0,.1); }
        .accessory-card__media { display: grid; aspect-ratio: 1 / 1; place-items: center; overflow: hidden; background: #f4f4f4; border-radius: 13px; }
        .accessory-card__media img { width: 100%; height: 100%; padding: 1rem; object-fit: contain; mix-blend-mode: multiply; }
        .accessory-card__media i { color: #b0b0b0; font-size: 2.6rem; }
        .accessory-card__body { padding: .85rem .35rem .3rem; }
        .accessory-card__meta { color: var(--muted); font-size: .66rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .accessory-card__name { margin: .3rem 0 .45rem; font-size: .95rem; font-weight: 800; line-height: 1.35; }
        .accessory-card__price { font-size: 1.02rem; font-weight: 800; }
        .accessory-card__price small { color: var(--muted); font-size: .7rem; font-weight: 700; }
        .accessory-banner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1rem; padding: 1.25rem 1.5rem; color: #fff; text-align: left; background: linear-gradient(135deg, #0a0a0a, #2a2a2a); border-radius: 18px; }
        .accessory-banner strong { display: block; font-size: 1.1rem; }
        .accessory-banner span { color: rgba(255,255,255,.7); font-size: .88rem; }
        .accessory-banner a { display: inline-flex; align-items: center; gap: .4rem; padding: .75rem 1.1rem; color: #0a0a0a; background: #fff; border-radius: 12px; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .accessory-banner a:hover { color: #0a0a0a; background: #e9e9e9; }
        @media (max-width: 575.98px) {
            .accessory-strip { grid-auto-columns: 62%; }
            .accessory-pill { flex: 1 1 auto; justify-content: center; }
        }
        .landing-body .section h2, .landing-body .section h3 { color: var(--ink); font-weight: 800 !important; }
        .landing-body .text-muted { color: var(--muted) !important; }
        .category-filter { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: .55rem; box-shadow: 0 8px 30px rgba(0,0,0,.04); }
        .category-btn { border: 0 !important; border-radius: 10px !important; color: #404040 !important; padding: .75rem 1rem; }
        .category-btn.active, .category-btn:hover { background: var(--primary-color) !important; color: #fff !important; }
        .phone-card {
            background: #fff;
            transition: transform .25s ease, box-shadow .25s ease;
            border: 1px solid var(--border) !important;
            box-shadow: 0 10px 35px rgba(0,0,0,.05);
            border-radius: 20px !important;
            overflow: hidden;
            padding: .75rem !important;
            text-align: left !important;
        }
        .phone-card img { width: 100%; height: 250px !important; padding: 1rem; margin-bottom: 1rem !important; background: #f5f5f5; border-radius: 14px !important; object-fit: contain !important; }
        .phone-card:hover { transform: translateY(-6px); box-shadow: 0 22px 50px rgba(0,0,0,.1); }
        .phone-card__body { display: flex; flex: 1; flex-direction: column; padding: .25rem .5rem .5rem; }
        .phone-card__meta { color: var(--muted); font-size: .7rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .phone-card__name { min-height: 2.6rem; margin: .45rem 0 .8rem; font-size: 1rem; line-height: 1.35; }
        .phone-card__name a { color: var(--ink); }
        .phone-card__name a:hover { color: var(--muted); }
        .phone-card__price { margin: 0; color: var(--ink); font-family: 'Manrope', sans-serif; font-size: 1.35rem; font-weight: 800; letter-spacing: -.03em; }
        .phone-card__action { display: flex; align-items: center; justify-content: space-between; margin-top: 1rem; padding: .8rem .9rem; border-radius: 11px; background: var(--primary-light); color: var(--primary-color); font-size: .86rem; font-weight: 800; }
        .phone-card__action:hover { background: var(--primary-color); color: #fff; }
        .dashboard-image-placeholder { display: grid; width: 100%; height: 250px; margin-bottom: 1rem; place-items: center; color: #8a8a8a; text-align: center; background: #f4f4f4; border-radius: 14px; }
        .dashboard-image-placeholder i { display: block; margin-bottom: .4rem; color: #b0b0b0; font-size: 2.4rem; }
        .dashboard-image-placeholder span { font-size: .75rem; font-weight: 700; }
        #testimonials { background: #fff !important; }
        .about-photo { width: 100%; height: 500px; object-fit: cover; border-radius: 24px !important; box-shadow: 0 24px 60px rgba(0,0,0,.12); }
        /* Out-ranks the template's `.landing-body .customize-image img { width: 30.5rem }` (488px), which overflowed phone viewports. */
        .landing-body .customize-image .about-photo { width: 100%; max-width: 100%; }
        .floating-whatsapp { position: fixed; z-index: 999; right: 22px; bottom: 22px; display: inline-flex; align-items: center; gap: .55rem; padding: .85rem 1rem; color: #fff; background: #0a0a0a; border: 1px solid rgba(255,255,255,.14); border-radius: 999px; box-shadow: 0 16px 38px rgba(0,0,0,.3); font-weight: 800; text-decoration: none; }
        .floating-whatsapp:hover { color: #fff; background: #262626; transform: translateY(-2px); }
        /* Keep the template's back-to-top button above the WhatsApp button rather than on top of it. */
        .landing-body .scrollToTop { bottom: 88px !important; }
        .stat-card, .testimonial-card, .contact-card, .landing-missions { border: 1px solid var(--border) !important; border-radius: 18px !important; box-shadow: 0 10px 34px rgba(0,0,0,.04) !important; }
        .alert-info { color: #262626; background: #f4f4f4; border-color: #e5e5e5; border-radius: 14px; }
        .accordion-item { margin-bottom: .75rem; overflow: hidden; border: 1px solid var(--border) !important; border-radius: 14px !important; }
        .accordion-button { font-weight: 700; }
        .accordion-button:not(.collapsed) { color: var(--primary-color); background: var(--primary-light); box-shadow: none; }
        .form-control { border-color: var(--border); border-radius: 10px; padding: .75rem .9rem; }
        .landing-footer { background: #0a0a0a !important; }
        .deferred-styles {
            display: none;
        }

        @media (max-width: 768px) {
            .landing-banner { min-height: auto; padding-top: 100px !important; }
            .landing-body .landing-banner .landing-banner-heading { font-size: clamp(2.65rem, 12vw, 4rem); }
            .hero-photo-frame, .hero-photo-frame img { min-height: 420px; height: 420px; }
            .hero-visual { margin-top: 2rem; padding-inline: 8px; }
            .hero-price-card { left: -4px; }
            .floating-element {
                display: none;
            }
        }
        @media (max-width: 576px) {
            .section { padding-block: 4rem; }
            .hero-actions { display: grid !important; }
            .hero-actions .btn { justify-content: center; width: 100%; }
            .hero-photo-frame, .hero-photo-frame img { min-height: 350px; height: 350px; }
            .about-photo { height: 340px; }
            .floating-whatsapp span { display: none; }
        }
    </style>
    
    <noscript>
        <style>
            .phone-card:hover { transform: none; }
            .floating-animation { animation: none; }
        </style>
    </noscript>
@endsection

@section('content')
    <!-- Start:: Section-1 -->
    <div class="landing-banner" id="home">
        @if($isChristmasSeason ?? false)
            @include('layouts.components.landing.christmas-snow', ['count' => 26])
        @endif
        <section class="section">
            <div class="container main-banner-container pb-lg-0">
                <div class="row align-items-center g-5">
                    <div class="col-xl-7 col-lg-7">
                        <div class="py-lg-5 position-relative">
                            <div class="mb-4">
                                @if($isChristmasSeason ?? false)
                                    <a href="#christmas-offers" class="hero-kicker text-decoration-none">{{ strtoupper($festive['kicker'] . ' · ' . $festive['offers'] . ' ' . $festive['status']) }}</a>
                                @elseif($newArrivals->isNotEmpty())
                                    <a href="#new-arrivals" class="hero-kicker text-decoration-none">NEW: IPHONE 18 &amp; IPHONE DUO, AVAILABLE NOW</a>
                                @else
                                    <span class="hero-kicker">PHONES MADE ACCESSIBLE</span>
                                @endif
                            </div>
                            @if($priceDrops->isNotEmpty())
                                <h1 class="landing-banner-heading mb-4">
                                    Christmas prices, <span class="hero-highlight">slashed.</span>
                                </h1>
                                <p class="hero-copy mb-4">
                                    Samsung Galaxy and Google Pixel flagships, up to <strong class="hero-save">KES {{ number_format($biggestSaving) }} off</strong>. Clean Grade A+++ 5G units with 6 months warranty, free accessories and a super-fast charger.
                                </p>
                            @else
                                <h1 class="landing-banner-heading mb-4">
                                    Your next phone, <span class="hero-highlight">made affordable.</span>
                                </h1>
                                <p class="hero-copy mb-4">
                                    Shop genuine smartphones at competitive prices, explore flexible payment options, and confirm delivery with our team.
                                </p>
                            @endif
                            <div class="hero-actions d-flex flex-wrap gap-3">
                                @if($priceDrops->isNotEmpty())
                                    <a href="{{ route('pricing', ['offers' => 1]) }}" class="btn btn-offer">
                                        Shop Christmas offers <i class="ri-arrow-right-line ms-2"></i>
                                    </a>
                                @else
                                    <a href="{{ route('pricing') }}" class="btn btn-primary">
                                        Explore phones <i class="ri-arrow-right-line ms-2"></i>
                                    </a>
                                @endif
                                <a href="{{ $whatsappBase . urlencode('Hello Digital District Kenya, I would like help choosing a phone.') }}" target="_blank" rel="noopener" class="btn btn-outline-light">
                                    <i class="ri-whatsapp-line me-2"></i> Talk to us
                                </a>
                            </div>
                            <div class="hero-trust mt-4 pt-2">
                                <span><i class="ri-shield-check-line"></i> Quality checked</span>
                                <span><i class="ri-bank-card-line"></i> Flexible payments</span>
                                <span><i class="ri-truck-line"></i> Delivery options</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5">
                        <div class="hero-visual">
                            <div class="hero-photo-frame">
                                @if(($heroDrop = $priceDrops->first()) && filled($heroDrop->image_path) && is_file(public_path($heroDrop->image_path)))
                                    <img src="{{ asset($heroDrop->image_path) }}" alt="{{ $heroDrop->label }}, on Christmas offer" width="779" height="930" fetchpriority="high">
                                @else
                                <img src="{{ $landingImage }}" alt="iPhone 18 Pro Max in burgundy, front and back" width="779" height="930" fetchpriority="high">
                                @endif
                            </div>
                            <div class="hero-rating"><i class="ri-star-fill me-1"></i> Trusted locally</div>
                            @if($topDrop = $priceDrops->first())
                                <a href="{{ route('phones.show', $topDrop) }}" class="hero-price-card hero-price-card--offer text-decoration-none">
                                    <small>Christmas price drop</small>
                                    <strong>{{ $topDrop->label }}</strong>
                                    <span class="hero-price-card__was">KES {{ number_format(\App\Support\ChristmasOffers::was($topDrop)) }}</span>
                                    <span class="hero-price-card__now">KES {{ number_format($topDrop->price) }}</span>
                                </a>
                            @else
                                <div class="hero-price-card">
                                    <small>Need help choosing?</small>
                                    <strong>Tell us your budget</strong>
                                    <span class="text-success fs-12">We’ll find your best match</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- End:: Section-1 -->

    @if($priceDrops->isNotEmpty())
        <!-- Start:: Christmas Price Drops -->
        <section class="section price-drops" id="price-drops">
            <div class="container">
                <div class="price-drops__head">
                    <div>
                        <p class="price-drops__kicker"><i class="ri-gift-2-fill"></i> Christmas price drops</p>
                        <h2>Prices slashed, <em>while stocks last.</em></h2>
                    </div>
                    <a href="{{ route('pricing', ['offers' => 1]) }}" class="btn btn-offer">See all Christmas offers <i class="ri-arrow-right-line ms-2"></i></a>
                </div>
                <div class="row g-3">
                    @foreach($priceDrops as $drop)
                        @php $dropWas = \App\Support\ChristmasOffers::was($drop); @endphp
                        <div class="col-xl-3 col-lg-4 col-6">
                            <a href="{{ route('phones.show', $drop) }}" class="drop-card">
                                <span class="drop-card__flag">Save<strong>KES {{ number_format($dropWas - $drop->price) }}</strong></span>
                                <div class="drop-card__media">
                                    @if(filled($drop->image_path) && is_file(public_path($drop->image_path)))
                                        <img src="{{ asset($drop->image_path) }}" alt="{{ $drop->label }}" loading="lazy">
                                    @else
                                        <i class="ri-smartphone-line fs-1 text-muted"></i>
                                    @endif
                                </div>
                                <div class="drop-card__body">
                                    <span class="drop-card__brand">{{ $drop->product->brand->name }}</span>
                                    <p class="drop-card__name">{{ $drop->label }}</p>
                                    <span class="drop-card__was">KES {{ number_format($dropWas) }}</span>
                                    <span class="drop-card__now">KES {{ number_format($drop->price) }}</span>
                                    <span class="drop-card__perk"><i class="ri-gift-line"></i> Free accessories + fast charger</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <ul class="price-drops__perks">
                    @foreach(\App\Support\ChristmasOffers::perks() as [$icon, $perk])
                        <li><i class="{{ $icon }}"></i>{{ $perk }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
        <!-- End:: Christmas Price Drops -->
    @endif

    @if($isChristmasSeason ?? false)
        @php
            $offersLive = $festive['offers_live'];
            // Budget chips link to the shop's existing price filters (PagesController::PRICE_RANGES).
            $giftBudgets = [
                ['0-20000', 'Under KES 20K', 'ri-gift-line'],
                ['20000-50000', 'KES 20K – 50K', 'ri-headphone-line'],
                ['50000-100000', 'KES 50K – 100K', 'ri-smartphone-line'],
                ['100000-200000', 'KES 100K – 200K', 'ri-macbook-line'],
                ['200000+', 'KES 200K+', 'ri-vip-crown-line'],
            ];
        @endphp
        <!-- Start:: Christmas Offers Teaser -->
        <section class="section xmas-offers" id="christmas-offers">
            @include('layouts.components.landing.christmas-snow', ['count' => 34])
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <p class="xmas-offers__kicker mb-3">{{ $festive['section_kicker'] }}</p>
                        @if($offersLive)
                            <h2 class="mb-3">{{ $festive['offers'] }}, <em>now live.</em></h2>
                            <p class="xmas-offers__copy">Your dream phone just got more affordable. The flagship experience, with Samsung Galaxy and Google Pixel at updated prices, while stocks last.</p>
                            <ul class="xmas-perks" aria-label="Included with every offer phone">
                                <li><i class="ri-shield-star-line"></i> Clean Grade A+++ 5G units</li>
                                <li><i class="ri-file-shield-2-line"></i> 6 months warranty</li>
                                <li><i class="ri-gift-line"></i> Free accessories</li>
                                <li><i class="ri-flashlight-line"></i> Super-fast charger included</li>
                            </ul>
                        @else
                            <h2 class="mb-3">{{ $festive['offers'] }}, <em>coming soon.</em></h2>
                            <p class="xmas-offers__copy">We're {{ $festive['is_christmas'] ? 'wrapping up festive' : 'lining up new-year' }} deals on phones, accessories and Lipa PolePole plans. Be the first to know when they drop.</p>
                        @endif

                        <div class="xmas-countdown" data-xmas-countdown="{{ $festive['countdown'] }}" data-done="{{ $festive['countdown_done'] }}">
                            <div><strong data-unit="days">--</strong><span>Days</span></div>
                            <div><strong data-unit="hours">--</strong><span>Hours</span></div>
                            <div><strong data-unit="minutes">--</strong><span>Mins</span></div>
                        </div>
                        <p class="xmas-countdown__label" data-xmas-countdown-label>{{ $festive['countdown_label'] }}</p>

                        <div class="xmas-offers__actions d-flex flex-wrap gap-3 mt-4">
                            @if($offersLive)
                                <a href="{{ route('pricing', ['offers' => 1]) }}" class="btn btn-xmas">All Christmas offers <i class="ri-arrow-right-line ms-2"></i></a>
                                <a href="{{ route('pricing', ['offers' => 1, 'brand' => 'Samsung']) }}" class="btn btn-outline-light">Samsung</a>
                                <a href="{{ route('pricing', ['offers' => 1, 'brand' => 'Google']) }}" class="btn btn-outline-light">Google Pixel</a>
                                <a href="{{ $whatsappBase . urlencode("Hello Digital District Kenya, I would like to ask about your {$festive['offers']}.") }}" target="_blank" rel="noopener" class="btn btn-outline-light" data-analytics-label="Festive offers enquiry">
                                    <i class="ri-whatsapp-line me-2"></i> Ask on WhatsApp
                                </a>
                            @else
                                <a href="{{ $whatsappBase . urlencode("Hello Digital District Kenya, please notify me when your {$festive['offers']} go live.") }}" target="_blank" rel="noopener" class="btn btn-xmas" data-analytics-label="Festive offers notify me">
                                    <i class="ri-whatsapp-line me-2"></i> Notify me on WhatsApp
                                </a>
                                <a href="{{ route('pricing') }}" class="btn btn-outline-light">Shop phones now</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="xmas-gifts" aria-hidden="true">
                            <div class="xmas-gift xmas-gift--tall">
                                <span class="xmas-gift__bow"><i class="ri-gift-2-fill"></i></span>
                                <span class="xmas-gift__tag"><small>{{ $offersLive ? 'From KES 22,000' : 'Unwrapping soon' }}</small><strong>{{ $offersLive ? 'Samsung Galaxy' : 'Phone deals' }}</strong></span>
                            </div>
                            <div class="xmas-gift">
                                <span class="xmas-gift__tag"><small>{{ $offersLive ? 'From KES 70,000' : 'Unwrapping soon' }}</small><strong>{{ $offersLive ? 'Google Pixel' : 'Accessories' }}</strong></span>
                            </div>
                            <div class="xmas-gift">
                                <span class="xmas-gift__tag"><small>{{ $offersLive ? 'With every phone' : 'Unwrapping soon' }}</small><strong>{{ $offersLive ? 'Free accessories' : 'Lipa PolePole' }}</strong></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="xmas-finder">
                    <div class="xmas-finder__head">
                        <h3>{{ $festive['gift_finder_title'] }}</h3>
                        <p>{{ $festive['gift_finder_copy'] }}</p>
                    </div>
                    <div class="xmas-finder__chips">
                        @foreach($giftBudgets as [$range, $label, $icon])
                            <a href="{{ route('pricing', ['price_range' => $range]) }}" class="xmas-finder__chip">
                                <i class="{{ $icon }}"></i><span>{{ $label }}</span><i class="ri-arrow-right-up-line xmas-finder__go"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <!-- End:: Christmas Offers Teaser -->
    @endif

    <!-- Start:: New Arrivals Section -->
    @if($newArrivals->isNotEmpty())
        <section class="section text-center" id="new-arrivals">
            <div class="container">
                <p class="new-arrivals__kicker mb-3">Just landed</p>
                <h2 class="mb-3">iPhone 18 and iPhone Duo. Available now.</h2>
                <p class="new-arrivals__copy">The newest iPhones are here, in E-SIM and physical SIM models. Choose yours and message our team to order.</p>
                <div class="row g-3 justify-content-center new-arrivals__grid">
                    @foreach($newArrivals as $arrival)
                        <div class="col-lg-4 col-md-6">
                            <a href="{{ route('phones.show', $arrival) }}" class="new-card">
                                <div class="new-card__media">
                                    @if(filled($arrival->image_path) && is_file(public_path($arrival->image_path)))
                                        <img src="{{ asset($arrival->image_path) }}" alt="{{ $arrival->product->name }}" loading="lazy">
                                    @else
                                        <i class="ri-smartphone-line fs-1 text-muted"></i>
                                    @endif
                                </div>
                                <div class="new-card__body">
                                    <span class="new-card__tag">New · Available now</span>
                                    <h3 class="new-card__name">{{ $arrival->product->name }}</h3>
                                    <span class="new-card__price"><small>From</small> KES {{ number_format($arrival->price) }}</span>
                                    <span class="new-card__cta"><span>Choose yours</span><i class="ri-arrow-right-line"></i></span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    <!-- End:: New Arrivals Section -->

    <!-- Start:: Categories Section -->
    <section class="section section-bg" id="categories">
        <div class="container text-center">
            <div class="section-intro">
                <p class="fs-12 fw-semibold text-success mb-2"><span class="landing-section-heading">SHOP BY CATEGORY</span></p>
                <h3 class="fw-semibold mb-3">Find the right device, faster.</h3>
                <p class="text-muted fs-15 mb-0">Browse phones, MacBooks, tablets, watches, audio and accessories from our complete collection.</p>
            </div>
            <div class="row g-4 category-grid">
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('pricing', ['brand' => 'Apple', 'category' => 'Smartphones']) }}" class="category-tile category-tile--dark">
                        <div class="category-tile__content"><span class="category-tile__count">{{ $categories['iphone'] ?? 0 }} MODELS</span><h4>Apple iPhone</h4><span class="category-tile__link">Browse iPhones <i class="ri-arrow-right-line ms-1"></i></span></div>
                        <i class="ri-apple-fill category-tile__icon"></i>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('pricing', ['brand' => 'Samsung']) }}" class="category-tile category-tile--light">
                        <div class="category-tile__content"><span class="category-tile__count">{{ $categories['samsung'] ?? 0 }} MODELS</span><h4>Samsung Galaxy</h4><span class="category-tile__link">Browse Samsung <i class="ri-arrow-right-line ms-1"></i></span></div>
                        <i class="ri-android-fill category-tile__icon"></i>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('pricing', ['brand' => 'Apple', 'category' => 'Laptops']) }}" class="category-tile category-tile--dark">
                        <div class="category-tile__content"><span class="category-tile__count">{{ $categories['macbook'] ?? 0 }} MODELS</span><h4>Apple MacBook</h4><span class="category-tile__link">Browse MacBooks <i class="ri-arrow-right-line ms-1"></i></span></div>
                        <i class="ri-macbook-line category-tile__icon"></i>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('pricing') }}" class="category-tile">
                        <div class="category-tile__content"><span class="category-tile__count">{{ $categories['all'] ?? 0 }} PRODUCTS</span><h4>All products</h4><span class="category-tile__link">View collection <i class="ri-arrow-right-line ms-1"></i></span></div>
                        <i class="ri-smartphone-line category-tile__icon"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- End:: Categories Section -->

    <!-- Start:: Accessories Section -->
    @php
        $accessoryLinks = [
            'Audio' => ['AirPods & Buds', 'ri-headphone-line', $categories['audio'] ?? 0],
            'Watches' => ['Smartwatches', 'ri-time-line', $categories['watches'] ?? 0],
            'Accessories' => ['Pencils, keyboards & more', 'ri-keyboard-line', $categories['accessories'] ?? 0],
        ];
    @endphp
    <section class="section" id="accessories">
        <div class="container">
            <div class="accessory-head">
                <div class="section-intro">
                    <p class="fs-12 fw-semibold text-success mb-2"><span class="landing-section-heading">{!! ($isChristmasSeason ?? false) ? 'GIFT IDEAS · ACCESSORIES &amp; WEARABLES' : 'ACCESSORIES &amp; WEARABLES' !!}</span></p>
                    <h3 class="fw-semibold mb-3">{!! ($isChristmasSeason ?? false) ? 'Gifts they&rsquo;ll <em class="xmas-accent">actually use.</em>' : 'Complete your setup.' !!}</h3>
                    <p class="text-muted fs-15 mb-0">Genuine AirPods, Galaxy Buds, Apple Watch, Galaxy Watch, Apple Pencil and Magic Keyboard. Get them with your new device or on their own.</p>
                </div>
                <div class="accessory-head__links">
                    @foreach($accessoryLinks as $category => [$label, $icon, $count])
                        @continue($count === 0)
                        <a href="{{ route('pricing', ['category' => $category]) }}" class="accessory-pill"><i class="{{ $icon }}"></i> {{ $label }} <small>{{ $count }}</small></a>
                    @endforeach
                </div>
            </div>

            @if($accessories->isNotEmpty())
                <div class="accessory-strip" aria-label="Featured accessories">
                    @foreach($accessories as $accessory)
                        @php($accessoryImage = filled($accessory->image_path) && is_file(public_path($accessory->image_path)))
                        <a href="{{ route('phones.show', $accessory) }}" class="accessory-card">
                            <div class="accessory-card__media">
                                @if(($isChristmasSeason ?? false) && ! preg_match('/adapter|charger|cable/i', $accessory->product->name))<span class="xmas-gift-tag"><i class="ri-gift-line"></i> Gift idea</span>@endif
                                @if($accessoryImage)
                                    <img src="{{ asset($accessory->image_path) }}" alt="{{ $accessory->product->name }}" loading="lazy">
                                @else
                                    <i class="{{ $accessoryLinks[$accessory->product->category->name][1] ?? 'ri-image-line' }}"></i>
                                @endif
                            </div>
                            <div class="accessory-card__body">
                                <span class="accessory-card__meta">{{ $accessory->product->brand->name }}</span>
                                <h4 class="accessory-card__name">{{ $accessory->product->name }}</h4>
                                <span class="accessory-card__price">@if($accessory->has_price_spread)<small>From</small> @endif KES {{ number_format($accessory->price) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="accessory-banner">
                <div>
                    <strong>{{ ($isChristmasSeason ?? false) ? 'Shopping for a Christmas gift?' : 'Buying a phone, tablet or MacBook?' }}</strong>
                    <span>Ask us to add AirPods, a watch or a Pencil to your order.</span>
                </div>
                <a href="https://wa.me/254721920545?text={{ urlencode('Hello, I would like to add accessories to my order') }}" target="_blank" rel="noopener"><i class="ri-whatsapp-line"></i> Add accessories</a>
            </div>
        </div>
    </section>
    <!-- End:: Accessories Section -->

    <!-- Top-End Smartphones Pricing Section -->
    <section class="section" id="pricing">
        <div class="container text-center">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">FEATURED PHONES</span>
            </p>
            <h3 class="fw-semibold mb-2">Get your favorite smartphone at the most affordable rates.</h3>
            <div class="row justify-content-center mb-4">
                <div class="col-xl-9">
                    <p class="text-muted fs-15 mb-5 fw-normal">
                        Choose your smartphone and payment method — Full Payment or Lipa PolePole (installments).
                    </p>
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="alert alert-info mb-4 text-start">
                <i class="ri-truck-line me-2"></i>
                <strong>Delivery details:</strong> Share your location with our team to confirm delivery charges and timing before payment.
                <a href="{{ route('policies.show', 'delivery') }}" class="ms-1 fw-semibold">Read delivery guidance</a>
            </div>

            <!-- Payment Method Tabs -->
            <div class="d-flex justify-content-center mb-4">
                <ul class="nav nav-tabs mb-3 tab-style-6 bg-primary-transparent" id="paymentMethodTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="full-payment-tab" data-bs-toggle="tab"
                            data-bs-target="#full-payment" type="button" role="tab" aria-controls="full-payment"
                            aria-selected="true">
                            <i class="ri-money-dollar-circle-line me-1"></i> Full Payment
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="lipa-tab" data-bs-toggle="tab" data-bs-target="#lipa-polepole"
                            type="button" role="tab" aria-controls="lipa-polepole" aria-selected="false">
                            <i class="ri-calendar-check-line me-1"></i> Lipa PolePole
                            <span class="badge bg-dark ms-1">iPhone Only</span>
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="paymentMethodContent">

                <!-- Full Payment -->
                <div class="tab-pane show active fade" id="full-payment" role="tabpanel" aria-labelledby="full-payment-tab">
                    @if($fullPhonesOptimized->count() > 0)
                    <div class="row justify-content-center">
                        @foreach($fullPhonesOptimized as $phone)
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
                                <div class="phone-card h-100 d-flex flex-column">
                                    @if($phone->image_available)
                                        <img src="{{ $phone->image_url }}" alt="{{ $phone->name }}" class="img-fluid" loading="lazy">
                                    @else
                                        <div class="dashboard-image-placeholder"><div><i class="ri-image-line"></i><span>Image coming soon</span></div></div>
                                    @endif
                                    <div class="phone-card__body">
                                        <span class="phone-card__meta">Pay in full</span>
                                        <h6 class="phone-card__name"><a href="{{ route('phones.show', $phone) }}">{{ $phone->name }}</a></h6>
                                        <p class="phone-card__price">KES {{ number_format($phone->price) }}</p>
                                        <a href="{{ $phone->whatsapp_url }}" target="_blank" rel="noopener" class="phone-card__action"><span>Enquire on WhatsApp</span><i class="ri-arrow-right-line"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('pricing') }}" class="btn btn-primary">
                            <i class="ri-eye-line me-2"></i> View All Phones
                        </a>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <i class="ri-information-line me-2"></i>
                        No phones available for full payment at the moment.
                    </div>
                    @endif
                </div>

                <!-- Lipa PolePole - iPhone Only -->
                <div class="tab-pane fade" id="lipa-polepole" role="tabpanel" aria-labelledby="lipa-tab">
                    @if($lipaPhonesOptimized->count() > 0)
                    <div class="row justify-content-center">
                        @foreach($lipaPhonesOptimized as $phone)
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-12 mb-4">
                                <div class="phone-card h-100 d-flex flex-column position-relative">
                                    <span class="lipa-polepole-badge">Lipa PolePole</span>
                                    @if($phone->image_available)
                                        <img src="{{ $phone->image_url }}" alt="{{ $phone->name }}" class="img-fluid" loading="lazy">
                                    @else
                                        <div class="dashboard-image-placeholder"><div><i class="ri-image-line"></i><span>Image coming soon</span></div></div>
                                    @endif
                                    <div class="phone-card__body">
                                        <span class="phone-card__meta">40% upfront, then 12 weekly payments</span>
                                        <h6 class="phone-card__name"><a href="{{ route('phones.show', $phone) }}">{{ $phone->name }}</a></h6>
                                        <p class="phone-card__price">KES {{ number_format($phone->lipa_installment ?? 0) }} <small class="fs-12 text-muted">/ week</small></p>
                                        <a href="{{ $phone->whatsapp_url }}" target="_blank" rel="noopener" class="phone-card__action"><span>Ask about this plan</span><i class="ri-arrow-right-line"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('pricing') }}?payment_method=lipa" class="btn btn-primary">
                            <i class="ri-smartphone-line me-2"></i> View All iPhones
                        </a>
                    </div>
                    @else
                    <div class="alert alert-warning">
                        <i class="ri-information-line me-2"></i>
                        No iPhones available for Lipa PolePole at the moment. Check back soon!
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    <!-- Start:: Section-2 -->
    <section class="section section-bg" id="statistics">
        <div class="container text-center position-relative">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">STATISTICS</span>
            </p>
            <h3 class="fw-semibold mb-2">Serving thousands of happy customers every year!</h3>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-muted fs-15 mb-5 fw-normal">
                        At Digital District Kenya, we pride ourselves on delivering the latest smartphones with flexible payment
                        options like <strong>Lipa PolePole</strong>. Here's a glimpse of our growth and trust among our
                        clients.
                    </p>
                </div>
            </div>
            <div class="row g-2 justify-content-center">
                <div class="col-xl-12">
                    <div class="row justify-content-evenly">
                        <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-3">
                            <div class="p-3 text-center rounded-2 bg-white border stat-card">
                                <span class="mb-3 avatar avatar-lg avatar-rounded bg-primary-transparent">
                                    <i class='fs-24 bx bx-mobile'></i>
                                </span>
                                <h3 class="fw-semibold mb-0 text-dark">{{ number_format($statistics['phones_sold']) }}+</h3>
                                <p class="mb-1 fs-14 op-7 text-muted">
                                    Phones Sold
                                </p>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-3">
                            <div class="p-3 text-center rounded-2 bg-white border stat-card">
                                <span class="mb-3 avatar avatar-lg avatar-rounded bg-primary-transparent">
                                    <i class='fs-24 bx bx-user-plus'></i>
                                </span>
                                <h3 class="fw-semibold mb-0 text-dark">{{ number_format($statistics['happy_customers']) }}+</h3>
                                <p class="mb-1 fs-14 op-7 text-muted">
                                    Happy Customers
                                </p>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-3">
                            <div class="p-3 text-center rounded-2 bg-white border stat-card">
                                <span class="mb-3 avatar avatar-lg avatar-rounded bg-primary-transparent">
                                    <i class='fs-24 bx bx-store-alt'></i>
                                </span>
                                <h3 class="fw-semibold mb-0 text-dark">{{ $statistics['branches'] }}</h3>
                                <p class="mb-1 fs-14 op-7 text-muted">
                                    Branches
                                </p>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 col-12 mb-3">
                            <div class="p-3 text-center rounded-2 bg-white border stat-card">
                                <span class="mb-3 avatar avatar-lg avatar-rounded bg-primary-transparent">
                                    <i class='fs-24 bx bx-calendar'></i>
                                </span>
                                <h3 class="fw-semibold mb-0 text-dark">{{ $statistics['years_experience'] }}+</h3>
                                <p class="mb-1 fs-14 op-7 text-muted">
                                    Years of Experience
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End:: Section-2 -->

    <!-- Start:: Section-3 -->
    <section class="section" id="about">
        <div class="container text-center">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">WHY CHOOSE US</span>
            </p>
            <h3 class="fw-semibold mb-2">Premium Phones, Flexible Payments</h3>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-muted fs-15 mb-3 fw-normal">
                        Digital District Kenya offers a wide selection of smartphones and accessories, all at competitive prices.
                        Enjoy the convenience of our <strong>Lipa PolePole</strong> plan and shop with confidence.
                    </p>
                </div>
            </div>
            <div class="row justify-content-between align-items-center mx-0">
                <div class="col-xxl-5 col-xl-5 col-lg-5 customize-image text-center">
                    <div class="text-lg-end">
                        <img src="{{ $aboutImage }}" alt="A selection of phones from Digital District Kenya" class="about-photo" loading="lazy" width="500" height="500">
                    </div>
                </div>

                <div class="col-xxl-6 col-xl-6 col-lg-6 pt-5 pb-0 px-lg-2 px-5 text-start">
                    <h5 class="text-lg-start fw-semibold mb-0">Experience Shopping Like Never Before</h5>
                    <p class="text-muted">
                        We make it simple to find the perfect phone and pay in a way that suits you.
                    </p>
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <div class="d-flex mb-3">
                                <span>
                                    <i class='bx bxs-badge-check text-primary fs-18'></i>
                                </span>
                                <div class="ms-2">
                                    <h6 class="fw-semibold mb-0">Flexible Installments with Lipa PolePole</h6>
                                    <p class="text-muted">Ask our team about eligibility and the confirmed payment schedule for your chosen phone.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            <div class="d-flex mb-3">
                                <span>
                                    <i class='bx bxs-badge-check text-primary fs-18'></i>
                                </span>
                                <div class="ms-2">
                                    <h6 class="fw-semibold mb-0">Wide Selection of Latest Smartphones</h6>
                                    <p class="text-muted">Choose from the latest models from top brands at competitive
                                        prices.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            <div class="d-flex mb-3">
                                <span>
                                    <i class='bx bxs-badge-check text-primary fs-18'></i>
                                </span>
                                <div class="ms-2">
                                    <h6 class="fw-semibold mb-0">Easy Online and In-Store Shopping</h6>
                                    <p class="text-muted">Shop at your convenience, whether online or at one of our
                                        branches.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End:: Section-3 -->

    <!-- Start:: Section-4 -->
    <section class="section section-bg" id="our-mission">
        <div class="container text-center">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">OUR MISSION</span>
            </p>
            <h2 class="fw-semibold mb-2">Our mission is to make phones accessible to everyone.</h2>
            <div class="row justify-content-center mb-5">
                <div class="col-xl-7">
                    <p class="text-muted fs-15 mb-0 fw-normal">
                        At Digital District Kenya, we aim to provide the latest smartphones, excellent customer service, and flexible
                        payment options like <strong>Lipa PolePole</strong> to make owning a phone simple and affordable.
                    </p>
                </div>
            </div>
            <div class="row">
                @foreach([
                    ['icon' => 'bx-mobile', 'title' => 'Latest Smartphones', 'desc' => 'We offer the newest phone models from top brands to keep you ahead in technology.'],
                    ['icon' => 'bx-money', 'title' => 'Flexible Payments', 'desc' => 'View an estimate, then confirm eligibility and the final payment schedule with our team.'],
                    ['icon' => 'bx-support', 'title' => 'Excellent Support', 'desc' => 'Our team is available to help you choose the right phone and resolve any issues.'],
                    ['icon' => 'bx-store-alt', 'title' => 'Wide Selection', 'desc' => 'From premium to budget-friendly phones, we have options for every customer.'],
                    ['icon' => 'bx-calendar', 'title' => 'Trusted Experience', 'desc' => 'Years of serving customers and building trust in the mobile phone market.'],
                    ['icon' => 'bx-store', 'title' => 'Multiple Branches', 'desc' => 'Convenient locations to shop in person or get support whenever you need.'],
                    ['icon' => 'bx-star', 'title' => 'Quality Assurance', 'desc' => 'All phones are checked to ensure the highest quality standards for our customers.'],
                    ['icon' => 'bx-desktop', 'title' => 'Seamless Online Experience', 'desc' => 'Shop online with ease, track your orders, and enjoy home delivery options.']
                ] as $mission)
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
                    <div class="card custom-card text-start landing-missions h-100">
                        <div class="card-body">
                            <div class="align-items-top">
                                <div class="mb-2">
                                    <span class="avatar avatar-lg avatar-rounded bg-primary-transparent">
                                        <i class='bx {{ $mission['icon'] }} fs-25'></i>
                                    </span>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">{{ $mission['title'] }}</h6>
                                    <p class="mb-0 text-muted">{{ $mission['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- End:: Section-4 -->

    <!-- Start:: Section-6 -->
    <section class="section landing-testimonials section-bg" id="testimonials">
        <div class="container text-center">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">TESTIMONIALS</span>
            </p>
            <h3 class="fw-semibold mb-2">Our customers love Digital District Kenya!</h3>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-muted fs-15 mb-5 fw-normal">
                        Here's what some of our happy customers say about buying their phones and using our flexible payment
                        plans.
                    </p>
                </div>
            </div>
            <div class="swiper pagination-dynamic text-start">
                <div class="swiper-wrapper">
                    @foreach([
                        ['name' => 'Nancy Wambui', 'role' => 'Entrepreneur', 'img' => '15.jpg', 'testimonial' => 'I love my new phone from Digital District Kenya! The Lipa PolePole plan made it so easy to afford.', 'rating' => 4.5, 'time' => '3 days ago'],
                        ['name' => 'James Mwangi', 'role' => 'Student', 'img' => '4.jpg', 'testimonial' => 'Great service and very helpful staff. My phone arrived quickly and the installment plan is very convenient.', 'rating' => 4.5, 'time' => '1 week ago'],
                        ['name' => 'Alice Njeri', 'role' => 'Freelancer', 'img' => '2.jpg', 'testimonial' => 'Amazing variety of phones and excellent customer support. I recommend Digital District Kenya to everyone.', 'rating' => 5, 'time' => '2 weeks ago']
                    ] as $testimonial)
                    <div class="swiper-slide">
                        <div class="card custom-card testimonial-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="avatar avatar-md avatar-rounded me-3">
                                        <img src="{{ asset('build/assets/images/faces/' . $testimonial['img']) }}" alt="{{ $testimonial['name'] }}" loading="lazy">
                                    </span>
                                    <div>
                                        <p class="mb-0 fw-semibold fs-14">{{ $testimonial['name'] }}</p>
                                        <p class="mb-0 fs-10 fw-semibold text-muted">{{ $testimonial['role'] }}</p>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <span class="text-muted">
                                        {{ $testimonial['testimonial'] }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mt-auto">
                                    <div class="d-flex align-items-center">
                                        <span class="text-muted">Rating: </span>
                                        <span class="text-dark d-block ms-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= floor($testimonial['rating']))
                                                    <i class="ri-star-fill"></i>
                                                @elseif($i == ceil($testimonial['rating']) && $testimonial['rating'] != floor($testimonial['rating']))
                                                    <i class="ri-star-half-fill"></i>
                                                @else
                                                    <i class="ri-star-line"></i>
                                                @endif
                                            @endfor
                                        </span>
                                    </div>
                                    <div class="float-end fs-12 fw-semibold text-muted text-end">
                                        <span>{{ $testimonial['time'] }}</span>
                                        <span class="d-block fw-normal fs-12 text-success"><i>{{ $testimonial['name'] }}</i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>
        </div>
    </section>
    <!-- End:: Section-6 -->

    <!-- Start:: Section-9 -->
    <section class="section section-bg" id="faq">
        <div class="container text-center">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">F.A.Q</span>
            </p>
            <h3 class="fw-semibold mb-2">Frequently Asked Questions</h3>
            <div class="row justify-content-center">
                <div class="col-xl-7">
                    <p class="text-muted fs-15 mb-5 fw-normal">
                        Here are some of the most common questions our customers ask about Digital District Kenya.
                    </p>
                </div>
            </div>
            <div class="row text-start">
                <div class="col-xl-12">
                    <div class="row gy-2">
                        <!-- Left Column -->
                        <div class="col-xl-6">
                            <div class="accordion accordion-customicon1 accordion-primary accordions-items-seperate"
                                id="accordionFAQ1">
                                @foreach([
                                    ['id' => 'One', 'question' => 'What types of phones do you sell?', 'answer' => 'At Digital District Kenya, we offer a wide range of top-end smartphones including iPhones (from the iPhone X up to the new iPhone 18 Pro and iPhone Duo), Samsung Galaxy, and other premium devices. You can choose between Brand New, UK Used, or US Used phones.', 'show' => true],
                                    ['id' => 'Two', 'question' => 'Can I pay in installments (Lipa PolePole)?', 'answer' => 'Payment-plan estimates are shown for eligible catalogue items. Our team must confirm eligibility, requirements and the final schedule before payment.', 'show' => false],
                                    ['id' => 'Three', 'question' => 'Do your phones come with a warranty?', 'answer' => 'Warranty terms can vary by device and condition. Ask our team to confirm the exact written coverage for the phone you choose.', 'show' => false]
                                ] as $faq)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingcustomicon1{{ $faq['id'] }}">
                                        <button class="accordion-button {{ !$faq['show'] ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapsecustomicon1{{ $faq['id'] }}" aria-expanded="{{ $faq['show'] ? 'true' : 'false' }}"
                                            aria-controls="collapsecustomicon1{{ $faq['id'] }}">
                                            {{ $faq['question'] }}
                                        </button>
                                    </h2>
                                    <div id="collapsecustomicon1{{ $faq['id'] }}" class="accordion-collapse collapse {{ $faq['show'] ? 'show' : '' }}"
                                        aria-labelledby="headingcustomicon1{{ $faq['id'] }}" data-bs-parent="#accordionFAQ1">
                                        <div class="accordion-body">
                                            {!! $faq['answer'] !!}
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-xl-6">
                            <div class="accordion accordion-customicon1 accordion-primary accordions-items-seperate"
                                id="accordionFAQ2">
                                @foreach([
                                    ['id' => 'One', 'question' => 'How do I place an order?', 'answer' => 'You can place your order directly on our website, via WhatsApp, or by visiting our physical store. No account is required to buy.', 'show' => false],
                                    ['id' => 'Two', 'question' => 'Do you offer delivery?', 'answer' => 'Share your destination with our team so they can confirm delivery availability, charges and expected timing for your order.', 'show' => false],
                                    ['id' => 'Three', 'question' => 'Can I return or exchange my phone?', 'answer' => 'Contact our team before returning a device. They will review the phone, purchase details and applicable terms before confirming eligibility and next steps.', 'show' => false]
                                ] as $faq)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingcustomicon2{{ $faq['id'] }}">
                                        <button class="accordion-button {{ !$faq['show'] ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapsecustomicon2{{ $faq['id'] }}" aria-expanded="{{ $faq['show'] ? 'true' : 'false' }}"
                                            aria-controls="collapsecustomicon2{{ $faq['id'] }}">
                                            {{ $faq['question'] }}
                                        </button>
                                    </h2>
                                    <div id="collapsecustomicon2{{ $faq['id'] }}" class="accordion-collapse collapse {{ $faq['show'] ? 'show' : '' }}"
                                        aria-labelledby="headingcustomicon2{{ $faq['id'] }}" data-bs-parent="#accordionFAQ2">
                                        <div class="accordion-body">
                                            {!! $faq['answer'] !!}
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End:: Section-9 -->

    <!-- Start:: Section-10 -->
    <section class="section" id="contact">
        <div class="container text-center">
            <p class="fs-12 fw-semibold text-success mb-1">
                <span class="landing-section-heading">CONTACT US</span>
            </p>
            <h3 class="fw-semibold mb-2">Have any questions? We would love to hear from you.</h3>
            <div class="row justify-content-center">
                <div class="col-xl-9">
                    <p class="text-muted fs-15 mb-5 fw-normal">
                        You can reach us anytime regarding any queries or deals. Don't hesitate to clear your doubts before
                        getting your next phone.
                    </p>
                    <p class="fw-semibold text-dark">
                        📍 Kimathi House, Suite 507, 5th Floor, Opposite Sarova Stanley Hotel, Kimathi Street, Nairobi CBD
                    </p>
                </div>
            </div>
            <div class="row text-start">
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="card custom-card border shadow-none contact-card h-100">
                        <div class="card-body p-0">
                            <iframe
                                src="https://www.google.com/maps?q=Kimathi+House,+Suite+507,+5th+Floor,+Opposite+Sarova+Stanley+Hotel,+Kimathi+Street,+Nairobi+CBD&output=embed"
                                height="365" style="border:0;width:100%" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" title="Digital District Kenya location"></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="card custom-card overflow-hidden section-bg border overflow-hidden shadow-none contact-card h-100">
                        <div class="card-body">
                            <div class="row gy-3 mt-2 px-3">
                                <div class="col-xl-6">
                                    <div class="row gy-3">
                                        <div class="col-xl-12">
                                            <label for="contact-name" class="form-label">Full Name :</label>
                                            <input type="text" class="form-control" id="contact-name"
                                                placeholder="Enter Name">
                                        </div>
                                        <div class="col-xl-12">
                                            <label for="contact-phone" class="form-label">Phone No :</label>
                                            <input type="text" class="form-control" id="contact-phone"
                                                placeholder="Enter Phone No">
                                        </div>
                                        <div class="col-xl-12">
                                            <label for="contact-address" class="form-label">Address :</label>
                                            <textarea class="form-control" id="contact-address" rows="1" placeholder="Enter your address"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label for="contact-message" class="form-label">Message :</label>
                                    <textarea class="form-control" id="contact-message" rows="8"
                                        placeholder="Write your message..."></textarea>
                                </div>
                                <div class="col-xl-12">
                                    <div class="d-flex mt-4">
                                        <div>
                                            <div class="btn-list">
                                                <a href="https://www.facebook.com/" target="_blank"
                                                    class="btn btn-icon btn-primary-light btn-wave">
                                                    <i class="ri-facebook-line fw-bold"></i>
                                                </a>
                                                <a href="https://twitter.com/" target="_blank"
                                                    class="btn btn-icon btn-primary-light btn-wave">
                                                    <i class="ri-twitter-line fw-bold"></i>
                                                </a>
                                                <a href="https://instagram.com/" target="_blank"
                                                    class="btn btn-icon btn-primary-light btn-wave">
                                                    <i class="ri-instagram-line fw-bold"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="https://wa.me/254721920545?text=Hello%20Phone%20Express,%20I%20would%20like%20to%20inquire%20about..."
                                                target="_blank" class="btn btn-dark btn-wave">
                                                <i class="ri-whatsapp-line me-1"></i> Send via WhatsApp
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- End:: Section-10 -->

    <!-- Start:: Section-11 -->
    <section class="section landing-footer text-fixed-white">
        <div class="container">
            <div class="row">
                <!-- Logo & About -->
                <div class="col-md-4 col-sm-6 col-12 mb-md-0 mb-3">
                    <div class="px-4">
                        <p class="fw-semibold mb-3">
                            <a href="{{ route('home') }}">
                                <img src="{{ $logoImage }}" alt="Digital District Kenya"
                                    class="img-fluid" style="max-height: 60px; background:#fff; padding:4px 8px; border-radius:8px;" loading="lazy">
                            </a>
                        </p>
                        <p class="mb-2 op-6 fw-normal">
                            At Digital District Kenya, we bring you the latest iPhones, Samsungs, and other premium smartphones
                            at unbeatable prices. Choose between paying in full or using our flexible <strong>Lipa
                                PolePole</strong> plan.
                        </p>
                        <p class="mb-0 op-6 fw-normal">Trusted by thousands of happy customers across Kenya.</p>
                    </div>
                </div>

                <!-- Pages -->
                <div class="col-md-2 col-sm-6 col-12">
                    <div class="px-4">
                        <h6 class="fw-semibold mb-3 text-fixed-white">PAGES</h6>
                        <ul class="list-unstyled op-6 fw-normal landing-footer-list">
                            <li><a href="{{ route('pricing') }}" class="text-fixed-white">Shop</a></li>
                            <li><a href="{{ route('home') }}#about" class="text-fixed-white">About Us</a></li>
                            <li><a href="{{ route('home') }}#contact" class="text-fixed-white">Contact</a></li>
                            <li><a href="{{ route('home') }}#faq" class="text-fixed-white">FAQs</a></li>
                            <li><a href="{{ route('policies.index') }}" class="text-fixed-white">Shopping help</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Info -->
                <div class="col-md-2 col-sm-6 col-12">
                    <div class="px-4">
                        <h6 class="fw-semibold text-fixed-white">INFO</h6>
                        <ul class="list-unstyled op-6 fw-normal landing-footer-list">
                            <li><a href="{{ route('policies.show', 'payment-plans') }}" class="text-fixed-white">Payment plans</a></li>
                            <li><a href="{{ route('policies.show', 'delivery') }}" class="text-fixed-white">Delivery</a></li>
                            <li><a href="{{ route('policies.show', 'warranty') }}" class="text-fixed-white">Warranty</a></li>
                            <li><a href="{{ route('policies.show', 'returns') }}" class="text-fixed-white">Returns</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact -->
                <div class="col-md-4 col-sm-6 col-12">
                    <div class="px-4">
                        <h6 class="fw-semibold text-fixed-white">CONTACT</h6>
                        <ul class="list-unstyled fw-normal landing-footer-list">
                            <li>
                                <a href="tel:+254721920545" class="text-fixed-white op-6">
                                    <i class="ri-phone-line me-1 align-middle"></i> Call/WhatsApp: 0721920545
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/phonedistrictkenya._" target="_blank"
                                    class="text-fixed-white op-6">
                                    <i class="ri-instagram-line me-1 align-middle"></i> Instagram
                                </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@phonedistrictkenya" target="_blank"
                                    class="text-fixed-white op-6">
                                    <i class="ri-tiktok-line me-1 align-middle"></i> TikTok
                                </a>
                            </li>
                            <li>
                                <a href="https://twitter.com/PhoneDistrictKe" target="_blank" class="text-fixed-white op-6">
                                    <i class="ri-twitter-line me-1 align-middle"></i> Twitter
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End:: Section-11 -->

    @if($festive)
        <a href="{{ $whatsappBase . urlencode("Hello Digital District Kenya, I would like to ask about your {$festive['offers']}.") }}"
           class="floating-whatsapp floating-whatsapp--festive" target="_blank" rel="noopener" aria-label="Ask Digital District Kenya about {{ $festive['occasion'] }} deals on WhatsApp" data-analytics-label="Floating festive deals">
            <i class="ri-whatsapp-line fs-18"></i><span>Ask about {{ $festive['occasion'] }} deals</span>
        </a>
    @else
        <a href="{{ $whatsappBase . urlencode('Hello Digital District Kenya, I would like help choosing a phone.') }}"
           class="floating-whatsapp" target="_blank" rel="noopener" aria-label="Chat with Digital District Kenya on WhatsApp">
            <i class="ri-whatsapp-line fs-18"></i><span>Chat with us</span>
        </a>
    @endif

    <!-- Deferred non-critical styles -->
    <div class="deferred-styles">
        <style>
            .btn-primary {
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;
                border: none !important;
                padding: 12px 30px;
                font-weight: 600;
                font-size: 1.1rem;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.28);
            }

            .btn-outline-light {
                border: 2px solid rgba(255, 255, 255, 0.3) !important;
                color: #ffffff !important;
                padding: 12px 30px;
                font-weight: 600;
                font-size: 1.1rem;
                transition: all 0.3s ease;
            }

            .btn-outline-light:hover {
                background-color: rgba(255, 255, 255, 0.1) !important;
                border-color: rgba(255, 255, 255, 0.5) !important;
                transform: translateY(-2px);
            }

            .floating-animation {
                animation: floatEnhanced 6s ease-in-out infinite;
            }

            @keyframes floatEnhanced {
                0%, 100% { transform: translateY(0px) rotate(0deg); }
                25% { transform: translateY(-15px) rotate(2deg); }
                50% { transform: translateY(-25px) rotate(0deg); }
                75% { transform: translateY(-15px) rotate(-2deg); }
            }

            .floating-element {
                position: absolute;
                animation: floatElementEnhanced 8s ease-in-out infinite;
                z-index: 2;
            }

            @keyframes floatElementEnhanced {
                0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
                25% { transform: translateY(-20px) rotate(5deg) scale(1.05); }
                50% { transform: translateY(-10px) rotate(0deg) scale(1); }
                75% { transform: translateY(-15px) rotate(-5deg) scale(1.03); }
            }

            .floating-badge {
                padding: 10px 18px;
                border-radius: 25px;
                font-size: 0.9rem;
                font-weight: 600;
                box-shadow: 0 8px 25px rgba(0,0,0,0.3);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                transition: all 0.3s ease;
            }

            .floating-badge:hover {
                transform: scale(1.1);
                box-shadow: 0 12px 35px rgba(0,0,0,0.4);
            }

            .category-filter {
                background: var(--primary-light);
                border-radius: 15px;
                padding: 15px;
                margin-bottom: 30px;
            }

            .category-btn {
                border: 2px solid transparent;
                transition: all 0.3s ease;
                margin: 5px;
            }

            .category-btn.active, .category-btn:hover {
                background: var(--primary-color) !important;
                color: white !important;
                border-color: var(--primary-color);
                transform: translateY(-2px);
            }

            .phone-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            }

            .lipa-polepole-badge {
                background: #0a0a0a;
                color: white;
                font-size: 0.7rem;
                padding: 3px 8px;
                border-radius: 10px;
                position: absolute;
                top: 10px;
                right: 10px;
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }

            .testimonial-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }

            .contact-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }

            .nav-tabs .nav-link {
                padding: 12px 30px;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .nav-tabs .nav-link.active {
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)) !important;
                border: none !important;
                color: white !important;
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            }

            .accordion-button:not(.collapsed) {
                background: var(--primary-light) !important;
                color: var(--primary-color) !important;
                box-shadow: none;
            }

            .accordion-button:focus {
                box-shadow: none;
                border-color: var(--primary-color);
            }

            .btn-primary-light {
                background: var(--primary-light);
                color: var(--primary-color);
                border: 2px solid var(--primary-color);
                transition: all 0.3s ease;
            }

            .btn-primary-light:hover {
                background: var(--primary-color);
                color: white;
                transform: translateY(-2px);
            }
        </style>
    </div>
@endsection

@section('scripts')
    @if($isChristmasSeason ?? false)
        <script>
            // Festive countdown, in the visitor's local time: to Christmas Day, or to New Year's Day after Christmas.
            (function () {
                var box = document.querySelector('[data-xmas-countdown]');
                if (!box) return;
                var label = document.querySelector('[data-xmas-countdown-label]');
                var units = {};
                box.querySelectorAll('[data-unit]').forEach(function (el) { units[el.dataset.unit] = el; });

                function target(now) {
                    if (box.dataset.xmasCountdown === 'christmas') return new Date(now.getFullYear(), 11, 25);
                    return now.getMonth() === 11 ? new Date(now.getFullYear() + 1, 0, 1) : null;
                }

                function tick() {
                    var now = new Date();
                    var end = target(now);
                    var ms = end ? end - now : 0;
                    if (ms <= 0) {
                        box.hidden = true;
                        if (label) label.textContent = box.dataset.done;
                        return false;
                    }
                    var mins = Math.floor(ms / 60000);
                    units.days.textContent = Math.floor(mins / 1440);
                    units.hours.textContent = String(Math.floor(mins / 60) % 24).padStart(2, '0');
                    units.minutes.textContent = String(mins % 60).padStart(2, '0');
                    return true;
                }

                if (tick()) setInterval(tick, 30000);
            })();
        </script>
    @endif

    <!-- SWIPER JS - Load only if needed -->
    @if($fullPhonesOptimized->count() > 0 || $lipaPhonesOptimized->count() > 0)
    <script src="{{ asset('build/assets/libs/swiper/swiper-bundle.min.js') }}" defer></script>
    @endif

    <!-- INTERNAL LANDING JS -->
    @vite('resources/assets/js/landing.js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load deferred styles
            loadDeferredStyles();
            
            // Initialize animations
            initAnimations();
            
            // Initialize category filtering
            initCategoryFiltering();
            
            // Initialize smooth scrolling
            initSmoothScrolling();
            
            // Initialize tab functionality
            initTabs();
            
            // Initialize testimonials swiper
            initTestimonialsSwiper();
        });
        
        function loadDeferredStyles() {
            const deferredStyles = document.querySelector('.deferred-styles');
            if (deferredStyles) {
                const styles = deferredStyles.innerHTML;
                const styleElement = document.createElement('style');
                styleElement.innerHTML = styles;
                document.head.appendChild(styleElement);
                deferredStyles.remove();
            }
            
            // Add floating badges after styles are loaded
            addFloatingBadges();
        }
        
        function addFloatingBadges() {
            const badgesContainer = document.querySelector('.floating-badges-container');
            if (!badgesContainer) return;
            
            const badges = [
                { top: '20%', left: '10%', text: 'iPhone', icon: 'ri-smartphone-line', color: 'bg-primary', delay: '0s' },
                { top: '60%', right: '15%', text: 'Samsung', icon: 'ri-android-line', color: 'bg-dark', delay: '1.5s' },
                { bottom: '20%', left: '20%', text: 'Accessories', icon: 'ri-shopping-bag-line', color: 'bg-light text-dark', delay: '3s' }
            ];
            
            badges.forEach(badge => {
                const element = document.createElement('div');
                element.className = 'floating-element';
                element.style.cssText = `${badge.top ? `top: ${badge.top};` : ''} ${badge.left ? `left: ${badge.left};` : ''} ${badge.right ? `right: ${badge.right};` : ''} animation-delay: ${badge.delay};`;
                
                const badgeElement = document.createElement('div');
                badgeElement.className = `floating-badge ${badge.color}`;
                badgeElement.innerHTML = `<i class="${badge.icon} me-1"></i>${badge.text}`;
                
                element.appendChild(badgeElement);
                badgesContainer.appendChild(element);
            });
        }
        
        function initAnimations() {
            // Add animation classes to elements as they come into view
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, observerOptions);
            
            // Observe elements that should animate
            document.querySelectorAll('.phone-card, .stat-card, .testimonial-card').forEach(el => {
                observer.observe(el);
            });
        }
        
        function initCategoryFiltering() {
            const categoryBtns = document.querySelectorAll('.category-btn');
            
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    const category = this.getAttribute('data-category');
                    // In a real implementation, this would filter the displayed phones
                    console.log(`Filtering by category: ${category}`);
                    // You would make an AJAX call here to fetch filtered phones
                });
            });
        }
        
        function initSmoothScrolling() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (href === '#') return;
                    
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        }
        
        function initTabs() {
            // Handle tab switching
            const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Update URL hash without page reload
                    const tabId = this.getAttribute('data-bs-target');
                    if (tabId) {
                        history.pushState(null, null, tabId);
                    }
                });
            });
            
            // Restore tab from URL on page load
            const hash = window.location.hash;
            if (hash && (hash === '#full-payment' || hash === '#lipa-polepole')) {
                const tab = document.querySelector(`[data-bs-target="${hash}"]`);
                if (tab) {
                    new bootstrap.Tab(tab).show();
                }
            }
        }
        
        function initTestimonialsSwiper() {
            if (typeof Swiper !== 'undefined' && document.querySelector('.swiper')) {
                new Swiper('.swiper', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        768: {
                            slidesPerView: 2,
                        },
                        992: {
                            slidesPerView: 3,
                        }
                    },
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                    },
                });
            }
        }
        
        // Phone card hover effects
        document.querySelectorAll('.phone-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Statistics counter animation
        const statCards = document.querySelectorAll('.stat-card h3');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const finalValue = parseInt(target.textContent.replace(/,/g, ''));
                    const suffix = target.textContent.includes('+') ? '+' : '';
                    
                    let current = 0;
                    const increment = finalValue / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= finalValue) {
                            current = finalValue;
                            clearInterval(timer);
                        }
                        target.textContent = Math.floor(current).toLocaleString() + suffix;
                    }, 20);
                    
                    observer.unobserve(target);
                }
            });
        }, { threshold: 0.5 });
        
        statCards.forEach(card => observer.observe(card));
    </script>
@endsection
