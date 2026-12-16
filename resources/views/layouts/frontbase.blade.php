<!doctype html>
<html class="no-js" lang="{{ app()->getLocale() === 'rw' ? 'rw' : 'en' }}">
<head>
    <meta charset="utf-8">
    <script>
        /* Branded intro: first page of a visit only; skipped for reduced motion. */
        (function () {
            try {
                if (sessionStorage.getItem('abz-intro') || (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
                sessionStorage.setItem('abz-intro', '1');
                document.documentElement.classList.add('abz-intro');
                var done = function () { document.documentElement.classList.add('abz-intro--out'); setTimeout(function () { document.documentElement.classList.remove('abz-intro', 'abz-intro--out'); }, 500); };
                var t = setTimeout(done, 1200);
                window.addEventListener('load', function () { clearTimeout(t); setTimeout(done, 350); });
            } catch (e) {}
        })();
    </script>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@hasSection('title')@yield('title') · {{ $setting->company ?? 'Abahizi CBC' }}@else{{ $setting->company ?? 'Abahizi CBC' }}@endif</title>
    @php
        $seoSite = $setting->company ?? 'Abahizi CBC';
        $seoDecode = fn ($v) => html_entity_decode((string) $v, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $seoTitle = trim(View::hasSection('title') ? $seoDecode(View::yieldContent('title')) . ' · ' . $seoSite : $seoSite);
        $seoDescription = \App\Support\SeoMeta::description(
            View::hasSection('meta_description') ? View::yieldContent('meta_description') : null,
            View::hasSection('meta_description_auto') ? View::yieldContent('meta_description_auto') : null,
        );
        $seoImage = \App\Support\SeoMeta::image(
            View::hasSection('og_image') ? trim($seoDecode(View::yieldContent('og_image'))) : null,
            View::hasSection('og_image_auto') ? trim($seoDecode(View::yieldContent('og_image_auto'))) : null,
            $setting ?? null,
        );
        $seoUrl = url()->current();
        $seoType = View::hasSection('og_type') ? trim(View::yieldContent('og_type')) : 'website';
    @endphp
    <meta name="description" content="{{ $seoDescription }}">
    <link rel="canonical" href="{{ $seoUrl }}">
    <meta property="og:site_name" content="{{ $seoSite }}">
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'rw' ? 'rw_RW' : 'en_US' }}">
    @if($seoImage)
        <meta property="og:image" content="{{ $seoImage }}">
        <meta property="og:image:alt" content="{{ $seoTitle }}">
    @endif
    <meta name="twitter:card" content="{{ $seoImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    @if($seoImage)
        <meta name="twitter:image" content="{{ $seoImage }}">
    @endif
    @if(request()->routeIs('home', 'contacts'))
        <script type="application/ld+json">{!! json_encode(\App\Support\SeoMeta::organization($setting ?? null), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endif
    @stack('head')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="form-channel-intent-url" content="{{ route('formChannel.intent') }}">


    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('storage\images').($setting->logo ?? '')}}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    <!-- Critical CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/theme-custom.css') }}">
    <link href="{{ asset('assets/css/luxury-demo.css') }}?v=20260917c" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/landing-home.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/site-editorial.css') }}?v=20260917n">
    <link rel="stylesheet" href="{{ asset('assets/css/site-polish.css') }}?v=20261216u">

    <!-- Non-critical CSS: load after first paint -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-animation.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/flaticon.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    </noscript>

    @php
        $theme = \App\Support\ThemeService::fromSetting($setting ?? null);
        $isLandingHome = request()->routeIs('home');
        // Hide menu links to pages that have nothing published yet.
        $navHas = \Illuminate\Support\Facades\Cache::remember('nav_has_content', 300, function () {
            $safe = function (callable $check) {
                try { return (bool) $check(); } catch (\Throwable $e) { return true; }
            };
            return [
                'updates' => $safe(fn () => \App\Models\News::query()->published()->exists()),
                'gallery' => $safe(fn () => \App\Models\Image::query()->exists()),
                'testimonials' => $safe(fn () => \App\Models\Testimony::query()->where(function ($q) {
                    $q->whereNull('status')->orWhere('status', 'Publish')->orWhere('status', 'Active');
                })->exists()),
            ];
        });
    @endphp

    <link href="{{ $theme['fonts_href'] }}" rel="stylesheet">

    <style>
        :root {
            --brand-primary: {{ $theme['primary'] }};
            --brand-secondary: {{ $theme['secondary'] }};
            --brand-neutral: {{ $theme['neutral'] }};
            --brand-on-primary: {{ $theme['on_primary'] }};
            --bs-primary: {{ $theme['primary'] }};
            --bs-primary-rgb: {{ $theme['primary_rgb'] }};
            --lux-sans: "{{ $theme['body_font'] }}", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            --lux-serif: "{{ $theme['heading_font'] }}", Georgia, "Times New Roman", serif;
        }
        body {
            font-family: var(--lux-sans);
        }
    </style>
    <script type="speculationrules">
    {
      "prefetch": [{
        "source": "document",
        "where": {
          "and": [
            {"href_matches": "/*"},
            {"not": {"href_matches": "/login*"}}
          ]
        },
        "eagerness": "moderate"
      }]
    }
    </script>
</head>

<body @class(['site-editorial' => true, 'landing-home' => $isLandingHome ?? false])>

    <div class="abz-intro" aria-hidden="true">
        <div class="abz-intro__inner">
            @if(!empty($setting->logo))
                <img class="abz-intro__logo" src="{{asset('storage\images').($setting->logo ?? '')}}" alt="" width="140" height="70">
            @else
                <span class="abz-intro__word">{{ $setting->company ?? 'Abahizi' }}</span>
            @endif
            <span class="abz-intro__bar"><span></span></span>
            <span class="abz-intro__tag">{{ __('site.landing.intro_tag') }}</span>
        </div>
    </div>

    <!-- back-to-top-start  -->
    <button class="scroll-top scroll-to-target" data-target="html">
        <i class="far fa-angle-double-up"></i>
    </button>
    <!-- back-to-top-end  -->

        <!-- tp-offcanvus-area-start -->
    <div class="tpoffcanvas-area">
        <div class="tpoffcanvas">
            <div class="tpoffcanvas__close-btn">
                <button class="close-btn"><i class="fal fa-times"></i></button>
            </div>
            <div class="tpoffcanvas__logo">
                <a href="{{ route('home') }}">
                    <img src="{{asset('storage\images').($setting->logo ?? '')}}" alt="" width="120px">
                </a>
            </div>
            <div class="tpoffcanvas__title">
                
            </div>
            <div class="tp-main-menu-mobile d-xl-none"></div>
            {{-- <div class="tpoffcanvas__contact-info">
                <div class="tpoffcanvas__contact-title">
                    <h5>Contact us</h5>
                </div>
                <ul>
                    <li>
                    <i class="fa-light fa-location-dot"></i>
                    <a  target="_blank">{{ $setting->address ?? '' }}</a>
                    </li>
                    <li>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:{{ $setting->email ?? '' }}">{{ $setting->email ?? '' }}</a>
                    </li>
                    <li>
                    <i class="fal fa-phone-alt"></i>
                    <a href="tel:{{ $setting->phone ?? '' }}">{{ $setting->phone ?? '' }}</a>
                    </li>
                </ul>
            </div>
            
            <div class="tpoffcanvas__social">
                <div class="row align-items-center">
                    <div class="col-12 mt-5">
                        <div class="tp-copyright__socials text-center text-sm-start">
                            <a href="{{ $setting->facebook ?? '' }}" class="btn btn-secondary" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="{{ $setting->instagram ?? '' }}" class="btn btn-secondary" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="{{ $setting->twitter ?? '' }}" class="btn btn-secondary" target="_blank"><i class="fab fa-twitter"></i></a>
                            <a href="{{ $setting->youtube ?? '' }}" class="btn btn-secondary" target="_blank"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
        </div>
        
    <div class="body-overlay"></div>
    <!-- tp-offcanvus-area-end -->

    <header class="tp-header-height">
        
        <!-- header-area-start -->
        <div id="header-sticky" class="tp-header-3__area">
            <div class="container">
                <div class="row align-items-center site-header-row">
                    <div class="col-xl-2 col-lg-6 col-md-4 col-7">
                        <div class="tp-header-3__logo">
                            <a href="{{route('home')}}">
                                <img src="{{asset('storage\images').($setting->logo ?? '')}}" alt="{{ $setting->company ?? 'Abahizi CBC' }}" class="site-header__logo-img" width="auto" height="72" fetchpriority="high" decoding="async">
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-8 d-none d-xl-block">
                        <div class="tp-header-3__main-menu">
                            <nav class="tp-main-menu-content">
                                <ul>
                                    <li><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                                    <li class="has-dropdown">
                                        <a href="{{ route('ourMission') }}">{{ __('site.nav.about_us') }}</a>
                                        <ul class="submenu tp-submenu">
                                            <li><a href="{{ route('ourMission') }}">{{ __('site.nav.mission') }}</a></li>
                                            <li><a href="{{ route('whatWeDo') }}">{{ __('site.nav.what_we_do') }}</a></li>
                                            <li><a href="{{ route('team') }}">{{ __('site.nav.team') }}</a></li>
                                            @if($navHas['testimonials'])
                                            <li><a href="{{ route('testimonials') }}">{{ __('site.nav.testimonials') }}</a></li>
                                            @endif
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('ourFactory') }}">{{ __('site.nav.factory') }}</a></li>
                                    @if($setting->productsPageVisible())
                                    <li><a href="{{ route('ourProducts') }}">{{ __('site.nav.products') }}</a></li>
                                    @endif
                                    <li class="has-dropdown">
                                        <a href="{{ route('impactPage') }}">{{ __('site.nav.impact') }}</a>
                                        <ul class="submenu tp-submenu">
                                            <li><a href="{{ route('impactEmployeeEmpowerment') }}">{{ __('site.nav.employee_empowerment') }}</a></li>
                                            <li><a href="{{ route('impactCommunity') }}">{{ __('site.nav.community') }}</a></li>
                                            <li><a href="{{ route('impactReports') }}">{{ __('site.nav.social_impact_reports') }}</a></li>
                                        </ul>
                                    </li>
                                    @if($navHas['updates'])
                                    <li><a href="{{ route('posts') }}">{{ __('site.nav.updates') }}</a></li>
                                    @endif
                                    @if($navHas['gallery'])
                                    <li><a href="{{ route('gallery') }}">{{ __('site.nav.gallery') }}</a></li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-6 col-md-8 col-5">
                        <div class="tp-header-3__right-box">
                            <div class="tp-header-3__right-action text-end">
                                <ul class="d-flex align-items-center justify-content-end">
                                    <li>
                                        <div class="tp-header-3__btn d-none d-md-block">
                                            <a class="tp-btn tp-btn--lux" href="{{ route('contacts') }}">
                                                <i class="far fa-envelope" aria-hidden="true"></i>
                                                {{ __('site.nav.inquiry') }}
                                            </a>
                                        </div>
                                    </li>  
                                    <li>
                                        <div class="tp-header-3__bar d-xl-none">
                                            <button class="tp-menu-bar"><i class="fa-solid fa-bars-staggered"></i></button>
                                        </div>
                                    </li>                                  
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- header-area-end -->
    </header>

    <main>
        
        @yield('content')
    </main>

    <footer class="site-footer" role="contentinfo">
        <div class="site-footer__upper">
            <div class="container py-5 py-lg-5">
                <div class="row g-4 g-lg-5 align-items-start site-footer__grid">
                    <div class="col-12 col-lg-3 site-footer__col">
                        <a href="{{ route('home') }}" class="site-footer__logo-link d-inline-block">
                            @if(!empty($setting->logo))
                                <img src="{{ asset('storage/images' . $setting->logo) }}" alt="{{ $setting->company ?? 'Abahizi CBC' }}" class="site-footer__logo" height="72" width="auto">
                            @else
                                <span class="site-footer__wordmark h4 mb-0">{{ $setting->company ?? 'Abahizi CBC' }}</span>
                            @endif
                        </a>
                        <p class="site-footer__tagline">{{ __('site.footer.tagline') }}</p>
                        <p class="site-footer__place">{{ __('site.footer.place') }}</p>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3 site-footer__col">
                        <h3 class="site-footer__heading">{{ __('site.footer.explore') }}</h3>
                        <ul class="site-footer__nav list-unstyled mb-0">
                            <li><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                            <li><a href="{{ route('backgroundDetails') }}">{{ \App\Support\SiteCopy::get('about_eyebrow') }}</a></li>
                            <li><a href="{{ route('ourFactory') }}">{{ __('site.nav.factory') }}</a></li>
                            @if($setting->productsPageVisible())
                            <li><a href="{{ route('ourProducts') }}">{{ __('site.nav.products') }}</a></li>
                            @endif
                            <li><a href="{{ route('impactPage') }}">{{ __('site.nav.impact') }}</a></li>
                            <li><a href="{{ route('impactCommunity') }}">{{ __('site.nav.community') }}</a></li>
                            @if($navHas['updates'])
                            <li><a href="{{ route('posts') }}">{{ __('site.nav.updates') }}</a></li>
                            @endif
                            @if($navHas['gallery'])
                            <li><a href="{{ route('gallery') }}">{{ __('site.nav.gallery') }}</a></li>
                            @endif
                        </ul>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3 site-footer__col site-footer__col--touch">
                        <h3 class="site-footer__heading">{{ __('site.footer.visit') }}</h3>
                        <ul class="site-footer__contact list-unstyled mb-0">
                            @if(!empty($setting->phone))
                                <li>
                                    <a href="tel:{{ $setting->phone }}" class="site-footer__contact-link">
                                        <i class="far fa-phone site-footer__contact-icon" aria-hidden="true"></i>
                                        {{ $setting->phone }}
                                    </a>
                                </li>
                            @endif
                            @if(!empty($setting->email))
                                <li>
                                    <a href="mailto:{{ $setting->email }}" class="site-footer__contact-link">
                                        <i class="far fa-envelope site-footer__contact-icon" aria-hidden="true"></i>
                                        {{ $setting->email }}
                                    </a>
                                </li>
                            @endif
                            @if(!empty($setting->address))
                                <li>
                                    <span class="site-footer__contact-link site-footer__contact-link--static">
                                        <i class="far fa-location-dot site-footer__contact-icon" aria-hidden="true"></i>
                                        {{ $setting->address }}
                                    </span>
                                </li>
                            @endif
                        </ul>

                        @if(!empty($setting->facebook) || !empty($setting->instagram) || !empty($setting->twitter) || !empty($setting->youtube))
                            <div class="site-footer__socials">
                                @if(!empty($setting->facebook))
                                    <a href="{{ $setting->facebook }}" class="site-footer__social" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if(!empty($setting->instagram))
                                    <a href="{{ $setting->instagram }}" class="site-footer__social" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if(!empty($setting->twitter))
                                    <a href="{{ $setting->twitter }}" class="site-footer__social" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                @endif
                                @if(!empty($setting->youtube))
                                    <a href="{{ $setting->youtube }}" class="site-footer__social" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3 site-footer__col">
                        <h3 class="site-footer__heading">{{ __('site.footer.hours') }}</h3>
                        <ul class="site-footer__hours">
                            <li>{{ __('site.footer.hours_weekdays') }}</li>
                            <li>{{ __('site.footer.hours_saturday') }}</li>
                            <li>{{ __('site.footer.hours_sunday') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="site-footer__lower">
            <div class="container py-3 py-md-4">
                <div class="row align-items-center justify-content-between g-2">
                    <div class="col-12 site-footer__legal">
                        <div>
                            <span class="site-footer__copy">&copy; {{ $setting->company ?? 'Abahizi CBC' }} <span id="footer-year"></span></span>
                            <span class="site-footer__copy-sep d-none d-md-inline">·</span>
                            <span class="site-footer__credit">Site by <a href="https://iremetech.com" target="_blank" rel="noopener noreferrer">Ireme Technologies</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.getElementById('footer-year').textContent = new Date().getFullYear();
        </script>
    </footer>

    @php
        $whatsappChatNumber = preg_replace('/\D+/', '', $setting->phone ?? $setting->phone1 ?? '');
    @endphp
    @if($whatsappChatNumber !== '')
        <a href="https://wa.me/{{ $whatsappChatNumber }}" class="site-float-whatsapp" target="_blank" rel="noopener noreferrer" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
        </a>
    @endif

    <!-- JS here: defer so HTML can paint before scripts run -->
    <script defer src="{{ asset('assets/js/jquery.js') }}"></script>
    <script defer src="{{ asset('assets/js/waypoints.js') }}"></script>
    <script defer src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script defer src="{{ asset('assets/js/slick.js') }}"></script>
    <script defer src="{{ asset('assets/js/magnific-popup.js') }}"></script>
    <script defer src="{{ asset('assets/js/purecounter.js') }}"></script>
    <script defer src="{{ asset('assets/js/wow.js') }}"></script>
    <script defer src="{{ asset('assets/js/nice-select.js') }}"></script>
    <script defer src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
    <script defer src="{{ asset('assets/js/isotope-pkgd.js') }}"></script>
    <script defer src="{{ asset('assets/js/imagesloaded-pkgd.js') }}"></script>
    <script defer src="{{ asset('assets/js/ajax-form.js') }}"></script>
    <script defer src="{{ asset('assets/js/main.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script defer src="{{ asset('assets/js/site-form-channels.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="{{ asset('assets/js/luxury-site.js') }}?v=20261216a"></script>
    <script defer src="{{ asset('assets/js/site-stories.js') }}?v=20261216b"></script>
    @if($isLandingHome ?? false)
        <script defer src="{{ asset('assets/js/landing-home.js') }}?v=20261216c"></script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/instant.page@5.2.0/instantpage.min.js" type="module"></script>

</body>

</html>