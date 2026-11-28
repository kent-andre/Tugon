<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('Barangay Concern & Incident Reporting')) | {{ config('app.name', 'Tugon') }}</title>
    <meta name="description" content="@yield('description', "Tugon: Barangay Alejal's web-based concern and incident reporting system. Report concerns, request documents, and stay connected.")">

    {{-- Installable app (Add to home screen) --}}
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#031B1E">
    @include('partials.favicon')
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Tugon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.51.0/dist/tabler-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Host Grotesk for headlines and text, same as the rest of Tugon --}}
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Theme: dark (default) or sky. Set before the page is drawn so it never flashes. --}}
    <script>
        try { if (localStorage.getItem('pabarang.landingTheme') === 'sky') document.documentElement.setAttribute('data-theme', 'sky'); } catch (e) {}
        // Scroll reveals only when motion is allowed, and not on phones or weak devices (4 cores / 4 GB or less),
        // where staggered entrances make scrolling stutter. Those just show everything, with no entrance animations.
        try {
            var lowEnd = (navigator.hardwareConcurrency || 8) <= 4 || (navigator.deviceMemory || 8) <= 4
                || matchMedia('(max-width: 991.98px)').matches;
            if (lowEnd) document.documentElement.classList.add('low-end', 'reduce-motion');
            if (!lowEnd && !(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) && localStorage.getItem('pabarang.reduceMotion') !== '1')
                document.documentElement.classList.add('js-reveal');
        } catch (e) {}
    </script>
    @include('partials.public-styles')
    @stack('styles')
