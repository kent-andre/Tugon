{{-- Services (public): what residents can do through Tugon. Signed-in residents get resident/services instead (see routes/web.php). Layout: layouts/public. --}}
@extends('layouts.public')

@section('title', 'Services')
@section('description', 'Barangay Alejal services on Tugon: report a concern, request a clearance or certificate, and file a blotter report.')

@section('content')
    @php
        $open = [
            ['title' => 'Report a concern', 'desc' => 'Crimes and community issues.', 'link' => '/report', 'icon' => 'ti-message-report'],
            ['title' => 'Check a report', 'desc' => 'Enter your tracking code to see each update.', 'link' => '/check-status', 'icon' => 'ti-file-search'],
        ];
        $account = [
            ['title' => 'Barangay Clearance', 'desc' => 'Often needed for jobs and permits.', 'link' => '/request-document', 'icon' => 'ti-certificate'],
            ['title' => 'Certificate of Residency', 'desc' => 'Proof that you live in Alejal.', 'link' => '/request-document', 'icon' => 'ti-home'],
            ['title' => 'Certificate of Indigency', 'desc' => 'For aid, scholarships or medical help.', 'link' => '/request-document', 'icon' => 'ti-heart-handshake'],
            ['title' => 'Business Clearance', 'desc' => 'To run a business in the barangay.', 'link' => '/request-document', 'icon' => 'ti-building-store'],
            ['title' => 'Blotter report', 'desc' => 'Put a complaint or incident on record.', 'link' => '/blotter-report', 'icon' => 'ti-clipboard-text'],
        ];
    @endphp

    <section class="hero-bg page-hero position-relative overflow-hidden">
        <div class="container position-relative hero-inner">
            <div class="hero-copy">
                <h1>{{ __('Barangay services') }}</h1>
                <p class="hero-lede mb-0">
                    {{ __('Reporting is open to everyone. Documents and blotter reports need a resident account, so the barangay knows who it is serving.') }}
                </p>
                <nav class="page-jump" aria-label="{{ __('On this page') }}">
                    <a href="#open"><i class="ti ti-world" aria-hidden="true"></i> {{ __('Open to everyone') }}</a>
                    <a href="#account"><i class="ti ti-id-badge-2" aria-hidden="true"></i> {{ __('With an account') }}</a>
                    <a href="#how"><i class="ti ti-list-numbers" aria-hidden="true"></i> {{ __('How requests work') }}</a>
                </nav>
            </div>
        </div>
    </section>

    {{-- Open to everyone: two cards that tilt toward the cursor and play a short demo --}}
    <section id="open" class="section-py pb-4" style="background:var(--ink);">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <h2 class="font-display fw-bold mb-2 text-white">{{ __('No account needed') }}</h2>
            </div>
            <div class="sv-cards reveal">
                <a href="{{ url($open[0]['link']) }}" class="sv-card is-main" data-sv-card>
                    <div class="sv-demo" aria-hidden="true">
                        <div class="sv-map">
                            <i class="sv-road sv-road-a"></i><i class="sv-road sv-road-b"></i>
                            <i class="sv-house" style="left:18%;top:22%;"></i><i class="sv-house" style="left:70%;top:62%;"></i><i class="sv-house" style="left:78%;top:18%;"></i>
                            <span class="sv-ripple"></span>
                            <span class="sv-pin"><i class="ti ti-map-pin-filled"></i></span>
                        </div>
                        <div class="sv-toast">
                            <i class="ti ti-circle-check-filled"></i>
                            <span><strong>{{ __('Submitted') }}</strong><small>TGN-4821</small></span>
                        </div>
                    </div>
                    <div class="sv-card-body">
                        <span class="svc-icon"><i class="ti {{ $open[0]['icon'] }}" aria-hidden="true"></i></span>
                        <span class="svc-body">
                            <span class="svc-title">{{ __($open[0]['title']) }}</span>
                            <span class="svc-desc">{{ __($open[0]['desc']) }}</span>
                        </span>
                        <span class="sv-go" aria-hidden="true"><i class="ti ti-arrow-right"></i></span>
                    </div>
                </a>

                <a href="{{ url($open[1]['link']) }}" class="sv-card" data-sv-card>
                    <div class="sv-demo" aria-hidden="true">
                        <div class="sv-check">
                            <div class="sv-input"><i class="ti ti-search"></i><span class="sv-code">TGN-4821</span><span class="sv-caret"></span></div>
                            <ol class="sv-timeline list-unstyled">
                                <li><i></i>{{ __('Received') }}</li>
                                <li><i></i>{{ __('In progress') }}</li>
                                <li><i></i>{{ __('Resolved') }}</li>
                            </ol>
                        </div>
                    </div>
                    <div class="sv-card-body">
                        <span class="svc-icon"><i class="ti {{ $open[1]['icon'] }}" aria-hidden="true"></i></span>
                        <span class="svc-body">
                            <span class="svc-title">{{ __($open[1]['title']) }}</span>
                            <span class="svc-desc">{{ __($open[1]['desc']) }}</span>
                        </span>
                        <span class="sv-go" aria-hidden="true"><i class="ti ti-arrow-right"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- With an account: the list on the left, a live paper preview of the picked document on the right --}}
    <section id="account" class="section-py" style="background:var(--ink);">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <h2 class="font-display fw-bold mb-2 text-white">{{ __('Documents and records') }}</h2>
                <p class="mb-0" style="color:var(--txt-dim);">{{ __('Log in first. If you are not signed in, these take you to the login page.') }}</p>
            </div>
            <div class="sv-docs" id="svDocs">
                <div class="svc-list sv-doc-list reveal">
                    @foreach ($account as $i => $service)
                        <a href="{{ url($service['link']) }}" class="svc-item {{ $i === 0 ? 'is-active' : '' }}"
                           data-title="{{ __($service['title']) }}" data-icon="{{ $service['icon'] }}"
                           data-cta="{{ $service['link'] === '/blotter-report' ? __('File a blotter report') : __('Request this document') }}">
                            <span class="svc-icon"><i class="ti {{ $service['icon'] }}" aria-hidden="true"></i></span>
                            <span class="svc-body">
                                <span class="svc-title">
                                    {{ __($service['title']) }}
                                </span>
                                <span class="svc-desc">{{ __($service['desc']) }}</span>
                            </span>
                            <i class="ti ti-chevron-right ms-auto" style="color:var(--txt-dim);" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>

                <aside class="sv-preview reveal">
                    <div class="sv-paper" id="svPaper" aria-hidden="true">
                        <div class="sv-paper-head">
                            <span class="sv-seal"><i class="ti ti-building-community"></i></span>
                            <div>
                                <small>Republic of the Philippines</small>
                                <strong>Barangay Alejal</strong>
                                <small>Carmen, Davao del Norte</small>
                            </div>
                        </div>
                        <div class="sv-paper-title" id="svPaperTitle">{{ __($account[0]['title']) }}</div>
                        <div class="sv-paper-lines">
                            <i style="--w:94%"></i><i style="--w:86%"></i><i style="--w:90%"></i><i style="--w:70%"></i><i style="--w:52%"></i>
                        </div>
                        <div class="sv-paper-foot">
                            <span class="sv-paper-stamp"><i class="ti {{ $account[0]['icon'] }}" id="svPaperIcon"></i></span>
                            <div class="sv-sign">
                                <svg viewBox="0 0 120 40"><path pathLength="1" d="M4 30 C 14 6, 26 38, 36 20 S 52 8, 58 26 S 74 34, 82 14 S 100 26, 116 16"/></svg>
                                <small>Punong Barangay</small>
                            </div>
                        </div>
                    </div>
                    <a href="{{ url($account[0]['link']) }}" class="btn btn-accent rounded-xl px-4 py-2 mt-3 d-inline-flex align-items-center gap-2" id="svPaperLink">
                        <i class="ti ti-lock" aria-hidden="true"></i> <span>{{ __('Request this document') }}</span>
                    </a>
                </aside>
            </div>
        </div>
    </section>

    {{-- How document requests work --}}
    <section id="how" class="section-py" style="background:var(--ink-2);">
        <div class="container">
            <div class="section-head mb-4 reveal">
                <h2 class="font-display fw-bold mb-2 text-white">{{ __('From request to pickup') }}</h2>
            </div>
            {{-- A token travels the road from stop to stop; hover or tap a stop to jump there --}}
            <div class="sv-journey reveal" id="svJourney">
                <div class="sv-road" aria-hidden="true"><i class="sv-road-fill"></i></div>
                <span class="sv-token" aria-hidden="true"><i class="ti ti-id"></i></span>
                <ol class="sv-stops list-unstyled mb-0">
                    @foreach ([
                        ['t' => 'Create an account', 'd' => 'Register once. The barangay checks and approves it, then emails you.', 'icon' => 'ti-user-plus', 'token' => 'ti-id', 'chip' => 'Approved'],
                        ['t' => 'Send your request', 'd' => 'Log in, choose the document and say what it is for.', 'icon' => 'ti-send', 'token' => 'ti-file-text', 'chip' => 'Submitted'],
                        ['t' => 'Pick it up at the hall', 'd' => 'The barangay prepares it. Come by the hall to claim it once it is ready.', 'icon' => 'ti-building-community', 'token' => 'ti-file-certificate', 'chip' => 'Ready for pickup'],
                    ] as $i => $step)
                        <li class="sv-stop {{ $i === 0 ? 'is-reached is-current' : '' }}" tabindex="0" data-token="{{ $step['token'] }}">
                            <span class="sv-bubble" aria-hidden="true">
                                <i class="ti {{ $step['icon'] }}"></i>
                                <b>{{ $i + 1 }}</b>
                            </span>
                            <span class="sv-chip"><i class="ti ti-circle-check" aria-hidden="true"></i> {{ __($step['chip']) }}</span>
                            <span class="step-title">{{ __($step['t']) }}</span>
                            <span class="step-text">{{ __($step['d']) }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="d-flex flex-wrap gap-3 mt-4 pt-2 reveal">
                <a href="{{ url('/register') }}" class="btn btn-accent btn-hero">{{ __('Create an account') }}</a>
                <a href="{{ url('/login') }}" class="btn btn-hero-ghost">{{ __('I already have one') }}</a>
            </div>
        </div>
    </section>

    @push('styles')
    <style>
        #open, #account, #how { scroll-margin-top: 5rem; }
        #open .svc-list, #account .svc-list { border-top: 1px solid var(--line); }

        /* ---- Open to everyone: tilt cards with a short demo ---- */
        .sv-cards { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
        @media (min-width: 768px) { .sv-cards { grid-template-columns: 1fr 1fr; gap: 1.75rem; } }
        .sv-card { position: relative; display: block; padding: 1rem; border-radius: 1.25rem; overflow: hidden; color: var(--txt); text-decoration: none;
            border: 1px solid var(--line); background: color-mix(in srgb, var(--txt) 3%, transparent);
            transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transition: transform .6s cubic-bezier(.22,.68,0,1), border-color .3s ease, box-shadow .3s ease; }
        .sv-card.is-tilting { transition: border-color .3s ease, box-shadow .3s ease; }
        .sv-card:hover, .sv-card:focus-visible { color: var(--txt); border-color: color-mix(in srgb, var(--accent) 45%, transparent);
            box-shadow: 0 18px 40px rgba(0,0,0,.28); }
        [data-theme="sky"] .sv-card { background: var(--ink-3); border-color: rgba(10,35,35,.12); box-shadow: 0 8px 24px rgba(0,72,74,.1); }
        [data-theme="sky"] .sv-card:hover, [data-theme="sky"] .sv-card:focus-visible { box-shadow: 0 18px 40px rgba(0,72,74,.18); }
        [data-theme="sky"] .sv-demo { background-color: var(--ink-2); }
        .sv-card-body { display: flex; align-items: center; gap: .85rem; padding: 1rem .25rem .1rem; }
        .sv-card.is-main .svc-icon { background: var(--green); color: #fff; }
        .sv-card:hover .svc-title { color: var(--accent); }
        .sv-go { margin-left: auto; flex: none; width: 2.2rem; height: 2.2rem; border-radius: 50%; display: grid; place-items: center;
            border: 1px solid var(--line); color: var(--txt-dim); transition: background-color .3s ease, color .3s ease, transform .3s ease, border-color .3s ease; }
        .sv-card:hover .sv-go, .sv-card:focus-visible .sv-go { background: var(--accent); border-color: var(--accent); color: var(--ink); transform: translateX(3px); }

        .sv-demo { position: relative; height: 10.5rem; border-radius: .9rem; overflow: hidden; border: 1px solid var(--line);
            background: radial-gradient(120% 90% at 50% 0%, color-mix(in srgb, var(--accent) 14%, transparent), transparent 70%),
                        color-mix(in srgb, var(--txt) 4%, transparent); }

        /* Report demo: a pin drops on a little map and the report is sent */
        .sv-map { position: absolute; inset: 0;
            background-image: linear-gradient(color-mix(in srgb, var(--txt) 6%, transparent) 1px, transparent 1px),
                              linear-gradient(90deg, color-mix(in srgb, var(--txt) 6%, transparent) 1px, transparent 1px);
            background-size: 22px 22px; }
        .sv-road { position: absolute; height: .7rem; border-radius: .35rem; background: color-mix(in srgb, var(--txt) 12%, transparent); }
        .sv-road-a { left: -10%; right: -10%; top: 48%; transform: rotate(-8deg); }
        .sv-road-b { top: -10%; bottom: -10%; left: 42%; width: .7rem; height: auto; transform: rotate(14deg); }
        .sv-house { position: absolute; width: 1.1rem; height: .9rem; border-radius: .2rem; background: color-mix(in srgb, var(--accent) 30%, transparent); }
        .sv-pin { position: absolute; left: 44%; top: 34%; font-size: 2rem; line-height: 1; color: #F06A6A; transform: translate(-50%, -50%);
            filter: drop-shadow(0 4px 6px rgba(0,0,0,.4)); }
        .sv-ripple { position: absolute; left: 44%; top: calc(34% + 1rem); width: 2.4rem; height: .9rem; border-radius: 50%;
            transform: translate(-50%, -50%); border: 2px solid #F06A6A; opacity: 0; }
        .sv-toast { position: absolute; right: .8rem; bottom: .8rem; display: flex; align-items: center; gap: .5rem; padding: .45rem .7rem;
            border-radius: .7rem; background: var(--ink-3); border: 1px solid var(--line); box-shadow: 0 8px 18px rgba(0,0,0,.3); }
        .sv-toast > i { color: var(--green); font-size: 1.3rem; }
        .sv-toast strong { display: block; font-size: .78rem; color: var(--txt); line-height: 1.1; }
        .sv-toast small { display: block; font-size: .7rem; color: var(--accent); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }

        /* Check demo: a tracking code is typed and the status timeline fills */
        .sv-check { position: absolute; inset: 0; padding: 1rem 1.1rem; display: flex; flex-direction: column; gap: 1rem; }
        .sv-input { display: flex; align-items: center; gap: .5rem; padding: .5rem .75rem; border-radius: .65rem;
            background: var(--ink-3); border: 1px solid color-mix(in srgb, var(--accent) 40%, var(--line)); color: var(--txt-dim); }
        .sv-code { display: inline-block; overflow: hidden; white-space: nowrap; width: 8ch; color: var(--txt);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .9rem; font-weight: 600; }
        .sv-caret { width: 2px; height: 1rem; background: var(--accent); animation: svBlink 1s steps(2, start) 4; }
        .sv-timeline { position: relative; display: grid; grid-template-columns: repeat(3, 1fr); margin: 0; }
        .sv-timeline::before, .sv-timeline::after { content: ""; position: absolute; top: .45rem; left: 16.66%; right: 16.66%; height: 2px; border-radius: 2px; }
        .sv-timeline::before { background: var(--line); }
        .sv-timeline::after { background: linear-gradient(90deg, var(--accent), var(--green)); transform-origin: left; }
        .sv-timeline li { position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center; gap: .45rem;
            font-size: .72rem; font-weight: 600; color: var(--txt-dim); text-align: center; }
        .sv-timeline li i { width: .95rem; height: .95rem; border-radius: 50%; background: var(--accent);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 20%, transparent); }
        .sv-timeline li:last-child i { background: var(--green); box-shadow: 0 0 0 4px color-mix(in srgb, var(--green) 25%, transparent); }

        /* Demo playback (set by JS on hover/focus and when first scrolled into view) */
        .sv-card.is-playing .sv-pin { animation: svDrop .6s cubic-bezier(.3,.7,.4,1.4) .15s both; }
        .sv-card.is-playing .sv-ripple { animation: svRipple .9s ease-out .7s both; }
        .sv-card.is-playing .sv-toast { animation: svToast .5s cubic-bezier(.22,.68,0,1.3) 1.1s both; }
        .sv-card.is-playing .sv-code { animation: svType .9s steps(8, end) .2s both; }
        .sv-card.is-playing .sv-timeline::after { animation: svFill 1.2s ease 1.2s both; }
        .sv-card.is-playing .sv-timeline li:nth-child(1) i { animation: svDot .4s ease 1.15s both; }
        .sv-card.is-playing .sv-timeline li:nth-child(2) i { animation: svDot .4s ease 1.7s both; }
        .sv-card.is-playing .sv-timeline li:nth-child(3) i { animation: svDot .4s ease 2.3s both; }

        @keyframes svDrop { 0% { opacity: 0; transform: translate(-50%, -260%); } 100% { opacity: 1; transform: translate(-50%, -50%); } }
        @keyframes svRipple { 0% { opacity: .9; transform: translate(-50%, -50%) scale(.4); } 100% { opacity: 0; transform: translate(-50%, -50%) scale(2.2); } }
        @keyframes svToast { from { opacity: 0; transform: translateY(1.5rem) scale(.9); } }
        @keyframes svType { from { width: 0; } }
        @keyframes svBlink { to { visibility: hidden; } }
        @keyframes svFill { from { transform: scaleX(0); } }
        @keyframes svDot { from { background: var(--line); box-shadow: none; transform: scale(.6); } }

        /* ---- With an account: list + live paper preview ---- */
        .sv-docs { display: grid; grid-template-columns: 1fr; gap: 2.5rem; align-items: start; }
        @media (min-width: 992px) { .sv-docs { grid-template-columns: 1.15fr .85fr; gap: 3.5rem; } }
        #account .sv-doc-list { grid-template-columns: 1fr; }
        .sv-doc-list .svc-item { position: relative; transition: padding-left .35s cubic-bezier(.22,.68,0,1); }
        .sv-doc-list .svc-item::before { content: ""; position: absolute; left: 0; top: 22%; bottom: 22%; width: 3px; border-radius: 3px;
            background: var(--accent); transform: scaleY(0); transition: transform .35s cubic-bezier(.22,.68,0,1); }
        .sv-doc-list .svc-item.is-active { padding-left: .9rem; }
        .sv-doc-list .svc-item.is-active::before { transform: scaleY(1); }
        .sv-doc-list .svc-item.is-active .svc-title { color: var(--accent); }

        .sv-preview { display: none; }
        @media (min-width: 992px) { .sv-preview { display: block; position: sticky; top: 6.5rem; } }
        .sv-paper { position: relative; padding: 1.5rem 1.6rem 1.3rem; border-radius: .6rem; color: #1A2F32; background: #F7F8FC;
            box-shadow: 0 24px 50px rgba(0,0,0,.35), 0 0 0 1px rgba(0,0,0,.04); transform: rotate(1.2deg); transform-origin: 50% 0; }
        .sv-paper::before { content: ""; position: absolute; inset: .55rem; border: 1px solid #D8E1E2; border-radius: .35rem; pointer-events: none; }
        .sv-paper-head { display: flex; align-items: center; justify-content: center; gap: .75rem; text-align: center; }
        .sv-paper-head small { display: block; font-size: .65rem; color: #667A7E; letter-spacing: .03em; }
        .sv-paper-head strong { display: block; font-size: .9rem; color: #1A2F32; }
        .sv-seal { width: 2.4rem; height: 2.4rem; border-radius: 50%; display: grid; place-items: center; font-size: 1.2rem;
            color: #005864; border: 2px solid #005864; }
        .sv-paper-title { margin: 1.1rem 0 .9rem; text-align: center; font-family: var(--font-display, inherit); font-weight: 800;
            font-size: 1.15rem; letter-spacing: .06em; text-transform: uppercase; color: #1A2F32; }
        .sv-paper-lines { display: grid; gap: .5rem; }
        .sv-paper-lines i { display: block; height: .4rem; width: var(--w); border-radius: .2rem; background: #DBE4E5; }
        .sv-paper-foot { display: flex; align-items: flex-end; justify-content: space-between; margin-top: 1.4rem; }
        .sv-paper-stamp { width: 3.4rem; height: 3.4rem; border-radius: 50%; display: grid; place-items: center; font-size: 1.5rem;
            color: #1F8A57; border: 2.5px solid #1F8A57; transform: rotate(-14deg); background: rgba(31,138,87,.06); }
        .sv-sign { width: 8.5rem; text-align: center; }
        .sv-sign svg { display: block; width: 100%; height: 2.6rem; }
        .sv-sign path { fill: none; stroke: #005864; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 1; stroke-dashoffset: 0; }
        .sv-sign small { display: block; border-top: 1px solid #95A7AB; padding-top: .2rem; font-size: .65rem; color: #667A7E; }

        /* Paper redraw when the picked document changes */
        .sv-paper.is-drawing { animation: svFlip .5s cubic-bezier(.22,.68,0,1) both; }
        .sv-paper.is-drawing .sv-paper-title { animation: svRise .45s ease .1s both; }
        .sv-paper.is-drawing .sv-paper-lines i { animation: svType .5s ease both; }
        .sv-paper.is-drawing .sv-paper-lines i:nth-child(1) { animation-delay: .2s; }
        .sv-paper.is-drawing .sv-paper-lines i:nth-child(2) { animation-delay: .28s; }
        .sv-paper.is-drawing .sv-paper-lines i:nth-child(3) { animation-delay: .36s; }
        .sv-paper.is-drawing .sv-paper-lines i:nth-child(4) { animation-delay: .44s; }
        .sv-paper.is-drawing .sv-paper-lines i:nth-child(5) { animation-delay: .52s; }
        .sv-paper.is-drawing .sv-sign path { animation: svSign 1.1s ease-in-out .7s both; }
        .sv-paper.is-drawing .sv-paper-stamp { animation: svStamp .45s cubic-bezier(.3,.7,.4,1.4) 1.5s both; }

        @keyframes svFlip { 0% { transform: rotate(1.2deg) perspective(900px) rotateX(-14deg); opacity: .4; } 100% { transform: rotate(1.2deg); opacity: 1; } }
        @keyframes svRise { from { opacity: 0; transform: translateY(8px); } }
        @keyframes svSign { from { stroke-dashoffset: 1; } }
        @keyframes svStamp { 0% { opacity: 0; transform: scale(2.4) rotate(-35deg); } 70% { opacity: 1; transform: scale(.92) rotate(-14deg); } 100% { opacity: 1; transform: rotate(-14deg); } }

        /* ---- From request to pickup: a token travels the road between three stops ---- */
        .sv-journey { position: relative; }
        .sv-stops { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media (min-width: 768px) { .sv-stops { grid-template-columns: repeat(3, 1fr); gap: 2rem; } }
        .sv-stop { position: relative; display: grid; grid-template-columns: auto 1fr; column-gap: 1rem; align-items: start;
            outline: none; cursor: pointer; }
        .sv-stop .sv-bubble { grid-row: span 3; }
        @media (min-width: 768px) {
            .sv-stop { grid-template-columns: 1fr; justify-items: center; text-align: center; }
            .sv-stop .sv-bubble { grid-row: auto; margin-bottom: .9rem; }
        }
        .sv-bubble { position: relative; z-index: 2; width: 4rem; height: 4rem; border-radius: 1.2rem; display: grid; place-items: center;
            font-size: 1.6rem; color: var(--txt-dim); background: var(--ink-3); border: 1.5px solid var(--line);
            transition: color .4s ease, background-color .4s ease, border-color .4s ease, box-shadow .4s ease, transform .4s cubic-bezier(.3,.7,.4,1.5); }
        .sv-bubble b { position: absolute; top: -.45rem; right: -.45rem; width: 1.45rem; height: 1.45rem; border-radius: 50%; display: grid; place-items: center;
            font-size: .72rem; font-weight: 800; color: #fff; background: var(--blue); border: 2px solid var(--ink-2); }
        .sv-stop:hover .sv-bubble, .sv-stop:focus-visible .sv-bubble { transform: translateY(-3px); border-color: color-mix(in srgb, var(--accent) 50%, transparent); }
        .sv-stop.is-reached .sv-bubble { color: var(--accent); border-color: color-mix(in srgb, var(--accent) 45%, transparent);
            background: color-mix(in srgb, var(--accent) 12%, var(--ink-3)); }
        .sv-stop.is-current .sv-bubble { transform: translateY(-4px) scale(1.06);
            box-shadow: 0 0 0 5px color-mix(in srgb, var(--accent) 15%, transparent), 0 12px 28px color-mix(in srgb, var(--accent) 30%, transparent); }
        .sv-stop.is-reached .sv-bubble b { background: var(--green); }
        .sv-stop .step-title { display: block; transition: color .3s ease; }
        .sv-stop.is-current .step-title { color: var(--accent); }
        .sv-stop .step-text { display: block; max-width: 22rem; }

        .sv-chip { justify-self: start; display: inline-flex; align-items: center; gap: .25rem; margin-bottom: .4rem; padding: .15rem .55rem;
            border-radius: 999px; font-size: .72rem; font-weight: 700; color: var(--green);
            background: color-mix(in srgb, var(--green) 14%, transparent); border: 1px solid color-mix(in srgb, var(--green) 35%, transparent);
            opacity: 0; transform: translateY(6px) scale(.9); transition: opacity .35s ease, transform .4s cubic-bezier(.3,.7,.4,1.5); }
        @media (min-width: 768px) { .sv-chip { justify-self: center; } }
        .sv-stop.is-reached .sv-chip { opacity: 1; transform: none; }

        /* The road (desktop): dashed track, a filled part behind the token, and the token itself */
        .sv-road, .sv-token { display: none; }
        @media (min-width: 768px) {
            .sv-journey { padding-top: 2.6rem; }
            .sv-token { display: grid; }
            .sv-road { display: block; position: absolute; z-index: 1; top: calc(2.6rem + 2rem); height: 4px; margin-top: -2px;
                left: calc((100% - 4rem) / 6); right: calc((100% - 4rem) / 6); border-radius: 4px;
                background: repeating-linear-gradient(90deg, var(--line) 0 10px, transparent 10px 18px); background-size: 18px 4px; }
        }
        .sv-road-fill { position: absolute; left: 0; top: 0; bottom: 0; width: calc(var(--sv-p, 0) * 100%); border-radius: inherit;
            background: linear-gradient(90deg, var(--accent), var(--green)); transition: width .9s cubic-bezier(.65,0,.35,1); }
        /* Marker that hops above the stops, pointing down at the current one */
        .sv-token { position: absolute; z-index: 4; top: -.35rem; width: 2.4rem; height: 2.4rem; margin-left: -1.2rem;
            left: calc((100% - 4rem) / 6 + (100% - (100% - 4rem) / 3) * var(--sv-p, 0));
            border-radius: 50%; place-items: center; font-size: 1.15rem; color: #1A2F32; background: #fff;
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 35%, transparent), 0 6px 18px rgba(0,0,0,.35);
            transition: left .9s cubic-bezier(.65,0,.35,1), opacity .3s ease; }
        .sv-token::after { content: ""; position: absolute; left: 50%; bottom: -7px; margin-left: -6px;
            border: 6px solid transparent; border-top-color: #fff; border-bottom: 0; }
        .sv-token i { display: block; }
        .sv-journey.is-moving .sv-token { animation: svHop .9s ease; }
        .sv-journey:not(.is-animated) .sv-token { opacity: 0; }
        @keyframes svHop { 0%, 100% { transform: translateY(0) scale(1); } 50% { transform: translateY(-14px) scale(1.12); } }

        @media (prefers-reduced-motion: reduce) {
            .sv-card, .sv-card *, .sv-paper, .sv-paper *, .sv-doc-list .svc-item,
            .sv-journey, .sv-journey * { animation: none !important; transition: none !important; }
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        (function () {
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var canHover = window.matchMedia('(hover: hover)').matches;

            function replay(el, cls) {
                el.classList.remove(cls);
                void el.offsetWidth;
                el.classList.add(cls);
            }

            // ---- Open to everyone: cards tilt toward the cursor and replay their demo on hover ----
            var cards = document.querySelectorAll('[data-sv-card]');
            cards.forEach(function (card) {
                if (reduceMotion) return;
                card.addEventListener('mouseenter', function () { replay(card, 'is-playing'); });
                card.addEventListener('focus', function () { replay(card, 'is-playing'); });
                if (!canHover) return;
                card.addEventListener('pointermove', function (e) {
                    var box = card.getBoundingClientRect();
                    var x = (e.clientX - box.left) / box.width, y = (e.clientY - box.top) / box.height;
                    card.classList.add('is-tilting');
                    card.style.setProperty('--ry', ((x - .5) * 8).toFixed(2) + 'deg');
                    card.style.setProperty('--rx', ((.5 - y) * 6).toFixed(2) + 'deg');
                });
                card.addEventListener('pointerleave', function () {
                    card.classList.remove('is-tilting');
                    card.style.setProperty('--rx', '0deg');
                    card.style.setProperty('--ry', '0deg');
                });
            });
            if (!reduceMotion && 'IntersectionObserver' in window) {
                var seen = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (e.isIntersecting) { replay(e.target, 'is-playing'); seen.unobserve(e.target); }
                    });
                }, { threshold: 0.5 });
                cards.forEach(function (c) { seen.observe(c); });
            }

            // ---- From request to pickup: the token moves stop to stop once, ending at pickup; hover/tap a stop to jump ----
            (function () {
                var journey = document.getElementById('svJourney');
                if (!journey) return;
                var stops = Array.prototype.slice.call(journey.querySelectorAll('.sv-stop'));
                var token = journey.querySelector('.sv-token i');
                if (reduceMotion || !('IntersectionObserver' in window)) {
                    stops.forEach(function (s) { s.classList.add('is-reached'); });
                    return;
                }
                journey.classList.add('is-animated');
                var at = -1, timer = null, visible = false, hovering = false, finished = false;

                function go(n) {
                    if (n === at) return;
                    at = n;
                    stops.forEach(function (s, i) {
                        s.classList.toggle('is-reached', i <= n);
                        s.classList.toggle('is-current', i === n);
                    });
                    journey.style.setProperty('--sv-p', n / (stops.length - 1));
                    token.className = 'ti ' + stops[n].dataset.token;
                    replay(journey, 'is-moving');
                }
                function run() {
                    clearInterval(timer);
                    if (!visible || hovering || finished) return;
                    timer = setInterval(function () {
                        go(at + 1);
                        if (at >= stops.length - 1) { finished = true; clearInterval(timer); }
                    }, 2600);
                }
                stops.forEach(function (stop, i) {
                    stop.addEventListener('mouseenter', function () { go(i); });
                    stop.addEventListener('focus', function () { go(i); });
                    stop.addEventListener('click', function () { go(i); });
                });
                journey.addEventListener('mouseenter', function () { hovering = true; clearInterval(timer); });
                journey.addEventListener('mouseleave', function () { hovering = false; run(); });
                new IntersectionObserver(function (entries) {
                    visible = entries[0].isIntersecting;
                    if (visible) { if (at < 0) { go(0); } run(); } else { clearInterval(timer); }
                }, { threshold: 0.4 }).observe(journey);
            })();

            // ---- With an account: the preview steps through each document once, back to the first; hovering a document redraws it ----
            var docs = document.getElementById('svDocs');
            if (!docs) return;
            var rows = Array.prototype.slice.call(docs.querySelectorAll('.svc-item'));
            var paper = document.getElementById('svPaper');
            var title = document.getElementById('svPaperTitle');
            var icon = document.getElementById('svPaperIcon');
            var link = document.getElementById('svPaperLink');
            var current = 0, timer = null, visible = false, hovering = false, cycled = false;

            function pick(n) {
                if (n === current && paper.classList.contains('is-drawing')) return;
                current = n;
                var row = rows[n];
                rows.forEach(function (r, i) { r.classList.toggle('is-active', i === n); });
                title.textContent = row.dataset.title;
                icon.className = 'ti ' + row.dataset.icon;
                link.href = row.href;
                link.querySelector('span').textContent = row.dataset.cta;
                if (!reduceMotion) replay(paper, 'is-drawing');
            }
            function cycle() {
                clearInterval(timer);
                if (!visible || hovering || reduceMotion || cycled) return;
                timer = setInterval(function () {
                    var next = (current + 1) % rows.length;
                    pick(next);
                    if (next === 0) { cycled = true; clearInterval(timer); }
                }, 4000);
            }
            rows.forEach(function (row, i) {
                row.addEventListener('mouseenter', function () { pick(i); });
                row.addEventListener('focus', function () { pick(i); });
            });
            docs.addEventListener('mouseenter', function () { hovering = true; clearInterval(timer); });
            docs.addEventListener('mouseleave', function () { hovering = false; cycle(); });
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    visible = entries[0].isIntersecting;
                    if (visible) {
                        if (!paper.dataset.drawn) { paper.dataset.drawn = '1'; if (!reduceMotion) replay(paper, 'is-drawing'); }
                        cycle();
                    } else { clearInterval(timer); }
                }, { threshold: 0.3 }).observe(docs);
            }
        })();
    </script>
    @endpush
@endsection
