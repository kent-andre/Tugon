{{-- About: what Tugon is, transparency totals, the council, and how to reach the hall. Layout: layouts/public. --}}
@extends('layouts.public')

@section('title', 'About')
@section('description', 'About Tugon and Barangay Alejal: how reports are handled, the barangay council, and how to reach the barangay hall.')

@section('content')
    <section class="hero-bg page-hero position-relative overflow-hidden">
        <div class="container position-relative hero-inner">
            <div class="hero-copy">
                <h1>{{ __('About Tugon') }}</h1>
                <p class="hero-lede mb-0">
                    {{ __('How Barangay Alejal hears residents out, and shows what is being done about it. Here is who runs it, how reports are handled, and how to reach the hall.') }}
                </p>
                <nav class="page-jump" aria-label="{{ __('On this page') }}">
                    <a href="#about"><i class="ti ti-info-circle" aria-hidden="true"></i> {{ __('The platform') }}</a>
                    <a href="#transparency"><i class="ti ti-chart-donut" aria-hidden="true"></i> {{ __('Transparency') }}</a>
                    <a href="#officials"><i class="ti ti-users-group" aria-hidden="true"></i> {{ __('Officials') }}</a>
                    <a href="#map"><i class="ti ti-map-2" aria-hidden="true"></i> {{ __('Map') }}</a>
                    <a href="#contact"><i class="ti ti-map-pin" aria-hidden="true"></i> {{ __('Contact') }}</a>
                </nav>
            </div>
        </div>
    </section>

        <section id="about" class="section-py" style="background:var(--ink);">
        <div class="container">
            {{-- 1. Intro: what Tugon is, with a smaller photo beside it --}}
            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    <div class="eyebrow">{{ __('The platform') }}</div>
                    <h2 class="font-display fw-bold mb-3 text-white">{{ __('What Tugon is for') }}</h2>
                    <p class="about-lead">
                        {!! __(':tugon is Filipino for "response." It is Barangay Alejal\'s online help desk: send a concern to the barangay, see who is handling it, and know when it is fixed.', ['tugon' => '<strong class="text-white">Tugon</strong>']) !!}
                    </p>
                    <p class="about-lead">{{ __('Before Tugon, a concern meant a trip to the barangay hall and no easy way to follow up. Now residents can send it from their phone, get a tracking code, and watch it move until it is resolved.') }}</p>

                    <dl class="about-facts">
                        <div><dt>{{ __('Open') }}</dt><dd>24/7</dd></div>
                        <div><dt>{{ __('Languages') }}</dt><dd>3</dd></div>
                        <div><dt>{{ __('Account needed to report') }}</dt><dd>{{ __('None') }}</dd></div>
                    </dl>
                </div>
                <div class="col-lg-5">
                    {{-- Photo slideshow: fades to the next picture every few seconds --}}
                    <div class="about-photo-card" data-slideshow>
                        @foreach ([
                            ['src' => 'images/community1.jpg', 'alt' => 'Barangay Alejal community', 'caption' => 'Residents at a barangay assembly in Alejal.', 'position' => 'center'],
                            ['src' => 'images/assembly-day-banner.jpg', 'alt' => 'Barangay Assembly Day banner, 2nd semester 2026', 'caption' => 'Barangay Assembly Day, November 8, 2026.', 'position' => '30% center'],
                            ['src' => 'images/assembly-day-registration.jpg', 'alt' => 'Residents lining up to register at the Barangay Alejal gym', 'caption' => 'Residents registering at the Alejal gym.', 'position' => 'center'],
                        ] as $i => $slide)
                            <figure class="about-slide {{ $i === 0 ? 'is-active' : '' }}">
                                <img src="{{ asset($slide['src']) }}" alt="{{ __($slide['alt']) }}" style="object-position: {{ $slide['position'] }};" loading="lazy">
                                <figcaption>{{ __($slide['caption']) }}</figcaption>
                            </figure>
                        @endforeach
                        <div class="about-dots">
                            @for ($i = 0; $i < 3; $i++)
                                <button type="button" class="{{ $i === 0 ? 'is-active' : '' }}" aria-label="{{ __('Show photo :n', ['n' => $i + 1]) }}"></button>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            {{-- How to get an account --}}
            <div class="about-block">
                <div class="eyebrow">{{ __('Get started') }}</div>
                <h2 class="font-display fw-bold mb-3 text-white">{{ __('How to get an account') }}</h2>
                <p class="about-lead">{{ __('You can report a concern without an account. Sign up to request documents and keep track of all your reports in one place.') }}</p>

                {{-- Progress track: lights up as each step's scene plays (desktop only) --}}
                <div class="hs-track" id="hsTrack" aria-hidden="true">
                    <div class="hs-track-line"><i></i><b></b></div>
                    <span class="hs-node"><i class="ti ti-user-plus"></i></span>
                    <span class="hs-node"><i class="ti ti-shield-check"></i></span>
                    <span class="hs-node"><i class="ti ti-mail-opened"></i></span>
                </div>

                {{-- Each card plays a short scene of its step, one after another --}}
                <ol class="hs-steps list-unstyled" id="hsSteps">
                    <li class="hs-card" tabindex="0">
                        <div class="hs-scene" aria-hidden="true">
                            <div class="hs-form">
                                <div class="hs-form-head"><i></i><i></i><i></i></div>
                                <div class="hs-field"><b style="--w:72%"></b></div>
                                <div class="hs-field"><b style="--w:48%"></b></div>
                                <div class="hs-form-row">
                                    <span class="hs-id"><i class="ti ti-id"></i></span>
                                    <span class="hs-btn">{{ __('Register') }}</span>
                                </div>
                            </div>
                            <i class="ti ti-pointer hs-cursor"></i>
                        </div>
                        <div class="hs-card-head"><span class="step-num">1</span><strong>{{ __('Register') }}</strong></div>
                        <p>{{ __('Tap') }} <a href="{{ url('/register') }}" class="text-accent fw-semibold">{{ __('Register') }}</a> {{ __('and fill out the form with a valid ID.') }}</p>
                    </li>
                    <li class="hs-card" tabindex="0">
                        <div class="hs-scene" aria-hidden="true">
                            <div class="hs-doc">
                                <span class="hs-doc-avatar"><i class="ti ti-user"></i></span>
                                <span class="hs-doc-line" style="--w:80%"></span>
                                <span class="hs-doc-line" style="--w:62%"></span>
                                <span class="hs-doc-line" style="--w:72%"></span>
                                <span class="hs-doc-line" style="--w:40%"></span>
                                <span class="hs-stamp"><i class="ti ti-check"></i></span>
                            </div>
                            <i class="ti ti-search hs-lens"></i>
                        </div>
                        <div class="hs-card-head"><span class="step-num">2</span><strong>{{ __('Get approved') }}</strong></div>
                        <p>{{ __('A barangay official checks your details and approves your account.') }}</p>
                    </li>
                    <li class="hs-card" tabindex="0">
                        <div class="hs-scene" aria-hidden="true">
                            <div class="hs-phone">
                                <div class="hs-notif"><i class="ti ti-mail"></i><span></span></div>
                                <span class="hs-lock"><i class="ti ti-lock"></i><i class="ti ti-lock-open"></i></span>
                            </div>
                            <i class="ti ti-mail hs-envelope"></i>
                            <span class="hs-burst"><i></i><i></i><i></i><i></i><i></i><i></i></span>
                        </div>
                        <div class="hs-card-head"><span class="step-num">3</span><strong>{{ __('Log in') }}</strong></div>
                        <p>{{ __('You get an email once approved. Then you can log in.') }}</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    {{-- ============ TRANSPARENCY: barangay-wide totals (moved here from the resident pages) ============ --}}
    @php
        // Totals only, never single reports. The page still loads if the table is missing.
        $tp = null;
        try { $tp = \App\Support\TransparencyStats::get(); } catch (\Throwable $e) {}
    @endphp

    <section id="transparency" class="section-py" style="background:var(--ink-2);">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <div class="eyebrow">{{ __('Transparency') }}</div>
                <h2 class="font-display fw-bold mb-2 text-white">{{ __('How reports are being handled') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('How the barangay is handling reports sent through Tugon. Totals only, with no names or details.') }}</p>
            </div>

            @if (! $tp || $tp['total'] === 0)
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('No reports yet. Totals will appear here once residents start sending concerns.') }}</p>
            @else
                <dl class="tp-stats">
                    <div><dt>{{ __('Reports received') }}</dt><dd data-count="{{ $tp['total'] }}">{{ number_format($tp['total']) }}</dd></div>
                    <div><dt>{{ __('Resolved') }}</dt><dd data-count="{{ $tp['resolved'] }}">{{ number_format($tp['resolved']) }}</dd></div>
                    <div><dt>{{ __('Resolution rate') }}</dt><dd data-count="{{ $tp['rate'] }}" data-suffix="%">{{ $tp['rate'] }}%</dd></div>
                    <div>
                        <dt>{{ __('Average time to resolve') }}</dt>
                        <dd>{{ $tp['showAvg'] ? $tp['avgDays'] . ' days' : 'Not yet' }}</dd>
                        @unless ($tp['showAvg'])<span class="tp-note">{{ __('Shown after :count resolved reports', ['count' => \App\Support\TransparencyStats::MIN_FOR_AVERAGE]) }}</span>@endunless
                    </div>
                </dl>

                <div class="tp-charts">
                    <figure class="tp-chart">
                        <figcaption>{{ __('By status') }}</figcaption>
                        <div class="tp-canvas tp-canvas-round"><canvas id="tpStatus" aria-label="{{ __('Reports by status') }}"></canvas></div>
                    </figure>
                    <figure class="tp-chart">
                        <figcaption>{{ __('By category') }}</figcaption>
                        <div class="tp-canvas"><canvas id="tpCategory" aria-label="{{ __('Reports by category') }}"></canvas></div>
                    </figure>
                    <figure class="tp-chart">
                        <figcaption>{{ __('By purok') }}</figcaption>
                        <div class="tp-canvas"><canvas id="tpPurok" aria-label="{{ __('Reports by purok') }}"></canvas></div>
                    </figure>
                </div>
                <p class="fs-xs mt-3 mb-0" style="color:var(--txt-dim);">{{ __('Figures as of :time', ['time' => $tp['asOf']]) }}</p>
            @endif
        </div>
    </section>

    {{-- ============ OFFICIALS: hierarchy chart ============ --}}
    @php
        // From the Officials page (admin). Barangay Council only, in the roster order.
        $officials = collect();
        try { $officials = \App\Models\Official::where('group', 'council')->ordered()->get(); } catch (\Throwable $e) {}

        // Captain on top. If nobody is marked Punong Barangay, the first in the roster leads.
        $captain = $officials->first(fn ($o) => $o->position === 'Punong Barangay') ?? $officials->first();
        $rest = $captain ? $officials->reject(fn ($o) => $o->is($captain))->values() : collect();

        // Kagawads in one group, everyone else (SK Chair, Secretary, Treasurer) in the next
        $isKagawad = fn ($o) => str_contains(strtolower($o->position ?? ''), 'kagawad') || str_contains(strtolower($o->position ?? ''), 'councilor');
        $kagawads = $rest->filter($isKagawad)->values();
        $others = $rest->reject($isKagawad)->values();

        $orgGroups = [];
        if ($kagawads->isNotEmpty()) $orgGroups[] = ['label' => 'Barangay Kagawad', 'people' => $kagawads];
        if ($others->isNotEmpty()) $orgGroups[] = ['label' => $kagawads->isNotEmpty() ? 'Other officials' : 'Council members', 'people' => $others];

        // Two letters shown when an official has no photo
        $initials = fn ($name) => collect(preg_split('/\s+/', trim(preg_replace('/^(Hon\.?|Kgd\.?)\s+/i', '', (string) $name))))
            ->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
        $roleName = fn ($o) => $o->position === 'Punong Barangay' ? 'Barangay Captain' : $o->position;

        // What the pop-up card shows. Empty fields are left out, so nothing is shown that the admin did not enter.
        $cardData = fn ($o) => array_filter([
            'name' => $o->name,
            'role' => __($roleName($o)),
            'initials' => $initials($o->name),
            'photo' => $o->photoUrl(),
            'committee' => $o->committee,
            'term' => $o->term,
            'birthdate' => $o->birthdate?->translatedFormat('F j, Y'),
            'age' => $o->age() !== null ? __(':age years old', ['age' => $o->age()]) : null,
            'contact' => $o->contact,
            'email' => $o->email,
            'bio' => $o->bio,
        ], fn ($value) => filled($value));
    @endphp
    <section id="officials" class="section-py" style="background:var(--ink);">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <div class="eyebrow">{{ __('Officials') }}</div>
                <h2 class="font-display fw-bold mb-2 text-white">{{ __('Barangay Officials') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('The Barangay Council of Alejal.') }}</p>
            </div>

            @if ($officials->isEmpty())
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('The list of officials will appear here soon.') }}</p>
            @else
                <div class="org">
                    <div class="org-top {{ count($orgGroups) ? 'has-below' : '' }}">
                        <button type="button" class="org-node org-node-lead" data-official='@json($cardData($captain))' aria-haspopup="dialog">
                            <span class="org-photo">
                                <span class="org-initials">{{ $initials($captain->name) }}</span>
                                @if ($captain->photoUrl())
                                    <img src="{{ $captain->photoUrl() }}" alt="" loading="lazy" onerror="this.remove()">
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="org-name">{{ $captain->name }}</span>
                                <span class="org-role">{{ $roleName($captain) }}</span>
                            </span>
                        </button>
                    </div>

                    @foreach ($orgGroups as $group)
                        <div class="org-group">
                            <div class="org-label">{{ __($group['label']) }}</div>
                            <div class="org-grid">
                                @foreach ($group['people'] as $person)
                                    <button type="button" class="org-node" data-official='@json($cardData($person))' aria-haspopup="dialog">
                                        <span class="org-photo">
                                            <span class="org-initials">{{ $initials($person->name) }}</span>
                                            @if ($person->photoUrl())
                                                <img src="{{ $person->photoUrl() }}" alt="" loading="lazy" onerror="this.remove()">
                                            @endif
                                        </span>
                                        <span class="org-name">{{ $person->name }}</span>
                                        <span class="org-role">{{ $roleName($person) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- One pop-up card, filled in by the script below from the official that was tapped --}}
                <dialog id="officialCard" class="oc" aria-labelledby="ocName">
                    <button type="button" class="oc-close" data-oc-close aria-label="{{ __('Close') }}"><i class="ti ti-x" aria-hidden="true"></i></button>
                    <div class="oc-head">
                        <span class="org-photo oc-photo"><span class="org-initials" id="ocInitials"></span></span>
                        <div class="min-w-0">
                            <h3 class="oc-name" id="ocName"></h3>
                            <p class="oc-role" id="ocRole"></p>
                        </div>
                    </div>
                    <dl class="oc-facts">
                        <div data-oc-row="committee"><dt>{{ __('Committee') }}</dt><dd></dd></div>
                        <div data-oc-row="term"><dt>{{ __('Term') }}</dt><dd></dd></div>
                        <div data-oc-row="birthdate"><dt>{{ __('Birthdate') }}</dt><dd></dd></div>
                        <div data-oc-row="age"><dt>{{ __('Age') }}</dt><dd></dd></div>
                        <div data-oc-row="contact"><dt>{{ __('Contact') }}</dt><dd><a href="#"></a></dd></div>
                        <div data-oc-row="email"><dt>{{ __('Email') }}</dt><dd><a href="#"></a></dd></div>
                    </dl>
                    <p class="oc-bio" data-oc-row="bio"></p>
                </dialog>
            @endif
        </div>
    </section>

    @include('partials.alejal-map')

    {{-- ============ CONTACT: three ways to reach the barangay, most urgent first ============ --}}
    @php
        $hasTeamHotline = (bool) \App\Support\EmergencyTeam::hotline();
        $officePhone = config('pabarang.office_phone');
        $officeEmail = config('pabarang.office_email');
        $hallAddress = __('Barangay Alejal Hall, Carmen, Davao del Norte');
    @endphp
    <section id="contact" class="section-py" style="background:var(--ink);">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <h2 class="font-display fw-bold mb-2 text-white">{{ __('Visit or call the barangay hall') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('Pick the way that fits how urgent it is.') }}</p>
            </div>

            <ol class="reach list-unstyled mb-0" id="reach">
                <li class="reach-row is-sos" style="--i:0">
                    <span class="reach-node" aria-hidden="true"><i class="ti ti-phone-call"></i><span class="reach-ping"></span></span>
                    <div class="reach-what">
                        <p class="reach-when">{{ __('Right now') }}</p>
                        <h3 class="reach-title">{{ __('Someone is hurt or in danger') }}</h3>
                        <p class="reach-desc">{{ __('Fire, an accident, a crime happening. Call first. A Tugon report is not an emergency response.') }}</p>
                    </div>
                    <div class="reach-do">
                        <span class="reach-label">{{ $hasTeamHotline ? __('Barangay emergency team') : __('National emergency hotline') }}</span>
                        <a class="reach-number" href="tel:{{ \App\Support\EmergencyTeam::dialNumber() }}">{{ \App\Support\EmergencyTeam::displayNumber() }}</a>
                        <span class="reach-meta">{{ $hasTeamHotline ? __('911 national emergency · 117 PNP') : __('117 PNP hotline') }}</span>
                    </div>
                </li>

                <li class="reach-row" style="--i:1">
                    <span class="reach-node" aria-hidden="true"><i class="ti ti-device-mobile-message"></i></span>
                    <div class="reach-what">
                        <p class="reach-when">{{ __('Any time, day or night') }}</p>
                        <h3 class="reach-title">{{ __('Something the barangay should fix') }}</h3>
                        <p class="reach-desc">{{ __('Send a report from your phone, no account needed. You get a tracking code and can follow it until it is resolved.') }}</p>
                    </div>
                    <div class="reach-do">
                        <a class="reach-link" href="{{ url('/report') }}">{{ __('Send a report') }} <i class="ti ti-arrow-right" aria-hidden="true"></i></a>
                    </div>
                </li>

                <li class="reach-row" style="--i:2">
                    <span class="reach-node" aria-hidden="true"><i class="ti ti-building-community"></i></span>
                    <div class="reach-what">
                        <p class="reach-when">{{ config('pabarang.office_hours') ?: __('Weekdays, during office hours') }}</p>
                        <h3 class="reach-title">{{ __('Face to face at the hall') }}</h3>
                        <p class="reach-desc">{{ __('For anything Tugon cannot handle online. Talk to an official, sign papers, or settle a matter in person.') }}</p>
                    </div>
                    <div class="reach-do">
                        <span class="reach-address">{{ $hallAddress }}</span>
                        <div class="reach-actions">
                            <button type="button" class="reach-copy" data-copy="{{ $hallAddress }}" data-done="{{ __('Copied') }}">
                                <span class="reach-copy-icon" aria-hidden="true"><i class="ti ti-copy"></i><i class="ti ti-check"></i></span>
                                <span aria-live="polite">{{ __('Copy address') }}</span>
                            </button>
                            <a class="reach-link is-quiet" href="#map">{{ __('See it on the map') }} <i class="ti ti-arrow-up" aria-hidden="true"></i></a>
                        </div>
                        @if ($officePhone)
                            <a class="reach-meta" href="tel:{{ preg_replace('/[^\d+]/', '', $officePhone) }}"><i class="ti ti-phone" aria-hidden="true"></i> {{ $officePhone }}</a>
                        @endif
                        @if ($officeEmail)
                            <a class="reach-meta" href="mailto:{{ $officeEmail }}"><i class="ti ti-mail" aria-hidden="true"></i> {{ $officeEmail }}</a>
                        @endif
                    </div>
                </li>
            </ol>
        </div>
    </section>

