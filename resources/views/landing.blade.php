{{-- Home: hero with the barangay board and tracking box, live strip, bento grid, news. Layout: layouts/public. --}}
@extends('layouts.public')

@section('title', 'Barangay Concern & Incident Reporting')

@section('content')
    @php
        // Live numbers for the strip and the bento tiles (totals only, never single reports)
        $tp = null;
        try { $tp = \App\Support\TransparencyStats::get(); } catch (\Throwable $e) {}
        $hasStats = $tp && $tp['total'] > 0;

        // Faces for the council tile
        $council = collect();
        try { $council = \App\Models\Official::where('group', 'council')->ordered()->get(); } catch (\Throwable $e) {}
        $initials = fn ($name) => collect(preg_split('/\s+/', trim(preg_replace('/^(Hon\.?|Kgd\.?)\s+/i', '', (string) $name))))
            ->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');

        // "Fixed in Alejal": resolved reports officials chose to show (admin > Concerns > Home Page Story)
        $stories = collect();
        try {
            $stories = \App\Models\Concern::where('story_public', true)->where('status', 'resolved')
                ->orderByDesc('resolved_at')->orderByDesc('updated_at')->take(6)->get();
        } catch (\Throwable $e) {}

    @endphp
    {{-- ============ HERO: one message, one main action ============ --}}
    <section id="home" class="hero-bg lp-hero position-relative overflow-hidden">
        <div class="container position-relative hero-inner">
            <div class="hero-copy lp-hero-copy">
                <p class="hero-place"><img src="{{ asset('images/logo.jpg') }}" alt="">{{ __('Barangay Alejal, Carmen, Davao del Norte') }}</p>
                @php
                    // Words the headline types out one after another (each ends with its own period)
                    $heroWords = [__('report.'), __('voice.'), __('concern.'), __('purok.')];
                    $heroWordWidth = max(array_map('mb_strlen', $heroWords));
                @endphp
                {{-- Screen readers get the plain sentence; the typing effect is visual only --}}
                <h1 class="hero-title">
                    <span class="visually-hidden">{{ __('A better barangay starts with your') }} {{ $heroWords[0] }}</span>
                    <span aria-hidden="true">{{ __('A better barangay starts with your') }}
                        <span class="lp-type" data-words='@json($heroWords)' style="--w: {{ $heroWordWidth }}ch;"><span class="lp-type-text">{{ $heroWords[0] }}</span><span class="lp-caret"></span></span>
                    </span>
                </h1>
                <p class="hero-lede">{{ __('Send a concern in a minute, no account needed, then follow it with your tracking code.') }}</p>
                <div class="hero-actions">
                    <a href="{{ url('/report') }}" class="btn btn-accent btn-hero">
                        <i class="ti ti-message-report" aria-hidden="true"></i> {{ __('Report a concern') }}
                    </a>
                    {{-- Track a report straight from Home: Check Status reads ?code= and looks it up --}}
                    <form class="track-box" action="{{ url('/check-status') }}" method="GET" role="search" aria-label="{{ __('Track a report') }}">
                        <label for="heroCode" class="visually-hidden">{{ __('Tracking code') }}</label>
                        <i class="ti ti-search track-ico" aria-hidden="true"></i>
                        <input id="heroCode" name="code" type="text" class="track-input" placeholder="{{ __('Have a code? PB-2026-…') }}"
                               autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="30" required>
                        <button type="submit" class="track-btn">{{ __('Track') }}</button>
                    </form>
                </div>
                {{-- Emergency: the barangay team's live status when a hotline is set, otherwise 911 --}}
                <a href="tel:{{ \App\Support\EmergencyTeam::dialNumber() }}" class="lp-pill">
                    @if (\App\Support\EmergencyTeam::hotline())
                        @php $team = \App\Support\EmergencyTeam::current(); @endphp
                        <span class="team-dot" data-team-dot data-status="{{ $team['status'] }}" aria-hidden="true"></span>
                        <span>{{ __('Barangay team') }} · <span data-team-text>{{ __($team['public']) }}</span></span>
                    @else
                        <i class="ti ti-phone-call" aria-hidden="true"></i>
                        <span>{{ __('In an emergency, call') }}</span>
                    @endif
                    <b>{{ \App\Support\EmergencyTeam::displayNumber() }}</b>
                </a>
            </div>
            {{-- Barangay seal on the right, wide screens only (same file as the small seal above, so no extra download) --}}
            <img src="{{ asset('images/logo.jpg') }}" alt="" class="lp-seal" aria-hidden="true">
        </div>
    </section>

    {{-- ============ LIVE STRIP: real totals and the emergency team, right under the hero ============ --}}
    <section class="pulse-wrap" aria-label="{{ __('Barangay activity') }}">
        <div class="container">
            <div class="pulse reveal">
                <div class="pulse-head">
                    <span class="pulse-live">{{ __('Barangay activity') }}</span>
                    <span class="pulse-asof">{{ __('As of :time', ['time' => now()->format('M j, g:i A')]) }}</span>
                </div>
                @if ($hasStats)
                    <div class="pulse-item">
                        <b class="pulse-num" data-count="{{ $tp['total'] }}">{{ number_format($tp['total']) }}</b>
                        <span>{{ __('reports received') }}</span>
                    </div>
                    <div class="pulse-item">
                        <b class="pulse-num" data-count="{{ $tp['resolved'] }}">{{ number_format($tp['resolved']) }}</b>
                        <span>{{ __('resolved') }}</span>
                    </div>
                    <div class="pulse-item">
                        <b class="pulse-num" data-count="{{ $tp['rate'] }}" data-suffix="%">{{ $tp['rate'] }}%</b>
                        <span>{{ __('resolution rate') }}</span>
                    </div>
                @else
                    <div class="pulse-item"><b class="pulse-num pulse-word">{{ __('Open') }}</b><span>{{ __('to every resident') }}</span></div>
                    <div class="pulse-item"><b class="pulse-num pulse-word">{{ __('Free') }}</b><span>{{ __('no account to report') }}</span></div>
                    <div class="pulse-item"><b class="pulse-num pulse-word">24/7</b><span>{{ __('send reports any time') }}</span></div>
                @endif
            </div>
        </div>
    </section>

    {{-- ============ BENTO: everything Tugon does, in one grid ============ --}}
    <section class="section-py bento-section" style="background:var(--ink);" aria-labelledby="bentoTitle">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <div class="eyebrow">{{ __('Everything in one place') }}</div>
                <h2 id="bentoTitle" class="font-display fw-bold mb-2 text-white">{{ __('What you can do on Tugon') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('Pick what you need. Reporting is open to everyone.') }}</p>
            </div>

            <div class="bento reveal">
                {{-- Big tile: report --}}
                <a href="{{ url('/report') }}" class="bt bt-report">
                    <span class="bt-kicker">{{ __('Open to everyone') }}</span>
                    <span class="bt-title">{{ __('Report a concern') }}</span>
                    <span class="bt-text">{{ __('Safety, streetlights, water, noise or anything else. Add a photo and a pin, and get a tracking code.') }}</span>
                    <span class="bt-cats" aria-hidden="true">
                        @foreach (['ti-shield' => 'Safety', 'ti-leaf' => 'Environment', 'ti-building' => 'Infrastructure', 'ti-droplet' => 'Water', 'ti-bulb' => 'Streetlights', 'ti-volume-off' => 'Noise'] as $icon => $label)
                            <span class="bt-cat"><i class="ti {{ $icon }}"></i>{{ __($label) }}</span>
                        @endforeach
                    </span>
                    <span class="bt-go">{{ __('Start a report') }} <i class="ti ti-arrow-right" aria-hidden="true"></i></span>
                </a>

                {{-- Wide tile: documents --}}
                <a href="{{ url('/services') }}" class="bt bt-docs">
                    <span class="d-flex align-items-start justify-content-between gap-3">
                        <span>
                            <span class="bt-kicker"><i class="ti ti-lock" aria-hidden="true"></i> {{ __('Resident account') }}</span>
                            <span class="bt-title">{{ __('Request documents') }}</span>
                        </span>
                        <span class="bt-arrow"><i class="ti ti-arrow-up-right" aria-hidden="true"></i></span>
                    </span>
                    <span class="bt-docs-list">
                        <span><i class="ti ti-certificate" aria-hidden="true"></i>{{ __('Barangay Clearance') }}</span>
                        <span><i class="ti ti-home" aria-hidden="true"></i>{{ __('Certificate of Residency') }}</span>
                        <span><i class="ti ti-heart-handshake" aria-hidden="true"></i>{{ __('Certificate of Indigency') }}</span>
                        <span><i class="ti ti-building-store" aria-hidden="true"></i>{{ __('Business Clearance') }}</span>
                    </span>
                </a>

                {{-- Small tile: the council --}}
                <a href="{{ url('/about') }}#officials" class="bt bt-council">
                    <span class="bt-faces" aria-hidden="true">
                        @forelse ($council->take(5) as $person)
                            <span class="bt-face">
                                <span>{{ $initials($person->name) }}</span>
                                @if ($person->photoUrl())
                                    <img src="{{ $person->photoUrl() }}" alt="" loading="lazy" onerror="this.remove()">
                                @endif
                            </span>
                        @empty
                            <span class="bt-face"><i class="ti ti-users-group"></i></span>
                        @endforelse
                        @if ($council->count() > 5)
                            <span class="bt-face bt-face-more">+{{ $council->count() - 5 }}</span>
                        @endif
                    </span>
                    <span class="bt-title bt-title-sm">{{ __('Barangay council') }}</span>
                    <span class="bt-text">{{ $council->isNotEmpty() ? $council->count() . ' officials serving Alejal' : 'Meet the officials' }}</span>
                </a>

                {{-- Small tile: resolution rate --}}
                <a href="{{ url('/about') }}#transparency" class="bt bt-rate">
                    <span class="bt-ring" style="--p: {{ $hasStats ? $tp['rate'] : 0 }};" aria-hidden="true">
                        <span>{{ $hasStats ? $tp['rate'] . '%' : '—' }}</span>
                    </span>
                    <span class="bt-title bt-title-sm">{{ __('Transparency') }}</span>
                    <span class="bt-text">
                        @if ($hasStats)
                            {{ number_format($tp['resolved']) }} of {{ number_format($tp['total']) }} reports resolved
                        @else
                            Totals appear once reports come in
                        @endif
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- ============ FIXED IN ALEJAL: resolved reports officials chose to share ============ --}}
    @if ($stories->isNotEmpty())
        @php
            $catIcons = ['Crime/Safety' => 'ti-shield', 'Environment' => 'ti-leaf', 'Infrastructure' => 'ti-building', 'Water Supply' => 'ti-droplet',
                         'Streetlights' => 'ti-bulb', 'Noise' => 'ti-volume-off', 'Other' => 'ti-map-pin'];
        @endphp
        <section class="section-py stories-section" style="background:var(--ink-2);" aria-labelledby="storiesTitle">
            {{-- With one or two stories the heading sits beside the cards on wide screens, so a lone card never floats in empty space --}}
            <div class="container stories-layout {{ $stories->count() <= 2 ? 'is-few' : '' }}" style="--n: {{ $stories->count() }};">
                <div class="stories-head d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 reveal">
                    <div class="section-head">
                        <div class="eyebrow">{{ __('You reported, it got fixed') }}</div>
                        <h2 id="storiesTitle" class="font-display fw-bold mb-2 text-white">{{ __('Fixed in Alejal') }}</h2>
                        <p class="mb-0" style="color:var(--txt-dim);">{{ __('Real reports from residents, resolved by the barangay.') }}</p>
                    </div>
                    <a href="{{ url('/report') }}" class="btn btn-hero-ghost">{{ __('Report something') }} <i class="ti ti-arrow-right" aria-hidden="true"></i></a>
                </div>

                <div class="stories reveal">
                    @foreach ($stories as $s)
                        @php
                            $fixedAt = $s->resolved_at ?? $s->updated_at;
                            $days = max(0, (int) $s->created_at->copy()->startOfDay()->diffInDays($fixedAt->copy()->startOfDay()));
                        @endphp
                        <article class="story">
                            <div class="story-media">
                                @if ($s->story_photo_path)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($s->story_photo_path) }}" alt="{{ __('Photo of the fix') }}" loading="lazy">
                                @else
                                    <span class="story-ph"><i class="ti {{ $catIcons[$s->category] ?? 'ti-map-pin' }}" aria-hidden="true"></i></span>
                                @endif
                                <span class="story-badge"><i class="ti ti-circle-check" aria-hidden="true"></i>
                                    {{ $days === 0 ? __('Fixed the same day') : trans_choice('Fixed in :count day|Fixed in :count days', $days, ['count' => $days]) }}
                                </span>
                            </div>
                            <div class="story-body">
                                <div class="story-meta">{{ __($s->category) }} &middot; {{ $s->purok }}</div>
                                <p class="story-note">{{ $s->story_note ?: __('Resolved by the barangay.') }}</p>
                                <div class="story-dates">
                                    <span>{{ __('Reported') }} {{ $s->created_at->format('M j') }}</span>
                                    <i class="ti ti-arrow-narrow-right" aria-hidden="true"></i>
                                    <span>{{ __('Fixed') }} {{ $fixedAt->format('M j') }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ NEWS & ANNOUNCEMENTS ============ --}}
    <section id="news" class="section-py" style="background:var(--ink-2);">
        <div class="container">
            <div class="section-head mb-5 reveal">
                <h2 class="font-display fw-extrabold mb-2 text-white" style="font-size:2rem;">{{ __('Recent News & Announcements') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('Keep up to date with the latest news and announcements from Barangay Alejal.') }}</p>
            </div>

            @php
                // The three newest notices posted by the office. The page still loads if the table is missing.
                $news = collect();
                try { $news = \App\Models\Announcement::forDisplay()->take(3)->get(); } catch (\Throwable $e) {}
                // The full announcements page is for signed-in residents only
                $isResident = (bool) session('resident_logged_in');
            @endphp

            @if ($news->isEmpty())
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('No announcements yet. Notices from the barangay office will appear here.') }}</p>
            @else
                <div class="row g-4 news-grid reveal">
                    @foreach ($news as $item)
                        <div class="col-sm-6 col-lg-4">
                            <article class="news-card card-flat shadow-soft h-100">
                                @if ($item->image_path)
                                    <div class="news-img">
                                        <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" loading="lazy">
                                    </div>
                                @endif
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <span class="news-tag">{{ $item->label() }}</span>
                                    @if ($item->created_at)
                                        <time class="fs-xs" style="color:var(--txt-dim);" datetime="{{ $item->created_at->toDateString() }}">{{ $item->created_at->format('M j, Y') }}</time>
                                    @endif
                                </div>
                                <h3 class="font-display fw-bold text-white fs-6 mb-2" style="line-height:1.3;">{{ $item->title }}</h3>
                                <p class="fs-sm mb-0" style="color:var(--txt-dim);">{{ Str::limit(strip_tags($item->body), 160) }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
                <p class="fs-sm mt-4 mb-0" style="color:var(--txt-dim);">
                    @if ($isResident)
                        <a href="{{ url('/announcements') }}" class="text-accent fw-semibold">{{ __('See all announcements') }}</a>
                    @else
                        Residents can read every notice after they <a href="{{ url('/login') }}" class="text-accent fw-semibold">{{ __('log in') }}</a>.
                    @endif
                </p>
            @endif
        </div>
    </section>

    {{-- ============ PHOTO GALLERY: recent barangay activities ============ --}}
    <section id="gallery" class="section-py" style="background:var(--ink);" aria-labelledby="galleryTitle">
        <div class="container">
            <div class="section-head mb-5 reveal">
                <h2 id="galleryTitle" class="font-display fw-extrabold mb-2 text-white" style="font-size:2rem;">{{ __('Alejal in Action') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('Photos from recent trainings and gatherings at the Barangay Alejal gym.') }}</p>
            </div>

            <div class="photo-mosaic reveal">
                @foreach ([
                    ['src' => 'images/rescue-training-gym.jpg', 'size' => 'is-big', 'tag' => 'Training', 'caption' => 'Residents practice cravat bandaging during the One DavNor Community Disaster Volunteers training.', 'alt' => 'Residents practicing bandaging with cloth at the Barangay Alejal gym'],
                    ['src' => 'images/rescue-training-bandaging.jpg', 'size' => 'is-wide', 'tag' => 'Training', 'caption' => 'Hands-on first aid: volunteers learn to apply bandages on each other.', 'alt' => 'Volunteers applying cloth bandages on seated partners'],
                    ['src' => 'images/rescue-training-lecture.jpg', 'size' => '', 'tag' => 'Training', 'caption' => 'Learning the cravat bandage steps.', 'alt' => 'Trainer guiding residents in front of a cravat bandage slide'],
                    ['src' => 'images/rescue-training-banner.jpg', 'size' => '', 'tag' => 'Training', 'caption' => 'Life-Saving and Basic Rescue Skills Training.', 'alt' => 'One DavNor Community Disaster Volunteers training banner'],
                    ['src' => 'images/assembly-day-crowd.jpg', 'size' => 'is-wide', 'tag' => 'Assembly', 'caption' => 'Residents register for the 2nd Semester Barangay Assembly Day.', 'alt' => 'Residents lining up at the registration table in the Barangay Alejal gym'],
                    ['src' => 'images/assembly-day-2nd-sem-banner.jpg', 'size' => 'is-wide', 'tag' => 'Assembly', 'caption' => 'Barangay Assembly Day, November 8, 2026.', 'alt' => 'Barangay Assembly Day 2nd Semester 2026 banner'],
                ] as $photo)
                    <figure class="mosaic-tile {{ $photo['size'] }}">
                        <img src="{{ asset($photo['src']) }}" alt="{{ __($photo['alt']) }}" loading="lazy">
                        <figcaption>
                            <span class="news-tag">{{ __($photo['tag']) }}</span>
                            <span class="mosaic-caption">{{ __($photo['caption']) }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ REGISTER CTA ============ --}}
    <section class="container section-py" style="background:var(--ink);">
        <div class="cta-banner cta-split reveal text-white rounded-2xl shadow-lift">
            <div class="cta-main">
                <div class="eyebrow mb-2">{{ __('Join Tugon') }}</div>
                <h2 class="font-display fw-extrabold mb-3 text-white">{{ __('Ready to get started?') }}</h2>
                <p class="mb-3">
                    {{ __('Create your resident account on Tugon to report concerns and incidents, file blotter reports, request documents, and receive barangay announcements online.') }}
                </p>
                <ul class="cta-perks list-unstyled d-flex flex-wrap gap-2 mb-4" aria-label="{{ __('What you can do') }}">
                    <li><i class="ti ti-alert-triangle" aria-hidden="true"></i>{{ __('Concerns') }}</li>
                    <li><i class="ti ti-notebook" aria-hidden="true"></i>{{ __('Blotter') }}</li>
                    <li><i class="ti ti-file-certificate" aria-hidden="true"></i>{{ __('Documents') }}</li>
                    <li><i class="ti ti-speakerphone" aria-hidden="true"></i>{{ __('News') }}</li>
                </ul>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ url('/register') }}" class="btn btn-accent rounded-xl px-4 py-3 d-inline-flex align-items-center gap-2">
                        {{ __('Create Resident Account') }} <i class="ti ti-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ url('/report') }}" class="btn cta-ghost rounded-xl px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2">
                        <i class="ti ti-user-off" aria-hidden="true"></i> {{ __('Just report anonymously') }}
                    </a>
                </div>
            </div>
            <ol class="cta-steps list-unstyled mb-0" id="ctaSteps">
                <li>
                    <span class="cta-step-num">1</span>
                    <span class="cta-step-text"><strong>{{ __('Sign up') }}</strong><small>{{ __('Fill in your name, purok and contact details.') }}</small></span>
                    <i class="ti ti-user-plus cta-step-icon" aria-hidden="true"></i>
                    <span class="cta-step-link" aria-hidden="true"><i></i></span>
                </li>
                <li>
                    <span class="cta-step-num">2</span>
                    <span class="cta-step-text"><strong>{{ __('Get approved') }}</strong><small>{{ __('Your account will require admin approval before you can log in.') }}</small></span>
                    <i class="ti ti-shield-check cta-step-icon" aria-hidden="true"></i>
                    <span class="cta-step-link" aria-hidden="true"><i></i></span>
                </li>
                <li>
                    <span class="cta-step-num">3</span>
                    <span class="cta-step-text"><strong>{{ __('Use Tugon') }}</strong><small>{{ __('Report concerns, request documents and follow barangay news.') }}</small></span>
                    <i class="ti ti-rocket cta-step-icon" aria-hidden="true"></i>
                </li>
            </ol>
        </div>
    </section>

    {{-- ============ INSTALL AS APP: the browser's own "Install" (public/manifest.webmanifest), no download ============ --}}
    <section id="app" class="section-py" style="background:var(--ink-2);" aria-labelledby="appTitle">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-4 reveal">
                <img src="{{ asset('icons/icon-192.png') }}" alt="" width="96" height="96" style="border-radius:22px;" loading="lazy">
                <div style="max-width:65ch;">
                    <h2 id="appTitle" class="font-display fw-extrabold mb-2 text-white" style="font-size:2rem;">{{ __('Add Tugon to your phone') }}</h2>
                    <p class="mb-4" style="color:var(--txt-dim);">{{ __('Open Tugon from your home screen like an app, in its own window. Nothing to download from an app store.') }}</p>
                    <button type="button" id="appInstall" class="btn btn-accent rounded-xl px-4 py-3 d-inline-flex align-items-center gap-2">
                        <i class="ti ti-download" aria-hidden="true"></i> {{ __('Install Tugon') }}
                    </button>
                    <p id="appIos" class="small mt-3 mb-0 d-none" style="color:var(--txt-dim);" role="status">{{ __('On iPhone: tap the Share button in Safari, then "Add to Home Screen".') }}</p>
                    <p id="appOther" class="small mt-3 mb-0 d-none" style="color:var(--txt-dim);" role="status">{{ __('Open your browser menu (⋮) and choose "Install app" or "Add to Home screen".') }}</p>
                    <p id="appDone" class="small mb-0 d-none" style="color:var(--txt-dim);"><i class="ti ti-circle-check me-1" aria-hidden="true"></i>{{ __('Tugon is installed on this device.') }}</p>
                </div>
            </div>
        </div>
    </section>
    <script>
        // The button is always there. Chrome/Edge: it opens the browser's own install popup (once the browser offers it).
        // Otherwise (iPhone, Firefox, Samsung Internet, or Chrome not ready yet) it shows the manual steps.
        (function () {
            var button = document.getElementById('appInstall'), installPrompt = null;
            var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
            function reveal(id) { document.getElementById(id).classList.remove('d-none'); }
            function installed() {
                button.classList.replace('d-inline-flex', 'd-none');
                ['appIos', 'appOther'].forEach(function (id) { document.getElementById(id).classList.add('d-none'); });
                reveal('appDone');
            }
            if ((window.matchMedia && matchMedia('(display-mode: standalone)').matches) || navigator.standalone === true) {
                installed();
            }
            window.addEventListener('beforeinstallprompt', function (e) {
                e.preventDefault();
                installPrompt = e;
            });
            button.addEventListener('click', function () {
                if (!installPrompt) { reveal(isIos ? 'appIos' : 'appOther'); return; }
                installPrompt.prompt();
                installPrompt.userChoice.then(function (choice) {
                    installPrompt = null;
                    if (choice.outcome === 'accepted') { installed(); } else { reveal('appOther'); }
                });
            });
            window.addEventListener('appinstalled', installed);
        })();
    </script>

@endsection

@include('partials.scroll-motion')
@include('partials.landing-interactions')

@push('styles')
<style>
    /* ===== Home, rebuilt section by section to the Design rules in CLAUDE.md (tokens live in public-styles) ===== */

    /* ---------- Hero ---------- */
    /* The photo sits far back, dark and blurred, so the message leads.
       barangay-hero.jpg is already blurred (17 KB): no live CSS blur, which is slow on budget phones. */
    #home.lp-hero { background: var(--ink); }
    #home.lp-hero::before { content: ''; position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: url('{{ asset('images/barangay-hero.jpg') }}') center 40% / cover no-repeat; opacity: .22; }
    [data-theme="sky"] #home.lp-hero::before { opacity: .3; }

    /* Barangay seal fills the right side on wide screens: cropped to its circle, with a soft ring and shadow */
    #home .lp-seal { display: none; }
    @media (min-width: 1200px) {
        #home .lp-seal { display: block; position: absolute; right: var(--space-6); top: 0; bottom: 0; margin: auto 0;
            width: 360px; height: 360px; border-radius: 50%; object-fit: cover; background: #fff;
            box-shadow: 0 0 0 var(--space-2) rgba(255,255,255,.08), 0 var(--space-5) var(--space-8) rgba(0,0,0,.5);
            animation: lpHeroIn .4s var(--ease) 280ms both; }
    }

    #home .hero-inner { z-index: 1; padding-top: calc(var(--space-9) + var(--space-5)); padding-bottom: var(--space-9); }
    #home .lp-hero-copy { max-width: 44rem; }

    #home .hero-place { color: var(--accent); font-size: var(--fs-small); margin-bottom: var(--space-4); }
    #home .hero-title { font-size: var(--fs-display); margin-bottom: var(--space-4); }
    #home .hero-lede { font-size: var(--fs-base); line-height: 1.6; max-width: 65ch; margin-bottom: 0; }
    #home .hero-actions { gap: var(--space-3); margin-top: var(--space-5); }
    #home .btn-hero { padding: var(--space-3) var(--space-4); }

    /* Load-in: place, headline, sentence, buttons fade up 70ms apart, 400ms each */
    #home .lp-hero-copy > * { animation: lpHeroIn .4s var(--ease) both; }
    #home .lp-hero-copy > :nth-child(2) { animation-delay: 70ms; }
    #home .lp-hero-copy > :nth-child(3) { animation-delay: 140ms; }
    #home .lp-hero-copy > :nth-child(4) { animation-delay: 210ms; }
    @keyframes lpHeroIn { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }

    /* Laptops and desktops: the hero fills the first screen, capped so tall monitors don't get a mostly empty hero.
       Phones and tablets: the hero is as tall as its content, so tall narrow screens don't show a big empty block. */
    #home.lp-hero { display: flex; align-items: center; }
    @media (min-width: 992px) {
        #home.lp-hero { min-height: min(100vh, 56rem); min-height: min(100svh, 56rem); }
    }
    #home .hero-inner { width: 100%; }

    /* Live strip: four columns on wide screens; sits below the hero instead of overlapping it */
    @media (min-width: 992px) {
        .pulse { grid-template-columns: 1.15fr 1fr 1fr 1fr; }
        .pulse-wrap { margin-top: 0; padding-top: var(--space-6); background: var(--ink); }
    }

    @media (max-width: 767.98px) {
        #home .hero-inner { padding-top: calc(var(--space-8) + var(--space-3)); padding-bottom: calc(var(--space-7) + var(--space-3)); }
        #home .hero-actions { margin-top: var(--space-4); }
    }
    /* Typing word: monospace, accent color, width reserved for the longest word so nothing jumps */
    #home .lp-type { display: inline-flex; align-items: center; min-width: calc(var(--w) + .7ch); white-space: nowrap;
        font-family: "JetBrains Mono", ui-monospace, "SFMono-Regular", Menlo, Consolas, "Roboto Mono", monospace;
        font-weight: 700; letter-spacing: -.04em; color: var(--accent); }
    #home .lp-type-text { display: inline-block; min-width: var(--w); }
    /* Block caret at the end of the reserved space; solid while typing, blinks while waiting */
    #home .lp-caret { display: inline-block; width: .14em; height: .82em; margin-left: .12em; background: var(--accent);
        border-radius: 2px; animation: lpBlink 1s steps(1) infinite; }
    #home .lp-type.is-typing .lp-caret { animation: none; }
    #home .lp-type.is-done .lp-caret { display: none; }
    @keyframes lpBlink { 50% { opacity: 0; } }

    @media (prefers-reduced-motion: reduce) {
        #home .lp-hero-copy > *, #home .lp-seal { animation: none !important; }
        #home .lp-caret { display: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Hero headline: types each word once (hold, delete, type the next), then settles back on
    // the first word and stops. Pauses while the hero is off screen; with reduced motion the
    // first word just stays.
    (function () {
        var box = document.querySelector('#home .lp-type');
        if (!box || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var out = box.querySelector('.lp-type-text');
        var words = JSON.parse(box.dataset.words || '[]');
        if (words.length < 2) return;

        var TYPE = 95, DELETE = 45, HOLD = 1800, GAP = 350;
        var i = 0, text = words[0], deleting = true, timer = null, visible = true, finished = false, typed = 0;

        function tick() {
            timer = null;
            if (!visible || finished) return;
            if (deleting) {
                text = text.slice(0, -1);
                if (!text) { deleting = false; i = (i + 1) % words.length; return later(GAP, false); }
                return later(DELETE, true, text);
            }
            text = words[i].slice(0, text.length + 1);
            if (text === words[i]) {
                typed++;
                // Back on the first word after showing every other one: stop here
                if (typed >= words.length) {
                    finished = true;
                    out.textContent = text;
                    box.classList.remove('is-typing');
                    box.classList.add('is-done');
                    return;
                }
                deleting = true;
                return later(HOLD, false, text);
            }
            later(TYPE, true, text);
        }
        function later(ms, typing, value) {
            // Never leave the span empty: an empty inline-block drops its baseline,
            // the line grows, the hero resizes and the cover background zooms.
            if (value !== undefined) out.textContent = value || ' ';
            else if (!text) out.textContent = ' ';
            box.classList.toggle('is-typing', typing);
            timer = setTimeout(tick, ms);
        }

        // Start after the hero's fade-in, holding the first word for a moment
        later(HOLD + 400, false);

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                if (visible && !timer && !finished) later(GAP, false);
            }).observe(box);
        }
    })();
