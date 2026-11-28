{{--
  Site footer for every public page (layouts/public and Check Status).
  Self-contained: own styles, uses the page's color tokens
  (--txt, --txt-dim, --line, --accent) with fallbacks. Stays dark in the sky theme (#contact-footer).
  On About the Contact column is skipped, because that page already has a full Contact section.
--}}
@php
    $signedIn = (bool) session('resident_logged_in');
    $showContact = ! request()->is('about');
    $officeHours = config('pabarang.office_hours');
    $officePhone = config('pabarang.office_phone');
    $officeEmail = config('pabarang.office_email');
@endphp
<footer id="contact-footer" class="sf">
    <div class="container sf-inner">
        <div class="sf-grid {{ $showContact ? '' : 'sf-grid-3' }}">
            {{-- Brand --}}
            <div class="sf-brand">
                <a href="{{ url('/') }}" class="sf-logo">
                    <span class="sf-logo-mark">@include('partials.tugon-logo')</span>Tugon
                </a>
                <p class="sf-blurb">{{ __("Barangay Alejal's portal for reporting concerns, requesting documents and reading barangay news.") }}</p>
                @if (config('pabarang.facebook_url'))
                    <a class="sf-social" href="{{ config('pabarang.facebook_url') }}" target="_blank" rel="noopener">
                        <i class="ti ti-brand-facebook" aria-hidden="true"></i> {{ __('Barangay Facebook page') }}
                    </a>
                @endif
            </div>

            {{-- Explore --}}
            <nav class="sf-col" aria-label="{{ __('Explore') }}">
                <h2 class="sf-head">{{ __('Explore') }}</h2>
                <ul class="sf-links">
                    <li><a href="{{ url('/report') }}">{{ __('Report a concern') }}</a></li>
                    <li><a href="{{ url('/check-status') }}">{{ __('Check status') }}</a></li>
                    <li><a href="{{ url('/services') }}">{{ __('Services') }}</a></li>
                    @if ($signedIn)
                        <li><a href="{{ url('/home') }}">{{ __('My account') }}</a></li>
                    @else
                        <li><a href="{{ url('/register') }}">{{ __('Create a resident account') }}</a></li>
                    @endif
                </ul>
            </nav>

            {{-- Barangay --}}
            <nav class="sf-col" aria-label="{{ __('Barangay') }}">
                <h2 class="sf-head">{{ __('Barangay') }}</h2>
                <ul class="sf-links">
                    <li><a href="{{ url('/about') }}#officials">{{ __('Officials') }}</a></li>
                    <li><a href="{{ url('/about') }}#transparency">{{ __('Transparency') }}</a></li>
                    <li><a href="{{ url('/about') }}#map">{{ __('Map') }}</a></li>
                    <li><a href="{{ url('/') }}#news">{{ __('News') }}</a></li>
                </ul>
            </nav>

            {{-- Contact --}}
            @if ($showContact)
                <div class="sf-col">
                    <h2 class="sf-head">{{ __('Contact') }}</h2>
                    <ul class="sf-contact">
                        <li><i class="ti ti-map-pin" aria-hidden="true"></i><span>{{ __('Barangay Alejal Hall, Carmen, Davao del Norte') }}</span></li>
                        @if ($officeHours)
                            <li><i class="ti ti-clock" aria-hidden="true"></i><span>{{ $officeHours }}</span></li>
                        @endif
                        @if ($officePhone)
                            <li><i class="ti ti-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^\d+]/', '', $officePhone) }}">{{ $officePhone }}</a></li>
                        @endif
                        @if ($officeEmail)
                            <li><i class="ti ti-mail" aria-hidden="true"></i><a href="mailto:{{ $officeEmail }}">{{ $officeEmail }}</a></li>
                        @endif
                    </ul>
                    <a class="sf-sos" href="tel:{{ \App\Support\EmergencyTeam::dialNumber() }}">
                        <i class="ti ti-phone-call" aria-hidden="true"></i>
                        <span>{{ \App\Support\EmergencyTeam::hotline() ? __('Emergency team') : __('Emergency') }}: {{ \App\Support\EmergencyTeam::displayNumber() }}</span>
                    </a>
                </div>
            @endif
        </div>

        <div class="sf-bottom">
            <span>© {{ date('Y') }} Tugon, Barangay Alejal</span>
            <a href="https://privacy.gov.ph/data-privacy-act/" target="_blank" rel="noopener">{{ __('Data Privacy Act (RA 10173)') }}</a>
        </div>
    </div>

    {{-- Large faded name along the bottom edge, decoration only --}}
    <div class="sf-wordmark" aria-hidden="true">Tugon</div>
</footer>

<style>
    .sf { position: relative; overflow: hidden; background: #02161A; color: var(--txt-dim, #9FB8BE);
        border-top: 1px solid var(--line, rgba(255,255,255,.13)); }
    /* Sky theme: the footer stays deep blue, so its text keeps the light colors */
    [data-theme="sky"] .sf { --txt: #E4ECEE; --txt-dim: #C1D2D1; --line: rgba(255,255,255,.14); --accent: #87DADE; background: #003A39; }
    .sf-inner { position: relative; z-index: 1; padding-top: var(--space-7, 64px); }
    .sf-grid { display: grid; gap: var(--space-5, 32px); grid-template-columns: 1fr 1fr; }
    .sf-brand { grid-column: 1 / -1; max-width: 26rem; }
    @media (min-width: 992px) {
        .sf-grid { grid-template-columns: 1.6fr 1fr 1fr 1.4fr; gap: var(--space-6, 48px); }
        .sf-grid.sf-grid-3 { grid-template-columns: 2fr 1fr 1fr; }
        .sf-brand { grid-column: auto; }
    }

    .sf-logo { display: inline-flex; align-items: center; gap: var(--space-2, 8px); color: var(--txt, #ECF2F3);
        font-weight: 800; font-size: 1.25rem; text-decoration: none; }
    .sf-logo-mark { display: inline-flex; width: 2rem; height: 2rem; border-radius: .5rem; overflow: hidden; }
    .sf-blurb { margin: var(--space-3, 16px) 0 0; font-size: .9375rem; line-height: 1.6; }
    .sf-social { display: inline-flex; align-items: center; gap: var(--space-2, 8px); margin-top: var(--space-3, 16px);
        padding: var(--space-2, 8px) var(--space-3, 16px); border: 1px solid var(--line, rgba(255,255,255,.13)); border-radius: 999px;
        color: var(--txt, #ECF2F3); font-size: .9375rem; font-weight: 600; text-decoration: none; transition: border-color .2s; }
    .sf-social:hover { border-color: var(--accent, #22C8D0); color: var(--txt, #ECF2F3); }

    .sf-head { margin: 0 0 var(--space-3, 16px); font-size: .8125rem; font-weight: 700; letter-spacing: .06em;
        text-transform: uppercase; color: var(--txt, #ECF2F3); }
    .sf-links, .sf-contact { list-style: none; margin: 0; padding: 0; display: grid; gap: var(--space-2, 8px); font-size: .9375rem; }
    .sf-links a, .sf-contact a { color: var(--txt-dim, #9FB8BE); text-decoration: none; transition: color .2s; }
    .sf-links a:hover, .sf-contact a:hover { color: var(--accent, #22C8D0); }
    /* The arrow slides in on hover (transform and opacity only) */
    .sf-links a { display: inline-flex; align-items: center; gap: var(--space-1, 4px); }
    .sf-links a::after { content: '\2192'; opacity: 0; transform: translateX(-4px); transition: opacity .2s cubic-bezier(.2,.8,.2,1), transform .2s cubic-bezier(.2,.8,.2,1); }
    .sf-links a:hover::after, .sf-links a:focus-visible::after { opacity: 1; transform: none; }
    .sf-contact li { display: flex; gap: var(--space-2, 8px); align-items: flex-start; min-width: 0; overflow-wrap: anywhere; }
    .sf-contact i { color: var(--accent, #22C8D0); margin-top: .2rem; }

    /* Emergency number: red is kept for emergencies only */
    .sf-sos { display: inline-flex; align-items: center; gap: var(--space-2, 8px); margin-top: var(--space-3, 16px);
        color: #F08A8A; font-size: .9375rem; font-weight: 700; text-decoration: none; }
    .sf-sos:hover { color: #F5A9A9; }

    .sf-bottom { display: flex; flex-wrap: wrap; justify-content: space-between; gap: var(--space-2, 8px) var(--space-4, 24px);
        margin-top: var(--space-6, 48px); padding: var(--space-3, 16px) 0; border-top: 1px solid var(--line, rgba(255,255,255,.13)); font-size: .8125rem; }
    .sf-bottom a { color: var(--txt-dim, #9FB8BE); text-decoration: none; }
    .sf-bottom a:hover { color: var(--accent, #22C8D0); }

    .sf-wordmark { margin: 0 0 -.18em; padding: 0 var(--space-3, 16px); text-align: center; font-weight: 800; letter-spacing: -0.05em;
        line-height: .9; font-size: clamp(5rem, 24vw, 18rem); color: transparent; user-select: none; pointer-events: none;
        background: linear-gradient(180deg, rgba(34,200,208,.16), rgba(34,200,208,0) 85%); -webkit-background-clip: text; background-clip: text; }

    .sf a:focus-visible { outline: 3px solid var(--accent, #22C8D0); outline-offset: 2px; border-radius: 4px; }
    @media (max-width: 575.98px) {
        .sf-inner { padding-top: var(--space-6, 48px); }
        .sf-bottom { flex-direction: column; }
    }
    @media (prefers-reduced-motion: reduce) {
        .sf-links a::after, .sf-social { transition: none; }
    }
</style>