@endsection

@include('partials.scroll-motion')

@push('styles')
<style>
    #about, #transparency, #officials, #map, #contact { scroll-margin-top: 5rem; }

    /* Officials are buttons now: tap one to open their card */
    button.org-node { font: inherit; color: inherit; cursor: pointer; transition: transform .2s var(--ease); }
    button.org-node:not(.org-node-lead) { border: 0; }
    button.org-node .org-name, button.org-node .org-role { display: block; }
    button.org-node:hover { transform: translateY(-4px); }
    button.org-node:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

    /* Official's pop-up card */
    .oc { width: min(28rem, calc(100% - var(--space-5))); padding: var(--space-5) var(--space-4) var(--space-4); border: 1px solid var(--line);
        border-radius: var(--space-3); background: var(--ink-2); color: var(--txt); box-shadow: 0 var(--space-4) var(--space-7) rgba(0,0,0,.5); }
    .oc::backdrop { background: rgba(2,12,14,.7); }
    .oc[open] { animation: ocIn .3s var(--ease); }
    @keyframes ocIn { from { opacity: 0; transform: translateY(16px) scale(.98); } to { opacity: 1; transform: none; } }
    .oc-close { position: absolute; top: var(--space-2); right: var(--space-2); width: 44px; height: 44px; display: grid; place-items: center;
        border: 0; border-radius: 50%; background: transparent; color: var(--txt-dim); font-size: 1.25rem; cursor: pointer; }
    .oc-close:hover { color: var(--txt); background: var(--ink-3); }
    .oc-head { display: flex; align-items: center; gap: var(--space-3); margin-bottom: var(--space-4); padding-right: var(--space-5); }
    .org-photo.oc-photo { width: 96px; height: 96px; }
    .oc-photo .org-initials { font-size: var(--fs-h3); }
    .oc-name { font-size: var(--fs-h3); font-weight: 700; margin: 0 0 var(--space-1); overflow-wrap: anywhere; }
    .oc-role { color: var(--accent); font-size: var(--fs-small); margin: 0; }
    .oc-facts { margin: 0; display: grid; gap: var(--space-2); }
    .oc-facts > div { display: grid; grid-template-columns: 7.5rem 1fr; gap: var(--space-3); padding-top: var(--space-2); border-top: 1px solid var(--line); }
    .oc-facts dt { font-weight: 600; font-size: var(--fs-small); color: var(--txt-dim); }
    .oc-facts dd { margin: 0; font-size: var(--fs-small); overflow-wrap: anywhere; }
    .oc-facts a { color: var(--accent); }
    .oc-bio { margin: var(--space-4) 0 0; font-size: var(--fs-small); line-height: 1.6; color: var(--txt-dim); max-width: 65ch; }
    [data-oc-row][hidden] { display: none; }
    @media (prefers-reduced-motion: reduce) {
        .oc[open] { animation: none; }
        button.org-node { transition: none; }
        button.org-node:hover { transform: none; }
    }</style>