</script>
<script>
    // Register CTA: a light wraps around each step card, then runs down the
    // connector to the next step. Plays once when it comes on screen and ends with every
    // step lit; skipped with reduced motion.
    (function () {
        var list = document.getElementById('ctaSteps');
        if (!list) return;
        var steps = Array.prototype.slice.call(list.children);
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            steps.forEach(function (s) { s.classList.add('is-lit'); });
            return;
        }
        list.classList.add('is-animated');
        var svgNs = 'http://www.w3.org/2000/svg';
        steps.forEach(function (step) {
            var svg = document.createElementNS(svgNs, 'svg');
            svg.setAttribute('class', 'cta-step-trace');
            svg.setAttribute('aria-hidden', 'true');
            var rect = document.createElementNS(svgNs, 'rect');
            rect.setAttribute('x', '0'); rect.setAttribute('y', '0');
            rect.setAttribute('width', '100%'); rect.setAttribute('height', '100%');
            rect.setAttribute('rx', '16'); rect.setAttribute('pathLength', '100');
            svg.appendChild(rect);
            step.appendChild(svg);
        });
        var timers = [], running = false;
        function later(fn, ms) { timers.push(setTimeout(fn, ms)); }
        function reset() {
            steps.forEach(function (s) { s.classList.remove('is-lit', 'is-active', 'is-flowing'); });
        }
        function run() {
            reset();
            var t = 300;
            steps.forEach(function (step, i) {
                later(function () { step.classList.add('is-lit', 'is-active'); }, t);
                t += 1800;
                if (i < steps.length - 1) {
                    later(function () { step.classList.add('is-flowing'); }, t);
                    t += 1000;
                }
            });
            later(function () { steps.forEach(function (s) { s.classList.remove('is-active'); }); }, t + 2200);
        }
        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting && !running) { running = true; io.disconnect(); run(); }
        }, { threshold: 0.35 });
        io.observe(list);
    })();
</script>
@endpush

@push('scripts')
<script>
    // Live strip: numbers count up once when the strip comes into view (skipped for reduced motion)
    (function () {
        var nums = document.querySelectorAll('.pulse-num[data-count]');
        if (!nums.length || !document.documentElement.classList.contains('js-reveal') || !('IntersectionObserver' in window)) return;
        function run(el) {
            var end = parseInt(el.dataset.count, 10) || 0, suffix = el.dataset.suffix || '', start = null, dur = 900;
            function step(t) {
                if (start === null) start = t;
                var k = Math.min(1, (t - start) / dur), eased = 1 - Math.pow(1 - k, 3);
                el.textContent = Math.round(end * eased).toLocaleString() + suffix;
                if (k < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } });
        }, { threshold: 0.6 });
        nums.forEach(function (n) { io.observe(n); });
    })();
</script>
@endpush