<!DOCTYPE html>
<html lang="en" dir="ltr" data-look="editorial" data-nav-layout="horizontal" data-nav-style="menu-click" data-menu-position="fixed" data-theme-mode="light">

    <head>

        <!-- Meta Data -->
		<meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=no'>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="@yield('meta_description', 'Shop smartphones at competitive prices from Digital District Kenya, with flexible payment options and delivery across Kenya.')">
        <meta name="author" content="Digital District Kenya">
        <meta name="theme-color" content="#0a0a0a">

        <!-- TITLE -->
		<title>@yield('title', 'Digital District Kenya')</title>

        <!-- FAVICON -->
        <link rel="icon" href="{{ asset('Images/digital-district-kenya-logo.png') }}" type="image/png">
        <link rel="apple-touch-icon" href="{{ asset('Images/digital-district-kenya-logo.png') }}">

        <!-- BOOTSTRAP CSS -->
	    <link  id="style" href="{{asset('build/assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- ICONS CSS: only the two packs the storefront uses (icons.css @imports six) -->
        <link href="{{asset('build/assets/icon-fonts/RemixIcons/fonts/remixicon.css')}}" rel="stylesheet">
        <link href="{{asset('build/assets/icon-fonts/boxicons/css/boxicons.css')}}" rel="stylesheet">
        
        <!-- APP SCSS -->
        @vite(['resources/sass/app.scss'])

        <style>
            :root {
                --primary-color: #0a0a0a !important;
                --primary-light: #f2f2f2 !important;
                --primary-dark: #000000 !important;
                --text-on-primary: #ffffff !important;
            }
            
            /* Override Bootstrap primary color globally */
            .btn-primary, 
            .bg-primary {
                background-color: var(--primary-color) !important;
                border-color: var(--primary-color) !important;
                color: var(--text-on-primary) !important;
            }
            
            .btn-primary:hover {
                background-color: var(--primary-dark) !important;
                border-color: var(--primary-dark) !important;
            }
            
            .btn-primary-light {
                background-color: var(--primary-light) !important;
                border-color: var(--primary-light) !important;
                color: var(--primary-color) !important;
            }
            
            .btn-primary-light:hover {
                background-color: #e5e5e5 !important;
                border-color: #e5e5e5 !important;
                color: var(--primary-dark) !important;
            }
            
            .text-primary {
                color: var(--primary-color) !important;
            }
            
            .bg-primary-transparent {
                background-color: rgba(10, 10, 10, 0.06) !important;
            }
            
            /* Landing banner */
            .landing-banner {
                background: linear-gradient(135deg, #0a0a0a 0%, #262626 100%) !important;
                padding-top: 100px !important;
            }
            
            .landing-footer {
                background-color: var(--primary-color) !important;
            }
            
            .bg-success {
                background-color: var(--primary-color) !important;
            }
            
            .text-success {
                color: var(--primary-color) !important;
            }
            
            .nav-tabs .nav-link.active {
                background-color: var(--primary-color) !important;
                border-color: var(--primary-color) !important;
                color: white !important;
            }
            
            .nav-tabs .nav-link {
                color: var(--primary-color) !important;
            }
            
            /* Sidebar styling */
            .app-sidebar {
                background: rgba(10, 10, 10, .88) !important;
                backdrop-filter: blur(22px) saturate(140%);
                border-bottom: 1px solid rgba(255,255,255,.08) !important;
                box-shadow: 0 12px 35px rgba(0, 0, 0, .18);
            }

            .landing-body .main-menu-container {
                min-height: 82px;
            }

            .landing-body .main-menu-container .main-menu {
                align-items: center;
                gap: .2rem;
            }

            .landing-body .app-sidebar .side-menu__item {
                position: relative;
                padding: .7rem .85rem !important;
                border-radius: 999px;
                transition: background-color .2s ease, color .2s ease, transform .2s ease;
            }

            .landing-body .app-sidebar .side-menu__label {
                color: rgba(255, 255, 255, .78) !important;
                font-weight: 600;
            }

            .landing-body .app-sidebar .side-menu__item.active,
            .landing-body .app-sidebar .side-menu__item:hover {
                background: rgba(255, 255, 255, .08) !important;
                transform: translateY(-1px);
            }

            .landing-body .app-sidebar .side-menu__item.active::after {
                content: '';
                position: absolute;
                right: 1rem;
                bottom: .35rem;
                left: 1rem;
                height: 2px;
                border-radius: 2px;
                background: #ffffff;
            }

            .landing-body .app-sidebar .side-menu__item.active .side-menu__label,
            .landing-body .app-sidebar .side-menu__item:hover .side-menu__label {
                color: #ffffff !important;
            }

            .landing-nav-cta {
                display: inline-flex;
                align-items: center;
                gap: .45rem;
                margin-inline-start: 1rem;
                padding: .72rem 1rem;
                color: #0a0a0a;
                white-space: nowrap;
                background: #ffffff;
                border-radius: 999px;
                box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
                font-size: .82rem;
                font-weight: 800;
                text-decoration: none;
                transition: transform .2s ease, background-color .2s ease;
            }

            .landing-nav-cta:hover {
                color: #0a0a0a;
                background: #e5e5e5;
                transform: translateY(-2px);
            }
            
            .slide-left, .slide-right {
                color: #ffffff !important;
            }
            
            /* Header styling */
            .app-header {
                background-color: rgba(10, 10, 10, .98) !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            }
            
            .header-link {
                color: #ffffff !important;
            }
            
            .header-link:hover {
                color: var(--primary-light) !important;
            }
            
            /* Footer styling */
            .landing-main-footer {
                background-color: var(--primary-dark) !important;
                color: #ffffff !important;
            }
            
            .landing-main-footer .text-primary {
                color: #e5e5e5 !important;
            }
            
            .landing-section-heading {
                color: var(--primary-color) !important;
            }
            
            /* Hero section text improvements */
            .landing-banner-heading {
                font-size: 3.5rem;
                font-weight: 700;
                line-height: 1.1;
                color: #ffffff;
                margin-bottom: 1.5rem;
            }
            
            .text-fixed-white {
                color: #ffffff !important;
            }
            
            .text-secondary {
                color: #e5e5e5 !important;
            }
            
            .op-7 {
                opacity: 0.9 !important;
            }
            
            .op-9 {
                opacity: 1 !important;
            }
            
            /* Ensure good contrast in hero section */
            .landing-banner .fs-16 {
                font-size: 1.1rem;
                line-height: 1.6;
                color: rgba(255, 255, 255, 0.95);
            }
            
            /* Categories Section Styles */
            .category-card {
                transition: all 0.3s ease;
                border: none;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                height: 100%;
            }
            
            .category-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 15px rgba(0,0,0,0.15);
            }
            
            .category-icon {
                font-size: 3rem;
                color: var(--primary-color);
                margin-bottom: 1rem;
            }
            
            .category-count {
                background-color: var(--primary-color);
                color: white;
                border-radius: 15px;
                padding: 0.25rem 0.75rem;
                font-size: 0.8rem;
                font-weight: 600;
            }

            /* Mobile header logo */
            .mobile-brand { position: relative; display: inline-flex; align-items: center; margin-inline: 1rem .5rem; }
            .app-header .header-element:has(.mobile-brand) { align-items: center; }
            .app-header .mobile-brand img { width: 40px; height: 40px; line-height: normal; object-fit: contain; background: #fff; }

            /* Land section links just below the fixed header (60px on phones, ~116px on desktop). */
            [id="home"], section[id] { scroll-margin-top: 68px; }
            @media (min-width: 992px) {
                [id="home"], section[id] { scroll-margin-top: 120px; }
            }

            /* Keep all nav links and the CTA on one row on small laptops. */
            @media (min-width: 992px) and (max-width: 1199.98px) {
                .landing-body .main-menu-container .main-menu { gap: 0; }
                .landing-body .app-sidebar .side-menu__item { padding: .6rem .55rem !important; }
                .landing-body .app-sidebar .side-menu__label { font-size: .82rem; }
                .landing-body .app-sidebar .side-menu__item.active::after { right: .55rem; left: .55rem; }
                .landing-nav-cta { margin-inline-start: .5rem; padding: .62rem .85rem; font-size: .85rem; }
            }
            
            /* Responsive font sizes */
            @media (max-width: 768px) {
                .landing-banner-heading {
                    font-size: 2.5rem;
                }
                
                .landing-banner .fs-16 {
                    font-size: 1rem;
                }
                
                .category-icon {
                    font-size: 2.5rem;
                }
                
                .app-sidebar {
                    width: 250px !important;
                }

                .landing-nav-cta {
                    display: none;
                }
            }

            @media (max-width: 991.98px) {
                .landing-nav-cta { display: none; }
            }
        </style>

        @include('layouts.components.landing.styles')
        @yield('styles')
        @include('layouts.components.landing.editorial-theme')
        @if($isChristmasSeason ?? false)
            @include('layouts.components.landing.christmas-theme')
        @endif

	</head>

    @php $christmasOffersLive = \App\Support\ChristmasOffers::live(); @endphp
    <body class="landing-body{{ ($isChristmasSeason ?? false) ? ' xmas' : '' }}{{ $christmasOffersLive ? ' has-offer-bar' : '' }}">

        @if($christmasOffersLive)
            @include('layouts.components.landing.christmas-offer-bar')
        @endif

        <!-- PAGE -->
		<div class="landing-page-wrapper">

            <!-- HEADER -->
            @include('layouts.components.landing.header')
            <!-- END HEADER -->

            <!-- SIDEBAR -->
            @include('layouts.components.landing.sidebar')
            <!-- END SIDEBAR -->

            <!-- MAIN-CONTENT -->
            <div class="main-content landing-main">
                @yield('content')
                
                <!-- FOOTER -->
                @include('layouts.components.landing.footer')
                <!-- FOOTER -->
            </div> 
            <!-- END MAIN-CONTENT -->

		</div>
        <!-- END PAGE-->

        <!-- SCRIPTS -->
        @include('layouts.components.landing.scripts')
        @yield('scripts')
        
        <!-- STICKY JS -->
		<script src="{{asset('build/assets/sticky.js')}}"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const sectionLinks = document.querySelectorAll('[data-nav-section]');

                sectionLinks.forEach(anchor => {
                    anchor.addEventListener('click', function (e) {
                        const destination = new URL(this.href, window.location.href);
                        const onHomepage = window.location.pathname === '{{ route('home', [], false) }}';

                        if (!onHomepage || destination.pathname !== window.location.pathname || !destination.hash) return;

                        const target = document.querySelector(destination.hash);
                        if (!target) return;

                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        history.replaceState(null, '', destination.hash);

                        if (window.innerWidth < 992 && document.body.classList.contains('sidenav-toggled')) {
                            document.querySelector('.sidemenu-toggle')?.click();
                        }
                    });
                });

                if (window.location.pathname === '{{ route('home', [], false) }}') {
                    const sections = [...sectionLinks]
                        .map(link => document.getElementById(link.dataset.navSection))
                        .filter(Boolean);

                    const observer = new IntersectionObserver(entries => {
                        const visible = entries
                            .filter(entry => entry.isIntersecting)
                            .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

                        if (!visible) return;
                        sectionLinks.forEach(link => link.classList.toggle('active', link.dataset.navSection === visible.target.id));
                    }, { rootMargin: '-18% 0px -66% 0px', threshold: [0, .15, .4] });

                    sections.forEach(section => observer.observe(section));
                }
                
                const year = document.getElementById('year');
                if (year) year.textContent = new Date().getFullYear();
            });
        </script>

        @guest
        <script>
            // Click analytics: one tiny beacon per contact click (page views are recorded server-side).
            (function () {
                var endpoint = '{{ route('analytics.event', [], false) }}', token = '{{ csrf_token() }}';
                function classify(a) {
                    var href = a.getAttribute('href') || '';
                    if (a.dataset.analyticsEvent) return a.dataset.analyticsEvent;
                    if (/wa\.me|whatsapp\.com/i.test(href)) return 'whatsapp_click';
                    if (/^tel:/i.test(href)) return 'call_click';
                    if (/^mailto:/i.test(href)) return 'email_click';
                    if (a.host && a.host !== location.host && /^https?:/i.test(a.protocol)) return 'outbound_click';
                    return null;
                }
                document.addEventListener('click', function (e) {
                    var a = e.target.closest && e.target.closest('a[href]');
                    var name = a && classify(a);
                    if (!name || !navigator.sendBeacon) return;
                    var label = a.dataset.analyticsLabel || (name === 'outbound_click' ? a.host : (a.textContent || '').trim().replace(/\s+/g, ' ').slice(0, 120));
                    var data = new FormData();
                    data.append('_token', token);
                    data.append('name', name);
                    data.append('path', location.pathname);
                    data.append('label', label);
                    navigator.sendBeacon(endpoint, data);
                }, { capture: true, passive: true });
            })();
        </script>
        @endguest

	</body>
</html>