</head>
<body>

    @include('partials.page-loader')

    @php
        // Main navigation: four pages. Officials, transparency and contact live on About; news on Home.
        $navItems = [
            ['label' => __('Home'),           'url' => url('/'),         'icon' => 'ti-home',           'on' => request()->is('/')],
            ['label' => __('Report a Concern'), 'url' => url('/report'),   'icon' => 'ti-message-report', 'on' => request()->is('report')],
            ['label' => __('About'),          'url' => url('/about'),    'icon' => 'ti-info-circle',    'on' => request()->is('about')],
            ['label' => __('Services'),         'url' => url('/services'), 'icon' => 'ti-layout-grid',    'on' => request()->is('services')],
        ];
    @endphp

    {{-- ============ NAVBAR ============ --}}
    <nav id="navbar" class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center gap-2 font-display fw-extrabold brand-text">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 overflow-hidden" style="width:2.25rem;height:2.25rem;transform:rotate(3deg);">
                    @include('partials.tugon-logo')
                </span>
                Tugon
            </a>

            <button class="navbar-toggler navbar-dark border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav nav-group mx-auto" id="navLinks">
                    @foreach ($navItems as $item)
                        <li class="nav-item">
                            <a class="nav-link {{ $item['on'] ? 'active' : '' }}" href="{{ $item['url'] }}" @if ($item['on']) aria-current="page" @endif>
                                <i class="ti {{ $item['icon'] }} nav-ico" aria-hidden="true"></i>{{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="nav-actions d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-3 mt-lg-0">
                    <button type="button" id="themeToggle" class="theme-toggle" aria-label="Switch to sky theme" title="Switch theme">
                        <span class="theme-label" aria-hidden="true"><span class="when-dark">{{ __('Theme: Dark') }}</span><span class="when-sky">{{ __('Theme: Light') }}</span></span>
                        <i class="ti ti-sun icon-sun" aria-hidden="true"></i>
                        <i class="ti ti-moon icon-moon" aria-hidden="true"></i>
                    </button>
                    <a href="{{ url('/check-status') }}" class="btn btn-nav-outline rounded-xl px-3 d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="ti ti-file-search" aria-hidden="true"></i> {{ __('Check Status') }}
                    </a>
                    {{-- Register sits in the phone menu; on wider screens it is on the login page, the hero and the footer --}}
                    @unless (session('resident_logged_in'))
                        <a href="{{ url('/register') }}" class="register-link text-decoration-none fw-semibold d-lg-none">{{ __('Register') }}</a>
                    @endunless
                    {{-- Language: English / Filipino / Bisaya --}}
                    @php $locales = \App\Http\Middleware\SetLocale::LOCALES; $cur = app()->getLocale(); @endphp
                    <div class="dropdown lang-switch">
                        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ __('Language') }}">
                            <i class="ti ti-language" aria-hidden="true"></i>
                            <span class="d-none d-lg-inline">{{ $locales[$cur]['short'] ?? 'EN' }}</span>
                            <span class="lang-label d-lg-none">{{ $locales[$cur]['label'] ?? 'English' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @foreach ($locales as $code => $l)
                                <li><a class="dropdown-item {{ $cur === $code ? 'active' : '' }}" href="{{ route('lang.switch', $code) }}" lang="{{ $code }}" @if ($cur === $code) aria-current="true" @endif>
                                    {{ $l['label'] }} <small>{{ $l['short'] }}</small></a></li>
                            @endforeach
                        </ul>
                    </div>
                    {{-- Signed-in residents go back to their portal instead of seeing Log in again --}}
                    @if (session('resident_logged_in'))
                        <a href="{{ url('/home') }}" class="btn btn-accent btn-login rounded-xl">{{ __('My account') }}</a>
                    @else
                        <a href="{{ url('/login') }}" class="btn btn-accent btn-login rounded-xl">{{ __('Log in') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- ============ FOOTER (partials/site-footer, also used on Check Status) ============ --}}
    @include('partials.site-footer')

    <button id="scroll-top" class="btn btn-brand position-fixed d-none align-items-center justify-content-center" style="bottom:1.5rem;right:1.5rem;z-index:1040;" aria-label="{{ __('Back to top') }}">
        <i class="ti ti-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Emergency team status: checked every minute, so residents see when the team heads out
        (function () {
            if (!document.querySelector('[data-team-text], [data-team-dot]')) return;
            function refresh() {
                fetch("{{ route('emergency-team.status') }}", { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (t) {
                        if (!t) return;
                        document.querySelectorAll('[data-team-text]').forEach(function (n) { n.textContent = t.text; });
                        document.querySelectorAll('[data-team-dot]').forEach(function (n) { n.dataset.status = t.status; });
                    })
                    .catch(function () {});
            }
            setInterval(function () { if (!document.hidden) refresh(); }, 60000);
            document.addEventListener('visibilitychange', function () { if (!document.hidden) refresh(); });
        })();

        // ---------- mobile menu: close after a link click, solid bar while open ----------
        (function () {
            var el = document.getElementById('navMain');
            var bar = document.getElementById('navbar');
            if (!el) return;
            var collapse = new bootstrap.Collapse(el, { toggle: false });
            el.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { collapse.hide(); }); });
            el.addEventListener('show.bs.collapse', function () { bar.classList.add('menu-open'); });
            el.addEventListener('hidden.bs.collapse', function () { bar.classList.remove('menu-open'); });
        })();

        // ---------- navbar solid on scroll, back-to-top button ----------
        (function () {
            var bar = document.getElementById('navbar');
            var top = document.getElementById('scroll-top');
            function onScroll() {
                bar.classList.toggle('navbar-solid', window.scrollY > 40);
                var show = window.scrollY > 400;
                top.classList.toggle('d-none', !show);
                top.classList.toggle('d-flex', show);
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        })();

        // ---------- sections fade up once as they come into view ----------
        (function () {
            var items = document.querySelectorAll('.reveal');
            if (!document.documentElement.classList.contains('js-reveal') || !('IntersectionObserver' in window)) {
                items.forEach(function (n) { n.classList.add('is-in'); });
                return;
            }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
                });
            }, { rootMargin: '0px 0px -8% 0px' });
            items.forEach(function (n) { io.observe(n); });
        })();
    </script>
    <script>
        // ---- Theme switch: dark (default) <-> sky, remembered in this browser ----
        (function () {
            var html = document.documentElement;
            var btn = document.getElementById('themeToggle');
            if (!btn) return;

            function current() { return html.getAttribute('data-theme') === 'sky' ? 'sky' : 'dark'; }
            function label() {
                btn.setAttribute('aria-label', current() === 'sky' ? 'Switch to dark theme' : 'Switch to sky theme');
            }
            function setTheme(next) {
                if (next === 'sky') html.setAttribute('data-theme', 'sky'); else html.removeAttribute('data-theme');
                try { localStorage.setItem('pabarang.landingTheme', next); } catch (e) {}
                label();
            }
            function reduced() {
                var r = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                try { r = r || localStorage.getItem('pabarang.reduceMotion') === '1'; } catch (e) {}
                return r;
            }
            label();

            btn.addEventListener('click', function () {
                var next = current() === 'sky' ? 'dark' : 'sky';
                // Weak phones and older browsers switch instantly: any animation of a full-page
                // color change stutters there. Others get a short cross-fade (opacity only, see ::view-transition).
                if (reduced() || html.classList.contains('low-end') || !document.startViewTransition) { setTheme(next); return; }
                document.startViewTransition(function () { setTheme(next); });
            });
        })();
    </script>
    <script>
        // Installable app: register the small offline-only service worker (public/sw.js)
        // (browsers only allow this on https or localhost)
        if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
            window.addEventListener('load', function () { navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(function () {}); });
        }
    </script>
    @stack('scripts')
    {{-- Motion + Anime.js from a CDN. Home and phones do without them (CSS only), to stay light on mobile data. --}}
    @unless (request()->is('/'))
        <script>
            if (!document.documentElement.classList.contains('low-end')) {
                var tugonMotionScript = document.createElement('script');
                tugonMotionScript.type = 'module';
                tugonMotionScript.src = "{{ asset('js/tugon-motion.js') }}";
                document.body.appendChild(tugonMotionScript);
            }
        </script>
    @endunless
</body>
</html>