@endpush

@push('scripts')
    <script>
        // Officials: tapping one opens their card. Rows with no saved value stay hidden.
        (function () {
            var card = document.getElementById('officialCard');
            if (!card || typeof card.showModal !== 'function') return;
            var photo = card.querySelector('.oc-photo');

            document.querySelectorAll('[data-official]').forEach(function (node) {
                node.addEventListener('click', function () {
                    var d = JSON.parse(node.dataset.official);
                    document.getElementById('ocName').textContent = d.name;
                    document.getElementById('ocRole').textContent = d.role;
                    document.getElementById('ocInitials').textContent = d.initials;

                    var old = photo.querySelector('img');
                    if (old) old.remove();
                    if (d.photo) {
                        var img = document.createElement('img');
                        img.src = d.photo; img.alt = '';
                        img.onerror = function () { img.remove(); };
                        photo.appendChild(img);
                    }

                    card.querySelectorAll('[data-oc-row]').forEach(function (row) {
                        var key = row.dataset.ocRow, value = d[key];
                        row.hidden = !value;
                        if (!value) return;
                        if (key === 'contact' || key === 'email') {
                            var link = row.querySelector('a');
                            link.textContent = value;
                            link.href = key === 'email' ? 'mailto:' + value : 'tel:' + value.replace(/[^0-9+]/g, '');
                        } else {
                            (row.querySelector('dd') || row).textContent = value;
                        }
                    });
                    card.showModal();
                });
            });

            card.querySelector('[data-oc-close]').addEventListener('click', function () { card.close(); });
            // Tapping the dark area outside the card closes it too
            card.addEventListener('click', function (e) {
                if (e.target !== card) return;
                var r = card.getBoundingClientRect();
                if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) card.close();
            });
        })();
    </script>
    <script>
        // How to get an account: plays each card's scene in turn and moves the
        // progress track along, once. Pauses on hover/focus and while off screen; afterwards
        // hovering a card just replays its scene.
        (function () {
            var list = document.getElementById('hsSteps');
            var track = document.getElementById('hsTrack');
            if (!list || !track) return;
            var cards = Array.prototype.slice.call(list.children);
            var nodes = track.querySelectorAll('.hs-node');
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                track.classList.add('is-done');
                nodes.forEach(function (n) { n.classList.add('is-lit'); });
                return;
            }
            list.classList.add('is-animated');
            var current = -1, timer = null, visible = false, hovering = false, finished = false;

            function show(n) {
                current = n;
                cards.forEach(function (c, i) {
                    c.classList.remove('is-active');
                    c.classList.toggle('is-done', i < n);
                });
                void list.offsetWidth; // restart the scene animations
                cards[n].classList.add('is-active');
                nodes.forEach(function (node, i) {
                    node.classList.toggle('is-lit', i <= n);
                    node.classList.toggle('is-current', i === n);
                });
                track.style.setProperty('--hs-progress', (n / (cards.length - 1)) * 100 + '%');
            }
            // Plays through the steps once, then leaves every step lit
            function finish() {
                clearInterval(timer);
                finished = true;
                cards.forEach(function (c) { c.classList.remove('is-active'); c.classList.add('is-done'); });
                nodes.forEach(function (node) { node.classList.add('is-lit'); node.classList.remove('is-current'); });
                track.classList.add('is-done');
                track.style.setProperty('--hs-progress', '100%');
            }
            function start() {
                clearInterval(timer);
                if (!visible || hovering || finished) return;
                if (current < 0) show(0);
                timer = setInterval(function () {
                    if (current >= cards.length - 1) { finish(); return; }
                    show(current + 1);
                }, 4200);
            }
            function replayScene(card) {
                cards.forEach(function (c) { c.classList.remove('is-active'); });
                void list.offsetWidth;
                card.classList.add('is-active');
            }
            cards.forEach(function (card, i) {
                card.addEventListener('mouseenter', function () {
                    hovering = true;
                    if (finished) { replayScene(card); return; }
                    clearInterval(timer);
                    if (i !== current) show(i);
                });
                card.addEventListener('mouseleave', function () {
                    hovering = false;
                    if (finished) { card.classList.remove('is-active'); return; }
                    start();
                });
                card.addEventListener('focus', function () {
                    if (finished) { replayScene(card); return; }
                    if (i !== current) show(i);
                });
            });
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                if (visible) { start(); } else { clearInterval(timer); }
            }, { threshold: 0.3 }).observe(list);
        })();
    </script>
    <script>
        // Contact: draw the line in when the list scrolls into view, and the "Copy address" button.
        (function () {
            var reach = document.getElementById('reach');
            if (!reach) return;
            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
                && !document.documentElement.classList.contains('low-end')) {
                reach.classList.add('is-armed');
                var io = new IntersectionObserver(function (entries) {
                    if (entries[0].isIntersecting) { reach.classList.add('is-in'); io.disconnect(); }
                }, { threshold: 0.2 });
                io.observe(reach);
            }

            reach.querySelectorAll('.reach-copy').forEach(function (btn) {
                var label = btn.querySelector('[aria-live]');
                var idle = label.textContent, timer = null;
                function done() {
                    btn.classList.add('is-done');
                    label.textContent = btn.dataset.done;
                    clearTimeout(timer);
                    timer = setTimeout(function () { btn.classList.remove('is-done'); label.textContent = idle; }, 2000);
                }
                btn.addEventListener('click', function () {
                    var text = btn.dataset.copy;
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(done, function () {});
                        return;
                    }
                    var area = document.createElement('textarea');
                    area.value = text;
                    area.setAttribute('readonly', '');
                    area.style.position = 'fixed';
                    area.style.opacity = '0';
                    document.body.appendChild(area);
                    area.select();
                    try { if (document.execCommand('copy')) done(); } catch (e) {}
                    area.remove();
                });
            });
        })();
    </script>
    <script>
        // Photo slideshow: shows each photo once, 5 seconds apart, then returns to the
        // first and stops. The dots jump to a photo and end the autoplay.
        (function () {
            var box = document.querySelector('[data-slideshow]');
            if (!box) return;
            var slides = box.querySelectorAll('.about-slide');
            var dots = box.querySelectorAll('.about-dots button');
            var current = 0, timer = null;

            function show(n) {
                current = n;
                slides.forEach(function (s, i) { s.classList.toggle('is-active', i === n); });
                dots.forEach(function (d, i) { d.classList.toggle('is-active', i === n); });
            }
            function start() {
                clearInterval(timer);
                timer = setInterval(function () {
                    var next = (current + 1) % slides.length;
                    show(next);
                    if (next === 0) clearInterval(timer);
                }, 5000);
            }
            dots.forEach(function (d, i) { d.addEventListener('click', function () { clearInterval(timer); show(i); }); });
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) start();
        })();
    </script>

    @if (! empty($tp) && $tp['total'] > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
        <script>
            // Transparency charts. Colors follow the page theme (dark or sky).
            (function () {
                if (!window.Chart) return;
                var tp = @json($tp);
                var charts = [];

                function css(name) { return getComputedStyle(document.documentElement).getPropertyValue(name).trim(); }
                function draw() {
                    charts.forEach(function (c) { c.destroy(); });
                    charts = [];
                    var text = css('--txt-dim'), line = css('--line'), bar = css('--accent');
                    Chart.defaults.font.family = "'Host Grotesk', 'Segoe UI', Arial, sans-serif";
                    Chart.defaults.color = text;
                    var axes = function (horizontal) {
                        var count = { ticks: { precision: 0 }, grid: { color: line }, beginAtZero: true };
                        var names = { grid: { display: false } };
                        return horizontal ? { x: count, y: names } : { x: names, y: count };
                    };
                    var base = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } };

                    charts.push(new Chart(document.getElementById('tpStatus'), {
                        type: 'doughnut',
                        data: { labels: ['Pending', 'In progress', 'Resolved'],
                                datasets: [{ data: tp.byStatus, backgroundColor: ['#E8A93B', '#00A6B6', '#3FB37F'], borderWidth: 0 }] },
                        options: Object.assign({}, base, { cutout: '62%',
                            plugins: { legend: { display: true, position: 'bottom', labels: { boxWidth: 10, padding: 12 } } } })
                    }));
                    charts.push(new Chart(document.getElementById('tpCategory'), {
                        type: 'bar',
                        data: { labels: tp.catLabels, datasets: [{ data: tp.catData, backgroundColor: bar, borderRadius: 4, maxBarThickness: 18 }] },
                        options: Object.assign({}, base, { indexAxis: 'y', scales: axes(true) })
                    }));
                    charts.push(new Chart(document.getElementById('tpPurok'), {
                        type: 'bar',
                        data: { labels: tp.zoneLabels, datasets: [{ data: tp.zoneData, backgroundColor: bar, borderRadius: 4, maxBarThickness: 28 }] },
                        options: Object.assign({}, base, { scales: axes(false) })
                    }));
                }
                draw();
                // Redraw with the new colors when the theme switch is used
                new MutationObserver(function () { setTimeout(draw, 550); })
                    .observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
            })();
        </script>
    @endif

@endpush
