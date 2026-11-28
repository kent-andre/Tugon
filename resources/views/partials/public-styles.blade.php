{{-- Styles shared by the public site (Home, Report, About, Services). Included by layouts/public. --}}
<style>
        :root {
            /* ===== Tugon dark palette ===== */
            --ink:        #031B1E;   /* night navy - page background         */
            --ink-2:      #062226;   /* alternate sections                   */
            --ink-3:      #0B2B2F;   /* raised surfaces                      */
            --navy:       #003038;   /* borders / subtle fills               */
            --blue:       #006E7F;   /* primary action blue (deep)           */
            --blue-hi:    #008196;   /* hover state                          */
            --blue-soft:  #00B8DC;   /* light blue text on dark              */
            --accent:       #22C8D0;
            --green:      #3FB37F;   /* third color: small highlights */   /* accent                               */
            --accent-hi:    #87DADE;
            --txt:        #ECF2F3;   /* main text on dark                    */
            --txt-dim:    #9FB8BE;   /* secondary text (7.9:1 on --ink-2)    */
            --line:       rgba(255,255,255,.13);

            /* ===== Design tokens (Design rules in CLAUDE.md) ===== */
            --space-1: 4px;  --space-2: 8px;  --space-3: 16px; --space-4: 24px; --space-5: 32px;
            --space-6: 48px; --space-7: 64px; --space-8: 96px; --space-9: 128px;
            --fs-display: clamp(2.5rem, 5vw, 4rem);     /* hero headline */
            --fs-h2: clamp(1.75rem, 3vw, 2.25rem);      /* section headings */
            --fs-h3: 1.25rem;                            /* item headings */
            --fs-base: 1.125rem;                         /* body */
            --fs-small: .9375rem;                        /* meta, labels */
            --ease: cubic-bezier(.2, .8, .2, 1);
            --content-max: 1200px;
            /* Horizon (hero): paddy fields at night */
            --field-1: #162B2A; --field-2: #1B3332; --field-3: #213B39; --field-4: #29423E;
            --dike: rgba(232,184,78,.16); --tree: #081819; --lamp: #E8B84E; --road: #263B3B;
        }

        /* scrollbar-gutter: the scrollbar's space is always kept, so the page does not jump sideways
           while a new page loads (short for a moment, no scrollbar) and then grows its scrollbar */
        html { scroll-behavior: smooth; scrollbar-gutter: stable; }
        body { font-family: 'Host Grotesk', 'Segoe UI', Arial, sans-serif; background: var(--ink); color: var(--txt); }
        .font-display { font-family: 'Host Grotesk', 'Segoe UI', Arial, sans-serif; letter-spacing: -0.005em; }

        .fs-xs { font-size: .8125rem; }
        .fs-2xs { font-size: .75rem; }
        .fw-extrabold { font-weight: 800; }
        .rounded-xl { border-radius: .9rem !important; }
        .rounded-2xl { border-radius: 1.25rem !important; }
        .text-brand { color: var(--blue-soft) !important; }
        .text-accent { color: var(--accent) !important; }
        .bg-brand { background-color: var(--blue) !important; }
        .btn-brand { background: var(--blue); border-color: var(--blue); color: #fff; }
        .btn-brand:hover { background: var(--blue-hi); border-color: var(--blue-hi); color: #fff; }
        .btn-accent { background: var(--accent); border-color: var(--accent); color: #042027; font-weight: 700; }
        .btn-accent:hover { background: var(--accent-hi); border-color: var(--accent-hi); color: #042027; }
        .shadow-soft { box-shadow: 0 8px 30px rgba(0,0,0,.4); }
        .shadow-lift { box-shadow: 0 16px 40px rgba(0,0,0,.5); }
        .section-py { padding-top: 6rem; padding-bottom: 6rem; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
        }


        /* ===== Navbar ===== */
        #navbar { transition: background-color .3s, box-shadow .3s; }
        /* Phone/tablet menu: the bar turns solid while the menu is open, so the links
           never sit on top of the hero text. The menu scrolls if the screen is short. */
        @media (max-width: 991.98px) {
            #navbar.menu-open { background: rgba(3,15,18,.97); backdrop-filter: blur(14px); box-shadow: 0 12px 30px rgba(0,0,0,.45); border-bottom: 1px solid var(--line); }
            #navbar.menu-open .nav-link { color: var(--txt-dim) !important; }
            #navbar.menu-open .brand-text { color: #fff !important; }
            #navbar .navbar-collapse { max-height: calc(100vh - 76px); overflow-y: auto; }
            #navbar .navbar-collapse .btn { width: 100%; }
            #navbar .navbar-collapse { padding-bottom: .75rem; }


            /* Phone menu: page links on top (with icons), then a divider, then:
               [      Check Status      ]
               [ Register ] [  Log in  ]
               [ Theme: Dark        (o) ]
               [ English            文A ]
               Every row: same height, radius and text size. */
            #navbar .nav-actions { display: grid !important; grid-template-columns: 1fr 1fr; gap: var(--space-2) !important;
                padding-top: var(--space-3); margin-top: var(--space-2) !important; border-top: 1px solid var(--line); }
            #navbar .nav-actions > * { min-height: 48px; margin: 0; font-size: var(--fs-small); font-weight: 600; line-height: 1.2; }
            #navbar .nav-actions > .btn-nav-outline { grid-column: 1 / -1; order: 1; }
            #navbar .nav-actions > .register-link { order: 2; display: flex; align-items: center; justify-content: center;
                border-radius: .9rem; border: 1.5px solid rgba(255,255,255,.35); color: #fff !important; }
            #navbar .nav-actions > .btn-accent { order: 3; display: flex; align-items: center; justify-content: center; font-weight: 700; }
            #navbar .nav-actions > .theme-toggle { order: 4; grid-column: 1 / -1; justify-self: stretch; width: auto; height: auto; border-radius: .9rem;
                display: flex; align-items: center; justify-content: space-between; padding: 0 var(--space-3); font-size: var(--fs-small); }
            #navbar .nav-actions > .theme-toggle .theme-label { display: inline; }
            #navbar .nav-actions > .theme-toggle i { font-size: 1.15rem; }
            [data-theme="sky"] #navbar .nav-actions > .theme-toggle .when-dark,
            html:not([data-theme="sky"]) #navbar .nav-actions > .theme-toggle .when-sky { display: none; }
            #navbar .nav-actions > .theme-toggle i { position: static; }
            #navbar .nav-actions > .theme-toggle .icon-moon { display: none; }
            [data-theme="sky"] #navbar .nav-actions > .theme-toggle .icon-sun { display: none; }
            [data-theme="sky"] #navbar .nav-actions > .theme-toggle .icon-moon { display: inline; transform: none; opacity: 1; }
            [data-theme="sky"] #navbar .nav-actions > .register-link { border-color: rgba(17,46,46,.35); color: #112E2E !important; }
            [data-theme="sky"] #navbar.menu-open { background: rgba(220,234,231,.97); box-shadow: 0 12px 30px rgba(0,92,94,.18); }
            [data-theme="sky"] #navbar.menu-open .nav-link { color: #004747 !important; }
            [data-theme="sky"] #navbar.menu-open .brand-text { color: #112E2E !important; }
        }
        #navbar.navbar-solid { background: rgba(3,15,18,.9); backdrop-filter: blur(14px); box-shadow: 0 8px 30px rgba(0,0,0,.4); border-bottom: 1px solid var(--line); }
        #navbar .nav-link { position: relative; color: rgba(228,236,238,.85) !important; font-weight: 600; }
        #navbar.navbar-solid .nav-link { color: var(--txt-dim) !important; }
        #navbar.navbar-solid .brand-text { color: #fff !important; }
        #navbar .brand-text { color: #fff; }
        .btn-nav-outline { border: 1.5px solid rgba(255,255,255,.35); color: #fff; font-weight: 600; font-size: .875rem; }
        .btn-nav-outline:hover { background: rgba(255,255,255,.1); border-color: #fff; color: #fff; }
        #navbar.navbar-solid .btn-nav-outline { border-color: rgba(0,184,220,.5); color: var(--blue-soft); }
        #navbar .register-link { color: rgba(228,236,238,.85); }
        #navbar.navbar-solid .register-link { color: var(--txt-dim); }
        #navbar .register-link:hover, #navbar.navbar-solid .register-link:hover { color: var(--accent); }

        /* ===== Form ===== */
        .field {
            border: 1.5px solid var(--line); border-radius: .75rem; padding: .65rem 1rem; font-size: .9rem;
            background: var(--ink-2); color: var(--txt);
        }
        .field::placeholder { color: #7E979F; }
        .field:focus { border-color: var(--blue); box-shadow: 0 0 0 .2rem rgba(0,110,127,.25); background: var(--ink-3); color: #fff; }

        .category-pill .btn-check:checked + .btn-pill {
            background: var(--blue); color: #fff; border-color: var(--blue);
            box-shadow: 0 6px 16px rgba(0,110,127,.4);
        }
        .btn-pill { border: 1px solid var(--line); border-radius: .9rem; font-size: .84rem; font-weight: 600; color: var(--txt-dim); padding: .6rem .5rem; width: 100%; background: var(--ink-2); }
        .btn-pill:hover { border-color: rgba(0,184,220,.5); color: var(--txt); }
        /* Bootstrap's ".btn-check + .btn:hover" is stronger than the rule above and made the
           category buttons go transparent with grey text on hover. This one wins. */
        .category-pill .btn-check + .btn-pill { transition: background-color .15s, border-color .15s, color .15s; }
        .category-pill .btn-check + .btn-pill:hover {
            background: var(--ink-3); border-color: rgba(0,184,220,.55); color: var(--txt); }
        .category-pill .btn-check:checked + .btn-pill:hover { background: var(--blue-hi); border-color: var(--blue-hi); color: #fff; }
        .category-pill .btn-check:focus-visible + .btn-pill { box-shadow: 0 0 0 .2rem rgba(34,200,208,.35); }
        [data-theme="sky"] .category-pill .btn-check + .btn-pill:hover { background: #F6FAF9; border-color: rgba(0,116,120,.45); color: var(--txt); }

        ::selection { background: var(--accent); color: #042027; }

        .card-flat { border: 1px solid var(--line); background: var(--ink-2); border-radius: 1.25rem; }
        .card-flat:hover { border-color: rgba(0,184,220,.35); }

        .carousel-track { transition: transform .5s cubic-bezier(.22,.68,0,1); }
        #officials-dots button { border: 0; height: .5rem; border-radius: 999px; background: #00404C; transition: all .3s; }
        #officials-dots button.active { width: 1.75rem; background: var(--green); }
        .officials-nav-btn { width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--line); background: var(--ink-3); color: var(--blue-soft); }
        .officials-nav-btn:hover { background: var(--accent); color: #042027; }

        .cta-banner { background: linear-gradient(135deg, #003038, var(--blue), #002B32); position: relative; overflow: hidden; border: 1px solid var(--line); }

        /* News: text cards from the Announcement table */
        .news-card { padding: 1.5rem; background: var(--ink-3); overflow: hidden; }
        .news-img { margin: -1.5rem -1.5rem 1.25rem; aspect-ratio: 16 / 9; overflow: hidden; background: var(--ink-2); }
        .news-img img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .4s ease; }
        .news-card:hover .news-img img { transform: scale(1.04); }

        /* Landing photo gallery: 4-column mosaic, 2 columns on phones */
        .photo-mosaic { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 210px; gap: 1rem; }
        .mosaic-tile { position: relative; margin: 0; border-radius: 1.25rem; overflow: hidden; background: var(--ink-3); border: 1px solid var(--line); }
        .mosaic-tile.is-big { grid-column: span 2; grid-row: span 2; }
        .mosaic-tile.is-wide { grid-column: span 2; }
        .mosaic-tile img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s ease; }
        .mosaic-tile:hover img { transform: scale(1.05); }
        .mosaic-tile figcaption { position: absolute; inset: auto 0 0 0; padding: 2.5rem 1rem .9rem; display: flex; flex-direction: column; align-items: flex-start; gap: .35rem;
            background: linear-gradient(to top, rgba(3,27,30,.92), rgba(3,27,30,0)); }
        .mosaic-tile .news-tag { background: rgba(3,27,30,.6); backdrop-filter: blur(4px); }
        .mosaic-caption { color: #fff; font-size: .85rem; font-weight: 600; line-height: 1.35; }
        @media (max-width: 767.98px) {
            .photo-mosaic { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 160px; gap: .75rem; }
            .mosaic-tile.is-big, .mosaic-tile.is-wide { grid-column: span 2; }
            .mosaic-tile.is-big { grid-row: span 2; }
            .mosaic-tile:not(.is-big):not(.is-wide) figcaption .mosaic-caption { display: none; }
        }
        .news-tag { border-radius: 999px; font-weight: 700; font-size: .75rem; padding: .2rem .6rem; letter-spacing: .05em;
            background: rgba(34,200,208,.15); color: var(--accent); }

        #scroll-top { width: 44px; height: 44px; border-radius: 50%; }

        .text-secondary-c { color: var(--txt-dim) !important; }

        /* ===================== THEME TOGGLE ===================== */
        .theme-toggle {
            width: 40px; height: 40px; border-radius: 50%; border: 1.5px solid rgba(255,255,255,.35);
            background: transparent; color: #fff; display: inline-flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden; font-size: 18px; flex-shrink: 0; transition: background-color .2s, border-color .2s;
        }
        .theme-toggle:hover { background: rgba(255,255,255,.1); }
        .theme-toggle .theme-label { display: none; }   /* shown in the phone menu only */
        .theme-toggle i { position: absolute; transition: transform .5s cubic-bezier(.22,.68,0,1), opacity .35s; }
        .theme-toggle .icon-moon { transform: translateY(140%) rotate(-90deg); opacity: 0; }
        [data-theme="sky"] .theme-toggle .icon-sun { transform: translateY(-140%) rotate(90deg); opacity: 0; }
        [data-theme="sky"] .theme-toggle .icon-moon { transform: none; opacity: 1; }

        /* Theme switch: a short cross-fade between two snapshots of the page (opacity only, cheap).
           Browsers without View Transitions, and weak phones, switch instantly (layout script). */
        ::view-transition-old(root), ::view-transition-new(root) { animation-duration: 250ms; animation-timing-function: var(--ease); mix-blend-mode: normal; }

        /* Clouds, shown only in the sky theme. They stay still (nothing on the page loops forever). */
        .sky-clouds { display: none; position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
        .cloud { position: absolute; background: rgba(255,255,255,.78); border-radius: 999px; filter: blur(.5px); }
        .cloud::before, .cloud::after { content: ''; position: absolute; background: inherit; border-radius: 50%; }
        .cloud::before { width: 46%; height: 150%; top: -72%; left: 16%; }
        .cloud::after { width: 34%; height: 115%; top: -52%; left: 52%; }
        .cloud.c1 { top: 16%; left: 8%;  width: 190px; height: 56px; }
        .cloud.c2 { top: 34%; left: 40%; width: 130px; height: 40px; opacity: .7; }
        .cloud.c3 { top: 8%;  left: 64%; width: 240px; height: 70px; opacity: .85; }
        .cloud.c4 { top: 58%; left: 22%; width: 160px; height: 48px; opacity: .55; }

        /* ===================== SKY THEME =====================
           Soft sky blue, never pure white, so it stays easy on the eyes.
           Rounder cards and soft shadows; the dark theme stays flat and simple. */
        [data-theme="sky"] {
            --ink:       #C6DAD5;   /* page background: deep enough that surfaces lift off it */
            --ink-2:     #D0E2DE;   /* alternate sections           */
            --ink-3:     #F4F9F8;   /* raised cards: near white, clearly above the page */
            --navy:      #AFCAC5;
            --blue:      #007478;
            --blue-hi:   #006569;
            --blue-soft: #00606A;   /* blue text on light           */
            --accent:      #00636B;   /* 4.9:1 on the page background */
            --accent-hi:   #007C86;
            --txt:       #0A2323;   /* deep navy text               */
            --txt-dim:   #2E4746;   /* 6.8:1 on the page background */
            --line:      rgba(10,35,35,.24);
        }
        [data-theme="sky"] .text-white { color: var(--txt) !important; }
        [data-theme="sky"] .bg-brand.text-white { color: #fff !important; }
        [data-theme="sky"] .btn-accent { background: #006F78; border-color: #006F78; color: #fff; }
        [data-theme="sky"] .btn-accent:hover { background: #005E66; border-color: #005E66; color: #fff; }
        [data-theme="sky"] .shadow-soft { box-shadow: 0 10px 30px rgba(0,92,94,.14); }
        [data-theme="sky"] .shadow-lift { box-shadow: 0 18px 40px rgba(0,92,94,.18); }
        [data-theme="sky"] ::selection { background: #007478; color: #fff; }

        /* Hero: drifting clouds in the sky theme */
        [data-theme="sky"] .sky-clouds { display: block; }
        [data-theme="sky"] #home > svg { fill: var(--ink); }
        [data-theme="sky"] #home [style*="rgba(255,255,255"] { background-color: rgba(255,255,255,.5) !important; border-color: rgba(17,46,46,.15) !important; }

        /* Navbar */
        [data-theme="sky"] #navbar .nav-link, [data-theme="sky"] #navbar.navbar-solid .nav-link { color: #004747 !important; }
        [data-theme="sky"] #navbar .brand-text, [data-theme="sky"] #navbar.navbar-solid .brand-text { color: #112E2E !important; }
        [data-theme="sky"] #navbar.navbar-solid { background: rgba(198,218,213,.9); box-shadow: 0 8px 30px rgba(0,92,94,.15); }
        [data-theme="sky"] .btn-nav-outline, [data-theme="sky"] #navbar.navbar-solid .btn-nav-outline { border-color: rgba(17,46,46,.35); color: #112E2E; }
        [data-theme="sky"] .btn-nav-outline:hover { background: rgba(255,255,255,.45); border-color: #112E2E; color: #112E2E; }
        [data-theme="sky"] #navbar .register-link, [data-theme="sky"] #navbar.navbar-solid .register-link { color: #004747; }
        [data-theme="sky"] .navbar-toggler-icon { filter: invert(1) brightness(.35); }
        [data-theme="sky"] .theme-toggle { border-color: rgba(17,46,46,.35); color: #112E2E; }
        [data-theme="sky"] .theme-toggle:hover { background: rgba(255,255,255,.45); }

        /* Cards and form */
        [data-theme="sky"] .card-flat { background: var(--ink-3); border-color: rgba(10,35,35,.1); border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(0,92,94,.12); }
        [data-theme="sky"] .card-flat:hover { border-color: rgba(0,116,120,.35); }
        [data-theme="sky"] .field { background: #EFF6F5; color: var(--txt); border-color: rgba(17,46,46,.15); }
        [data-theme="sky"] .field::placeholder { color: #7A9391; }
        [data-theme="sky"] .field:focus { background: #F6FAF9; color: var(--txt); border-color: var(--blue); box-shadow: 0 0 0 .2rem rgba(0,116,120,.2); }
        [data-theme="sky"] select.field option { background: #EFF6F5 !important; color: #112E2E !important; }
        [data-theme="sky"] .btn-pill { background: #E7F1EF; color: var(--txt-dim); }
        [data-theme="sky"] .btn-outline-light { color: var(--txt); border-color: rgba(17,46,46,.3); }
        [data-theme="sky"] .btn-outline-light:hover { background: rgba(255,255,255,.5); color: var(--txt); }
        [data-theme="sky"] #officials-dots button { background: #A6C5C1; }

        /* Parts that stay deep blue in the sky theme (emergency box, banner) */
        [data-theme="sky"] .keep-dark, [data-theme="sky"] .cta-banner {
            --txt: #E4ECEE; --txt-dim: #C1D2D1; --line: rgba(255,255,255,.14); --accent: #87DADE;
            --ink: #003A39; --ink-2: #0A4846; --ink-3: #0E5250;   /* dark surfaces so chips and steps keep light text readable */
        }
        [data-theme="sky"] .keep-dark { background: #003A39 !important; }

        /* ===================== REDESIGN (Nov 7) =====================
           One bold element: the paddy-field horizon under the hero. Everything
           else stays quiet: left-aligned headings, plain lists, no decoration. */
        body { font-family: 'Host Grotesk', 'Segoe UI', Arial, sans-serif; font-size: 1.0625rem; line-height: 1.6; }
        .font-display, h1, h2, h3 { font-family: 'Host Grotesk', 'Segoe UI', Arial, sans-serif; letter-spacing: -0.015em; }
        h2.font-display { font-size: clamp(1.75rem, 3vw, 2.25rem) !important; line-height: 1.15; }

        /* Section headings: left-aligned, no eyebrow pill, no underline bar */
        .section-head { max-width: 40rem; text-align: left; }
        .section-head p { margin-left: 0 !important; }

        /* ---- Hero ---- */
        .hero-bg { color: var(--txt); }
        .hero-inner { padding-top: 8.5rem; padding-bottom: 15rem; }
        .hero-place { font-weight: 700; color: var(--green); margin-bottom: 1rem; font-size: 1rem; }
        .hero-title {
            font-weight: 800; font-size: clamp(2.4rem, 5.2vw, 4.1rem); line-height: 1.04;
            letter-spacing: -0.03em; font-variation-settings: "opsz" 96; max-width: 14ch; margin-bottom: 1.25rem; color: var(--txt);
        }
        .hero-lede { color: var(--txt-dim); max-width: 34rem; font-size: 1.125rem; }
        .hero-note { color: var(--txt-dim); font-size: .95rem; margin-top: 1.25rem; }
        .hero-note a { color: var(--green); font-weight: 700; }
        .btn-hero { padding: .85rem 1.5rem; border-radius: .7rem; font-weight: 700; font-size: 1rem; }
        .btn-hero-ghost { padding: .85rem 1.5rem; border-radius: .7rem; font-weight: 700; font-size: 1rem; color: var(--txt); border: 1.5px solid var(--line); background: transparent; }
        .btn-hero-ghost:hover { border-color: var(--accent); color: var(--txt); }

        /* The horizon: tree line, coconut palms and paddy fields */
        .horizon { position: absolute; left: 0; right: 0; bottom: 0; width: 100%; height: 230px; display: block; }
        .horizon .f1 { fill: var(--field-1); } .horizon .f2 { fill: var(--field-2); }
        .horizon .f3 { fill: var(--field-3); } .horizon .f4 { fill: var(--field-4); }
        .horizon .hz-tree { fill: var(--tree); }
        .horizon .hz-palm { fill: none; stroke: var(--tree); stroke-width: 3; stroke-linecap: round; }
        .horizon .hz-dike { stroke: var(--dike); stroke-width: 1.5; vector-effect: non-scaling-stroke; }
        .horizon .hz-light { fill: var(--lamp); }
        .horizon .hz-road { fill: var(--road); }
        /* Clouds stay in the upper sky, away from the text */
        .sky-clouds { bottom: auto; height: 34%; }
        .cloud { opacity: .55 !important; }
        .cloud.c1 { top: 22%; } .cloud.c2 { top: 48%; } .cloud.c3 { top: 6%; } .cloud.c4 { display: none; }

        /* The barangay board: real notices from the office */
        .board { background: var(--ink-3); border: 1px solid var(--line); border-radius: 1rem; overflow: hidden; box-shadow: 0 24px 60px rgba(1,11,13,.45); }
        .board-head { display: flex; align-items: center; gap: .85rem; padding: 1rem 1.25rem; background: var(--accent); color: #042027; }
        .board-head img { width: 2.75rem; height: 2.75rem; border-radius: 50%; object-fit: cover; border: 2px solid rgba(4,32,39,.25); background: #fff; }
        .board-title { font-family: 'Host Grotesk', sans-serif; font-weight: 800; font-size: 1.15rem; line-height: 1.1; }
        .board-sub { font-size: .85rem; opacity: .8; }
        .board-item { display: block; padding: 1rem 1.25rem; border-top: 1px dashed var(--line); color: var(--txt); text-decoration: none; }
        .board-item:first-of-type { border-top: 0; }
        .board-label { font-size: .85rem; color: var(--txt-dim); margin-bottom: .2rem; }
        .board-main { font-weight: 700; font-size: 1.05rem; line-height: 1.3; }
        .board-meta { font-size: .9rem; color: var(--txt-dim); margin-top: .15rem; }
        .board-event { display: flex; gap: 1rem; align-items: center; }
        .board-date { flex-shrink: 0; width: 3.5rem; text-align: center; border-radius: .6rem; border: 1.5px solid var(--green); padding: .3rem 0; line-height: 1.1; }
        .board-date b { display: block; font-family: 'Host Grotesk', sans-serif; font-size: 1.5rem; color: var(--txt); }
        .board-date span { font-size: .8rem; color: var(--green); font-weight: 700; }
        .board-sos { display: flex; justify-content: space-between; align-items: center; gap: 1rem; background: rgba(214,69,69,.14); }
        .board-sos:hover { background: rgba(214,69,69,.22); color: var(--txt); }
        .board-sos strong { font-family: 'Host Grotesk', sans-serif; font-size: 1.6rem; color: #F08A8A; }

        /* One entrance, on the hero only */
        @keyframes heroIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
        @keyframes horizonIn { from { transform: translateY(12px); } to { transform: none; } }
        .hero-copy > * { animation: heroIn .4s cubic-bezier(.2,.8,.2,1) both; }
        .hero-copy > :nth-child(2) { animation-delay: .06s; } .hero-copy > :nth-child(3) { animation-delay: .12s; }
        .hero-copy > :nth-child(4) { animation-delay: .18s; } .hero-copy > :nth-child(5) { animation-delay: .24s; }
        .board { animation: heroIn .4s .15s cubic-bezier(.2,.8,.2,1) both; }
        .horizon { animation: horizonIn .4s cubic-bezier(.2,.8,.2,1) both; }
        @media (prefers-reduced-motion: reduce) { .hero-copy > *, .board, .horizon { animation: none; } }
        @media (max-width: 991.98px) { .hero-inner { padding-top: 7rem; padding-bottom: 12rem; } .horizon { height: 170px; } }

        /* Services: a plain list in columns instead of a grid of cards */
        #services .card-flat { background: transparent; border: 0; border-top: 1px solid var(--line); border-radius: 0; box-shadow: none; padding-left: 0 !important; padding-right: 0 !important; }
        #services .card-flat.border-2 { border-top: 3px solid var(--green) !important; }
        #services .card-flat h3 { border-bottom: 0 !important; }
        [data-theme="sky"] #services .card-flat { background: transparent; border-top-color: rgba(17,46,46,.18); box-shadow: none; }

        /* Closing banner: solid, no gradient wash */
        .cta-banner { background: var(--ink-3); border: 1px solid var(--line); border-top: 4px solid var(--green); }

        /* ---- Sky theme: the same horizon in daylight ---- */
        [data-theme="sky"] {
            --field-1: #8EC47F; --field-2: #7DB86E; --field-3: #6DAA5F; --field-4: #609E53;
            --dike: #B6DA9E; --tree: #3F7B48; --lamp: transparent; --road: #CDB98A;
        }
        [data-theme="sky"] .hero-place { color: #00656E; }
        [data-theme="sky"] .board { background: #E9F2F0; border-color: rgba(255,255,255,.8); box-shadow: 0 24px 50px rgba(0,92,94,.2); }
        [data-theme="sky"] { --green: #1F8A57; }
        [data-theme="sky"] .board-head { background: #006F78; color: #fff; }
        [data-theme="sky"] .board-head img { border-color: rgba(255,255,255,.5); }
        [data-theme="sky"] .board-sos { background: rgba(214,69,69,.1); }
        [data-theme="sky"] .board-sos strong { color: #B83232; }
        [data-theme="sky"] .btn-hero-ghost { border-color: rgba(17,46,46,.3); }
        [data-theme="sky"] .cta-banner { background: #003A39; }

        /* ===================== HERO PHOTO (Nov 7, semi-formal) =====================
           The real barangay in the background (public/images/barangay.jpg), under a
           tint that keeps the text readable. Replace that image to change the photo. */
        .hero-bg {
            background:
                linear-gradient(90deg, rgba(2,24,27,.94) 0%, rgba(2,24,27,.82) 42%, rgba(2,24,27,.5) 100%),
                url('{{ asset('images/barangay.jpg') }}') center 40% / cover no-repeat;
            background-color: var(--ink);
        }
        .hero-bg::after {   /* soft edge into the next section */
            content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 90px; pointer-events: none;
            background: linear-gradient(180deg, transparent, var(--ink));
        }
        [data-theme="sky"] .hero-bg {
            background:
                linear-gradient(90deg, rgba(220,234,231,.95) 0%, rgba(220,234,231,.9) 40%, rgba(220,234,231,.5) 62%, rgba(220,234,231,.12) 100%),
                url('{{ asset('images/barangay.jpg') }}') center 40% / cover no-repeat;
            background-color: var(--ink);
        }
        .hero-inner { padding-top: 9rem; padding-bottom: 7.5rem; }
        /* Phones: the wide g-5 gutter pushes rows past the screen edge, so use a smaller one */
        @media (max-width: 575.98px) { .row.g-5, .row.gx-5 { --bs-gutter-x: 1.5rem; } }
        /* Long notice or event titles wrap inside the board instead of widening it */
        .board-main, .board-meta, .board-label { overflow-wrap: anywhere; }
        .board-event > div:last-child { min-width: 0; }
        /* A calmer, semi-formal headline */
        .hero-title { font-weight: 800; font-size: clamp(2.2rem, 4.4vw, 3.5rem); line-height: 1.1; letter-spacing: -0.02em; font-variation-settings: "opsz" 48; max-width: 16ch; }
        .hero-place { display: flex; align-items: center; gap: .6rem; }
        .hero-place img { width: 30px; height: 30px; border-radius: 50%; object-fit: cover; background: #fff; }
        @media (max-width: 991.98px) { .hero-inner { padding-top: 7rem; padding-bottom: 5rem; } }

        /* ===================== COMPACT LANDING (Nov 8) =====================
           Feedback from mobile testing: shorter sections, less empty space,
           officials as a hierarchy chart, a simpler footer. */

        /* Steps strip under the hero */
        .steps-strip { padding: 1.5rem 0; border-bottom: 1px solid var(--line); }
        .steps-list { display: grid; gap: .85rem; }
        @media (min-width: 768px) { .steps-list { grid-template-columns: repeat(3, 1fr); gap: 1.5rem; } }
        .step-item { display: flex; gap: .75rem; align-items: flex-start; }
        .step-num { flex-shrink: 0; width: 1.9rem; height: 1.9rem; border-radius: .55rem; background: var(--blue); color: #fff;
            font-weight: 700; font-size: .9rem; display: flex; align-items: center; justify-content: center; }
        .step-title { font-weight: 700; color: var(--txt); line-height: 1.3; }
        .step-text { font-size: .9rem; color: var(--txt-dim); line-height: 1.4; }

        /* About */
        .about-photo { height: 14rem; object-fit: cover; border: 1px solid var(--line); }
        .reg-steps { display: grid; gap: .65rem; }
        .reg-steps li { display: flex; gap: .75rem; align-items: center; color: var(--txt-dim); }

        /* Services list */
        .svc-list { display: grid; grid-template-columns: 1fr; border-top: 1px solid var(--line); }
        @media (min-width: 768px) { .svc-list { grid-template-columns: 1fr 1fr; column-gap: 2.5rem; } }
        .svc-item { display: flex; gap: .85rem; align-items: center; padding: .85rem 0; border-bottom: 1px solid var(--line); color: var(--txt); text-decoration: none; }
        .svc-item:hover { color: var(--txt); }
        .svc-item:hover .svc-title { color: var(--accent); }
        .svc-icon { flex-shrink: 0; width: 2.5rem; height: 2.5rem; border-radius: .7rem; display: flex; align-items: center; justify-content: center;
            background: rgba(0,184,220,.13); color: var(--blue-soft); font-size: 1.2rem; }
        .svc-item.is-main .svc-icon { background: var(--green); color: #fff; }
        .svc-body { display: block; min-width: 0; }
        .svc-title { display: flex; align-items: center; gap: .4rem; font-weight: 700; line-height: 1.25; transition: color .2s; }
        .svc-desc { display: block; font-size: .875rem; color: var(--txt-dim); line-height: 1.35; margin-top: .1rem; }
        .svc-lock { display: inline-flex; align-items: center; gap: .2rem; font-size: .8125rem; font-weight: 600; color: var(--txt-dim); white-space: nowrap; }

        /* Officials hierarchy: captain on top, a line down to each group */
        .org { --org-line: rgba(0,184,220,.35); }
        [data-theme="sky"] .org { --org-line: rgba(0,116,120,.35); }
        .org-top { display: flex; justify-content: center; position: relative; }
        .org-top.has-below { padding-bottom: 1.5rem; }
        .org-top.has-below::after, .org-group + .org-group::before {
            content: ''; position: absolute; left: 50%; width: 2px; height: 1.5rem; margin-left: -1px; background: var(--org-line); }
        .org-top.has-below::after { bottom: 0; }
        .org-group + .org-group { margin-top: 1.5rem; }
        .org-group + .org-group::before { top: calc(-1.5rem - 1px); }
        .org-group { position: relative; border: 1px solid var(--line); border-radius: 1rem; padding: .9rem; background: var(--ink-2); }
        .org-label { font-weight: 700; font-size: .9rem; color: var(--txt-dim); text-align: center; margin-bottom: .75rem; }
        .org-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .6rem; }
        @media (min-width: 768px) { .org-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .org-node { display: flex; flex-direction: column; align-items: center; text-align: center; gap: .35rem;
            padding: .8rem .5rem; border-radius: .8rem; background: var(--ink-3); min-width: 0; }
        .org-node-lead { flex-direction: row; text-align: left; gap: 1rem; padding: 1rem 1.25rem; width: 100%; max-width: 22rem;
            border: 1px solid var(--line); border-top: 3px solid var(--accent); }
        .org-photo { position: relative; width: 3.5rem; height: 3.5rem; border-radius: 50%; overflow: hidden; flex-shrink: 0;
            background: var(--navy); display: flex; align-items: center; justify-content: center; }
        .org-node-lead .org-photo { width: 4.5rem; height: 4.5rem; }
        .org-photo img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .org-initials { font-weight: 700; color: var(--blue-soft); }
        .org-name { font-weight: 700; font-size: .9rem; line-height: 1.25; color: var(--txt); overflow-wrap: anywhere; }
        .org-node-lead .org-name { font-size: 1.05rem; }
        .org-role { font-size: .8rem; color: var(--accent); line-height: 1.3; }
        .min-w-0 { min-width: 0; }


        /* Phones: calm spacing everywhere (Nov 8 feedback: "too stuffed") */
        @media (max-width: 575.98px) {
            body { line-height: 1.65; }
            .container { padding-left: 1.25rem; padding-right: 1.25rem; }
            .section-py { padding-top: 3.75rem; padding-bottom: 3.75rem; }
            h2.font-display { font-size: 1.65rem !important; line-height: 1.2; }
            .section-head { margin-bottom: 2rem !important; }
            .section-head h2 { margin-bottom: .6rem !important; }

            /* Hero: an even, darker tint so text reads over the photo */
            .hero-bg {
                background:
                    linear-gradient(180deg, rgba(2,24,27,.9) 0%, rgba(2,24,27,.84) 60%, rgba(2,24,27,.95) 100%),
                    url('{{ asset('images/barangay.jpg') }}') center 40% / cover no-repeat;
            }
            [data-theme="sky"] .hero-bg {
                background:
                    linear-gradient(180deg, rgba(220,234,231,.94) 0%, rgba(220,234,231,.9) 60%, rgba(198,218,213,.95) 100%),
                    url('{{ asset('images/barangay.jpg') }}') center 40% / cover no-repeat;
            }
            .hero-inner { padding-top: 7rem; padding-bottom: 3.5rem; }
            .hero-inner > .row { --bs-gutter-y: 3rem; }
            .hero-place { font-size: .85rem; margin-bottom: 1.1rem; line-height: 1.35; }
            .hero-place img { width: 26px; height: 26px; }
            .hero-title { font-size: 1.85rem; line-height: 1.18; margin-bottom: 1.1rem; }
            .hero-lede { font-size: 1rem; line-height: 1.65; }
            /* Buttons stack full width, so nothing runs off the screen */
            .hero-actions { display: grid !important; grid-template-columns: 1fr; gap: .75rem !important; margin-top: 1.75rem !important; }
            .btn-hero, .btn-hero-ghost { width: 100%; padding: .85rem 1rem; font-size: 1rem; }
            .hero-note { font-size: .875rem; margin-top: 1.25rem; line-height: 1.5; }

            /* Board */
            .board-head { padding: .9rem 1.15rem; }
            .board-head img { width: 2.4rem; height: 2.4rem; }
            .board-sub { display: none; }
            .board-item { padding: 1.1rem 1.15rem; }
            .board-label { margin-bottom: .35rem; }
            .board-main { font-size: 1rem; line-height: 1.4; }
            .board-meta { margin-top: .3rem; }
            .board-event { gap: 1rem; }
            .board-sos strong { font-size: 1.4rem; }

            /* Steps strip */
            .steps-strip { padding: 2.25rem 0; }
            .steps-list { gap: 1.35rem; }
            .step-text { margin-top: .15rem; }

            /* Report form */
            #report .row { --bs-gutter-y: 2rem; }
            #report form > * + * { margin-top: .25rem; }
            #report .form-label { margin-bottom: .5rem; }
            #report aside { position: static !important; gap: 1.25rem !important; }

            /* About */
            .about-photo { height: 11rem; margin-top: .5rem; }
            #about .row { --bs-gutter-y: 2.75rem; }
            .reg-steps { gap: .9rem; }

            /* Services */
            .svc-item { padding: 1.05rem 0; gap: 1rem; }
            .svc-desc { margin-top: .2rem; }

            /* Officials */
            .org-top.has-below { padding-bottom: 1.75rem; }
            .org-top.has-below::after { height: 1.75rem; }
            .org-group { padding: 1.1rem; }
            .org-label { margin-bottom: 1rem; }
            .org-grid { gap: .8rem; }
            .org-node { padding: 1rem .6rem; gap: .45rem; }
            .org-node-lead { padding: 1rem 1.15rem; }
            .org-node-lead .org-photo { width: 3.75rem; height: 3.75rem; }

            /* News */
            #news .row { --bs-gutter-y: 1.5rem; }

            /* Closing banner */
            .cta-banner { padding: 2.5rem 1.35rem !important; }
            .cta-banner h2 { margin-bottom: 1rem !important; }
            .cta-banner .btn { width: 100%; }
        }

        /* ===================== Nov 8 (night): team status, transparency, location map ===================== */
        /* Barangay emergency team on the board */
        .board-sos .team-call { display: flex; flex-direction: column; align-items: flex-end; flex-shrink: 0; color: #F08A8A; }
        .board-sos .team-call i { font-size: 1.1rem; }
        .board-sos .team-call strong { font-size: 1.05rem; white-space: nowrap; }
        [data-theme="sky"] .board-sos .team-call { color: #B83232; }
        .team-dot { position: relative; width: .6rem; height: .6rem; border-radius: 50%; flex-shrink: 0; background: var(--green); }
        .team-dot[data-status="responding"] { background: #00A6B6; }
        /* Pulse ring added by js/tugon-motion.js while the team is responding */
        .team-ring { position: absolute; inset: 0; border-radius: 50%; background: inherit; opacity: 0; pointer-events: none; }
        .team-dot[data-status="off"] { background: #8299A0; }

        /* Transparency */
        .tp-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0; margin: 0 0 1.5rem; border-top: 1px solid var(--line); }
        @media (min-width: 768px) { .tp-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .tp-stats > div { padding: 1rem 1rem 1rem 0; border-bottom: 1px solid var(--line); }
        .tp-stats dt { font-weight: 500; font-size: .9rem; color: var(--txt-dim); }
        .tp-stats dd { margin: .15rem 0 0; font-size: 1.75rem; font-weight: 700; color: var(--txt); line-height: 1.2; font-variant-numeric: tabular-nums; }
        .tp-note { display: block; font-size: .8125rem; color: var(--txt-dim); margin-top: .15rem; }
        .tp-charts { display: grid; gap: 1rem; grid-template-columns: 1fr; }
        @media (min-width: 992px) { .tp-charts { grid-template-columns: 1fr 1.3fr 1.3fr; } }
        .tp-chart { margin: 0; padding: 1rem; border: 1px solid var(--line); border-radius: 1rem; background: var(--ink-2); }
        .tp-chart figcaption { font-weight: 700; color: var(--txt); margin-bottom: .75rem; }
        .tp-canvas { position: relative; height: 220px; }

        /* Location map in the report form */
        .location-map { height: 240px; border-radius: .75rem; overflow: hidden; border: 1px solid var(--line); }
        .location-map .leaflet-control-attribution { font-size: 9px; }

        @media (max-width: 575.98px) {
            .tp-stats > div { padding: .9rem .75rem .9rem 0; }
            .tp-stats dd { font-size: 1.45rem; }
            .tp-canvas { height: 200px; }
            .board-sos .team-call strong { font-size: .95rem; }
        }

        /* Officials chart: cards centered under the Captain, boxes only as wide as their cards */
        .org { display: flex; flex-direction: column; align-items: center; }
        .org-top { width: 100%; }
        .org-group { width: fit-content; max-width: 100%; margin-left: auto; margin-right: auto; padding: 1rem 1.25rem 1.25rem; }
        .org-grid { display: flex !important; flex-wrap: wrap; justify-content: center; gap: .75rem; }
        .org-grid > .org-node { flex: 0 0 13.5rem; }
        @media (max-width: 575.98px) {
            .org-group { width: 100%; padding: 1rem .75rem; }
            .org-grid > .org-node { flex: 0 0 calc(50% - .4rem); }
        }

        /* ===================== MULTI-PAGE SITE (Nov 14) =====================
           The landing page is split into Home, Report, About and Services.
           Navbar: four links in one rounded group; the current page is filled in. */
        .nav-group { display: flex; align-items: center; gap: .15rem; }
        @media (min-width: 992px) {
            .nav-group { padding: .3rem; border-radius: 999px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.1); }
            #navbar .nav-group .nav-link { padding: .45rem 1rem !important; border-radius: 999px; font-size: .95rem; line-height: 1.2;
                transition: background-color .2s, color .2s; }
            #navbar .nav-group .nav-link:hover { color: #fff !important; background: rgba(255,255,255,.07); }
            #navbar .nav-group .nav-link.active { color: #fff !important; background: rgba(34,200,208,.18); }
            #navbar .nav-group .nav-ico { display: none; }
            [data-theme="sky"] .nav-group { background: rgba(255,255,255,.4); border-color: rgba(17,46,46,.1); }
            [data-theme="sky"] #navbar .nav-group .nav-link:hover { color: #112E2E !important; background: rgba(255,255,255,.55); }
            [data-theme="sky"] #navbar .nav-group .nav-link.active { color: #fff !important; background: #006F78; }
        }
        @media (max-width: 991.98px) {
            .nav-group { flex-direction: column; align-items: stretch; gap: .2rem; }
            #navbar .nav-group .nav-link { display: flex; align-items: center; gap: .75rem; padding: .7rem .75rem !important; border-radius: .8rem; }
            #navbar .nav-group .nav-link.active { background: rgba(34,200,208,.14); color: #fff !important; }
            #navbar .nav-group .nav-ico { font-size: 1.15rem; color: var(--accent); }
            [data-theme="sky"] #navbar .nav-group .nav-link.active { background: rgba(0,111,120,.12); color: #112E2E !important; }
        }
        .btn-login { padding: .5rem 1.15rem; }

        /* Inner page header: same photo as Home, shorter */
        .page-hero .hero-inner { padding-top: 8.75rem; padding-bottom: 3.75rem; }
        .page-hero h1 { font-weight: 800; font-size: clamp(2rem, 3.8vw, 3rem); line-height: 1.1; letter-spacing: -0.02em; margin-bottom: .85rem; color: var(--txt); }
        .page-hero .hero-lede { max-width: 38rem; }
        .page-jump { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.5rem; }
        .page-jump a { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .9rem; border-radius: 999px; font-size: .875rem; font-weight: 600;
            color: var(--txt); text-decoration: none; border: 1px solid var(--line); background: rgba(255,255,255,.04); transition: border-color .2s, color .2s; }
        .page-jump a:hover { border-color: var(--accent); color: var(--accent); }
        .page-jump i { color: var(--accent); }
        [data-theme="sky"] .page-jump a { background: rgba(255,255,255,.75); }
        @media (max-width: 575.98px) { .page-hero .hero-inner { padding-top: 7rem; padding-bottom: 2.75rem; } }

        /* Eyebrow over section headings */
        .eyebrow { display: inline-flex; align-items: center; gap: .45rem; font-size: .8rem; font-weight: 700; letter-spacing: .06em;
            text-transform: uppercase; color: var(--accent); margin-bottom: .6rem; }

        /* Shortcut cards (Home) */
        .go-grid { display: grid; gap: 1rem; }
        @media (min-width: 768px) { .go-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .go-card { display: flex; flex-direction: column; gap: .5rem; padding: 1.4rem; border-radius: 1.1rem; border: 1px solid var(--line);
            background: var(--ink-3); color: var(--txt); text-decoration: none; transition: border-color .2s, transform .25s cubic-bezier(.22,.68,0,1); }
        .go-card:hover { color: var(--txt); border-color: rgba(34,200,208,.45); transform: translateY(-3px); }
        .go-card .svc-icon { margin-bottom: .35rem; }
        .go-card-t { font-weight: 700; font-size: 1.05rem; display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
        .go-card-t i { color: var(--accent); transition: transform .25s; }
        .go-card:hover .go-card-t i { transform: translateX(3px); }
        .go-card-d { font-size: .9rem; color: var(--txt-dim); line-height: 1.5; }
        [data-theme="sky"] .go-card { background: rgba(231,241,239,.92); border-color: rgba(255,255,255,.8); box-shadow: 0 10px 24px rgba(0,92,94,.1); }

        /* ---- Contact (About): three ways to reach the barangay on one line, most urgent first ----
           Each row: a node on the line, what it is for, and how to do it. The line draws
           itself in once the list scrolls into view (js in about.blade.php). */
        .reach { --node: 40px; --sos: #F08A8A; margin-top: var(--space-6); }
        [data-theme="sky"] .reach { --sos: #B83232; }
        .reach-row { position: relative; display: grid; grid-template-columns: var(--node) minmax(0, 1fr);
            column-gap: var(--space-3); padding-bottom: var(--space-6); }
        .reach-row:last-child { padding-bottom: 0; }
        /* The line between nodes: a faint track, and a lit stroke drawn over it */
        .reach-row:not(:last-child)::before, .reach-row:not(:last-child)::after { content: ''; position: absolute;
            left: calc(var(--node) / 2 - 1px); top: var(--node); bottom: 0; width: 2px; }
        .reach-row:not(:last-child)::before { background: var(--line); }
        .reach-row:not(:last-child)::after { background: var(--accent); transform-origin: top; }
        .reach-row.is-sos::after { background: linear-gradient(to bottom, var(--sos), var(--accent) 70%); }

        .reach-node { grid-row: 1 / span 2; position: relative; z-index: 1; width: var(--node); height: var(--node); border-radius: 50%;
            display: grid; place-items: center; font-size: 1.2rem; color: var(--accent);
            background: color-mix(in srgb, var(--accent) 14%, var(--ink)); border: 1px solid color-mix(in srgb, var(--accent) 45%, transparent); }
        .is-sos .reach-node { color: var(--sos); background: color-mix(in srgb, var(--sos) 14%, var(--ink));
            border-color: color-mix(in srgb, var(--sos) 50%, transparent); }
        .reach-ping { position: absolute; top: 0; right: 0; width: 10px; height: 10px; border-radius: 50%;
            background: var(--sos); box-shadow: 0 0 0 2px var(--ink); }
        .reach-ping::after { content: ''; position: absolute; inset: 0; border-radius: inherit; background: var(--sos); opacity: 0; }

        .reach-what, .reach-do { grid-column: 2; min-width: 0; }
        .reach-when { margin: 0 0 var(--space-1); font-size: var(--fs-small); font-weight: 700; color: var(--accent); }
        .is-sos .reach-when { color: var(--sos); }
        .reach-title { margin: 0 0 var(--space-2); font-size: var(--fs-h3); font-weight: 700; line-height: 1.3; color: var(--txt); }
        .reach-desc { margin: 0; max-width: 65ch; color: var(--txt-dim); }

        .reach-do { display: flex; flex-direction: column; align-items: flex-start; gap: var(--space-1); margin-top: var(--space-3); }
        .reach-label, .reach-meta { font-size: var(--fs-small); color: var(--txt-dim); overflow-wrap: anywhere; }
        a.reach-meta { text-decoration: none; display: inline-flex; align-items: center; gap: var(--space-2); }
        a.reach-meta:hover { color: var(--accent); }
        .reach-number { font-size: var(--fs-h2); font-weight: 800; line-height: 1.1; letter-spacing: -0.02em;
            font-variant-numeric: tabular-nums; color: var(--sos); text-decoration: none; }
        .reach-number:hover { text-decoration: underline; text-decoration-thickness: 2px; text-underline-offset: 6px; }
        .reach-link { display: inline-flex; align-items: center; gap: var(--space-2); font-weight: 700; color: var(--accent); text-decoration: none; }
        .reach-link:hover { color: var(--accent-hi); }
        .reach-link.is-quiet { font-size: var(--fs-small); font-weight: 600; color: var(--txt-dim); }
        .reach-link.is-quiet:hover { color: var(--accent); }
        .reach-link i { transition: transform 200ms var(--ease); }
        .reach-link:hover .ti-arrow-right { transform: translateX(4px); }
        .reach-link:hover .ti-arrow-up { transform: translateY(-4px); }
        .reach-address { font-weight: 700; color: var(--txt); }
        .reach-actions { display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-2) var(--space-4); margin: var(--space-2) 0; }

        /* Copy address: the copy icon turns into a check for a moment */
        .reach-copy { display: inline-flex; align-items: center; gap: var(--space-2); min-height: 40px; padding: var(--space-1) var(--space-3);
            border-radius: 999px; border: 1px solid var(--line); background: transparent; color: var(--txt);
            font-size: var(--fs-small); font-weight: 600; transition: transform 200ms var(--ease); }
        .reach-copy:hover { border-color: var(--accent); }
        .reach-copy:active { transform: scale(.96); }
        .reach-copy-icon { position: relative; width: 1rem; height: 1rem; color: var(--accent); }
        .reach-copy-icon i { position: absolute; inset: 0; display: grid; place-items: center; transition: opacity 200ms var(--ease), transform 200ms var(--ease); }
        .reach-copy-icon .ti-check { opacity: 0; transform: scale(.4); }
        .reach-copy.is-done .ti-copy { opacity: 0; transform: scale(.4); }
        .reach-copy.is-done .ti-check { opacity: 1; transform: none; }

        .reach a:focus-visible, .reach-copy:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; border-radius: 6px; }
        .reach-copy:focus-visible { border-radius: 999px; }

        @media (min-width: 992px) {
            .reach { --node: 48px; }
            .reach-row { grid-template-columns: var(--node) minmax(0, 34rem) minmax(0, 1fr); column-gap: var(--space-5); }
            .reach-do { padding-left: var(--space-4); }
            .reach-do { grid-column: 3; grid-row: 1; margin-top: 0; padding-top: var(--space-4); }
            .reach-node { font-size: 1.35rem; }
        }

        @media (prefers-reduced-motion: no-preference) {
            .reach-ping::after { animation: reachPing 1.6s var(--ease) infinite; }
            /* Entrance: node pops, its line draws down to the next one, then the words rise in */
            .reach.is-armed .reach-node { opacity: 0; transform: scale(.6);
                transition: opacity 300ms var(--ease), transform 300ms var(--ease); transition-delay: calc(var(--i) * 260ms); }
            .reach.is-armed .reach-row::after { transform: scaleY(0);
                transition: transform 400ms var(--ease); transition-delay: calc(var(--i) * 260ms + 150ms); }
            .reach.is-armed .reach-what, .reach.is-armed .reach-do { opacity: 0; transform: translateY(12px);
                transition: opacity 400ms var(--ease), transform 400ms var(--ease); transition-delay: calc(var(--i) * 260ms + 100ms); }
            .reach.is-armed .reach-do { transition-delay: calc(var(--i) * 260ms + 180ms); }
            .reach.is-armed.is-in .reach-node, .reach.is-armed.is-in .reach-what, .reach.is-armed.is-in .reach-do { opacity: 1; transform: none; }
            .reach.is-armed.is-in .reach-row::after { transform: none; }
        }
        @keyframes reachPing { from { opacity: .7; transform: scale(1); } to { opacity: 0; transform: scale(2.6); } }

        /* Sections fade up once as they scroll into view (js below; skipped for reduced motion) */
        .js-reveal .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .8s cubic-bezier(.22,.68,0,1); }
        .js-reveal .reveal.is-in { opacity: 1; transform: none; }

        /* ===================== MODERN PASS (Nov 14, evening) =====================
           Tracking box in the hero, live strip, bento grid. */

        /* ---- Hero: report button + tracking box on one row ---- */
        .hero-actions { display: flex; flex-wrap: wrap; align-items: stretch; gap: .75rem; margin-top: 1.75rem; }
        .hero-actions .btn-hero { display: inline-flex; align-items: center; gap: .5rem; }
        /* Emergency pill under the hero actions: team status and the number to call */
        .lp-pill { display: inline-flex; align-items: center; flex-wrap: wrap; gap: var(--space-2); margin-top: var(--space-3);
            padding: var(--space-2) var(--space-3); border-radius: 999px; border: 1px solid var(--line);
            color: var(--txt-dim); font-size: .9rem; text-decoration: none; transition: border-color .2s; }
        .lp-pill:hover { border-color: #F08A8A; color: var(--txt-dim); }
        .lp-pill b { color: var(--txt); white-space: nowrap; }
        .lp-pill .ti { color: #F08A8A; }
        .track-box { position: relative; display: flex; align-items: center; flex: 1 1 18rem; max-width: 24rem; min-width: 0;
            border-radius: .7rem; border: 1.5px solid var(--line); background: var(--ink-3);
            box-shadow: 0 8px 24px rgba(0,0,0,.25); transition: border-color .2s; }
        .track-box:focus-within { border-color: var(--accent); }
        .track-ico { position: absolute; left: .9rem; color: var(--txt-dim); font-size: 1.05rem; pointer-events: none; }
        .track-input { flex: 1; min-width: 0; height: 100%; min-height: 3.1rem; padding: 0 .5rem 0 2.5rem; border: 0; background: transparent;
            color: var(--txt); font-size: .975rem; font-weight: 500; outline: none; text-transform: uppercase; letter-spacing: .02em; }
        .track-input::placeholder { color: var(--txt-dim); text-transform: none; letter-spacing: 0; }
        .track-btn { flex-shrink: 0; margin: .3rem; padding: .5rem 1rem; border: 0; border-radius: .5rem; font-weight: 700; font-size: .9rem;
            background: transparent; color: var(--accent); box-shadow: inset 0 0 0 1.5px var(--accent); transition: background-color .2s, color .2s; }
        .track-btn:hover { background: var(--accent); color: var(--ink); }
        [data-theme="sky"] .track-box { background: #fff; border-color: rgba(17,46,46,.2); box-shadow: 0 8px 24px rgba(0,92,94,.12); }
        @media (max-width: 575.98px) {
            .hero-actions { display: grid !important; grid-template-columns: 1fr; }
            .track-box { max-width: none; flex-basis: auto; }
        }

        /* ---- Live strip: overlaps the hero's bottom edge on wide screens ---- */
        .pulse-wrap { position: relative; z-index: 3; background: var(--ink); padding: 1.25rem 0 0; }
        .pulse { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border: 1px solid var(--line); border-radius: 1.1rem;
            background: var(--ink-3); overflow: hidden; box-shadow: 0 18px 40px rgba(1,11,13,.35); }
        .pulse-head { grid-column: 1 / -1; display: flex; align-items: center; justify-content: space-between; gap: .75rem; flex-wrap: wrap;
            padding: .75rem 1.1rem; border-bottom: 1px solid var(--line); }
        .pulse-live { display: inline-flex; align-items: center; gap: .55rem; font-weight: 700; font-size: .9rem; color: var(--txt); }
        .pulse-asof { font-size: .8rem; color: var(--txt-dim); }
        .pulse-item { display: flex; flex-direction: column; justify-content: center; gap: .1rem; padding: 1rem 1.1rem; min-width: 0;
            border-bottom: 1px solid var(--line); color: var(--txt-dim); font-size: .85rem; text-decoration: none; }
        .pulse-item:not(.pulse-team) { border-right: 1px solid var(--line); }
        .pulse > .pulse-item:nth-child(4) { border-right: 0; }
        .pulse-num { font-size: 1.6rem; font-weight: 700; color: var(--txt); line-height: 1.15; font-variant-numeric: tabular-nums; letter-spacing: -0.02em; }
        .pulse-word { font-size: 1.35rem; }
        .pulse-team { grid-column: 1 / -1; border-bottom: 0; transition: background-color .2s; }
        .pulse-team:hover { background: rgba(214,69,69,.08); color: var(--txt-dim); }
        .pulse-team b { color: var(--txt); font-size: 1rem; }
        @media (min-width: 992px) {
            .pulse-wrap { padding-top: 0; background: transparent; margin-top: -3.25rem; }
            .pulse { grid-template-columns: 1.15fr 1fr 1fr 1fr 1.35fr; }
            .pulse-head { grid-column: auto; flex-direction: column; align-items: flex-start; justify-content: center; gap: .15rem;
                border-bottom: 0; border-right: 1px solid var(--line); padding: 1.1rem 1.25rem; }
            .pulse-item { border-bottom: 0; border-right: 1px solid var(--line); padding: 1.1rem 1.25rem; }
            .pulse > .pulse-item:nth-child(4) { border-right: 1px solid var(--line); }
            .pulse-team { grid-column: auto; border-right: 0; }
            .bento-section { padding-top: 4.5rem; }
        }
        [data-theme="sky"] .pulse { box-shadow: 0 18px 40px rgba(0,92,94,.16); background: #EDF4F3; border-color: rgba(255,255,255,.8); }


        /* ---- Bento grid ---- */
        .bento { display: grid; gap: 1rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .bento .bt-report, .bento .bt-docs { grid-column: 1 / -1; }
        @media (min-width: 992px) {
            .bento { grid-template-columns: repeat(4, minmax(0, 1fr)); grid-template-rows: auto auto; }
            .bento .bt-report { grid-column: 1 / span 2; grid-row: 1 / span 2; }
            .bento .bt-docs { grid-column: 3 / span 2; }
        }
        .bt { position: relative; display: flex; flex-direction: column; gap: .4rem; padding: 1.4rem; border-radius: 1.25rem; min-width: 0;
            border: 1px solid var(--line); background: var(--ink-3); color: var(--txt); text-decoration: none; overflow: hidden;
            transition: border-color .25s, transform .3s cubic-bezier(.22,.68,0,1), box-shadow .3s; }
        .bt:hover { color: var(--txt); border-color: rgba(34,200,208,.45); transform: translateY(-3px); box-shadow: 0 16px 34px rgba(1,11,13,.35); }
        .bt:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
        .bt-kicker { display: inline-flex; align-items: center; gap: .35rem; font-size: .78rem; font-weight: 700; letter-spacing: .05em;
            text-transform: uppercase; color: var(--green); }
        .bt-title { display: block; font-weight: 700; font-size: 1.35rem; line-height: 1.2; letter-spacing: -0.015em; color: var(--txt); }
        .bt-title-sm { font-size: 1.05rem; margin-top: auto; }
        .bt-text { display: block; font-size: .9rem; color: var(--txt-dim); line-height: 1.5; }
        .bt-arrow { flex-shrink: 0; width: 2.25rem; height: 2.25rem; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            border: 1px solid var(--line); color: var(--accent); transition: transform .25s, background-color .25s; }
        .bt:hover .bt-arrow { transform: rotate(45deg); background: rgba(34,200,208,.12); }

        /* Report tile: the one solid blue tile, with a faint grid */
        .bt-report { background: var(--blue); border-color: transparent; color: #fff; padding: 1.75rem; gap: .6rem; min-height: 19rem; }
        .bt-report::before { content: ''; position: absolute; inset: 0; pointer-events: none; }
        .bt-report > * { position: relative; }
        .bt-report:hover { color: #fff; border-color: transparent; box-shadow: 0 20px 44px rgba(0,110,127,.35); }
        .bt-report .bt-kicker { color: #BFF0D6; }
        .bt-report .bt-title { color: #fff; font-size: clamp(1.6rem, 2.6vw, 2.1rem); }
        .bt-report .bt-text { color: rgba(255,255,255,.82); max-width: 30rem; font-size: .975rem; }
        .bt-cats { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .5rem; }
        .bt-cat { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .7rem; border-radius: 999px; font-size: .8rem; font-weight: 600;
            background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.14); }
        .bt-go { margin-top: auto; padding-top: 1rem; display: inline-flex; align-items: center; gap: .45rem; font-weight: 700; }
        .bt-go i { transition: transform .25s; }
        .bt-report:hover .bt-go i { transform: translateX(4px); }

        /* Documents tile */
        .bt-docs-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .5rem; margin-top: .75rem; }
        .bt-docs-list > span { display: flex; align-items: center; gap: .5rem; min-width: 0; padding: .6rem .7rem; border-radius: .75rem;
            background: var(--ink-2); border: 1px solid var(--line); font-size: .85rem; font-weight: 600; color: var(--txt); line-height: 1.25; }
        .bt-docs-list i { color: var(--blue-soft); font-size: 1.05rem; flex-shrink: 0; }
        @media (max-width: 575.98px) {
            .bt-docs-list { grid-template-columns: 1fr; }
            .pulse-item { padding: .85rem .8rem; font-size: .78rem; }
            .pulse-num { font-size: 1.35rem; }
            .pulse-word { font-size: 1.15rem; }
        }

        /* Council tile: overlapping faces */
        .bt-faces { display: flex; margin-bottom: .9rem; }
        .bt-face { position: relative; width: 2.6rem; height: 2.6rem; border-radius: 50%; overflow: hidden; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; background: var(--navy); color: var(--blue-soft);
            font-size: .78rem; font-weight: 700; border: 2px solid var(--ink-3); }
        .bt-face + .bt-face { margin-left: -.6rem; }
        .bt-face img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .bt-face-more { background: var(--ink-2); color: var(--txt-dim); }

        /* Rate tile: a ring filled to the resolution rate */
        .bt-ring { --p: 0; width: 4.25rem; height: 4.25rem; border-radius: 50%; margin-bottom: .9rem; display: grid; place-items: center;
            background: conic-gradient(var(--green) calc(var(--p) * 1%), var(--line) 0); }
        .bt-ring > span { width: 3.3rem; height: 3.3rem; border-radius: 50%; background: var(--ink-3); display: grid; place-items: center;
            font-weight: 700; font-size: .95rem; color: var(--txt); font-variant-numeric: tabular-nums; }

        [data-theme="sky"] .bt { background: rgba(231,241,239,.92); border-color: rgba(255,255,255,.8); box-shadow: 0 10px 24px rgba(0,92,94,.1); }
        [data-theme="sky"] .bt:hover { box-shadow: 0 16px 34px rgba(0,92,94,.16); }
        [data-theme="sky"] .bt-report { background: #006F78; }
        [data-theme="sky"] .bt-docs-list > span { background: #E7F1EF; }
        [data-theme="sky"] .bt-face { border-color: #E7F1EF; }
        [data-theme="sky"] .bt-ring > span { background: #E7F1EF; }
        @media (max-width: 575.98px) {
            .bt { padding: 1.15rem; border-radius: 1.1rem; }
            .bt-report { padding: 1.35rem; min-height: 0; }
            .bt-title-sm { font-size: 1rem; }
            .bt-ring { width: 3.6rem; height: 3.6rem; } .bt-ring > span { width: 2.8rem; height: 2.8rem; font-size: .85rem; }
            .bt-face { width: 2.25rem; height: 2.25rem; }
        }
        /* ===================== STORIES, CAPTAIN, MAP, LANGUAGE (Nov 14, night) ===================== */

        /* ---- Fixed in Alejal ---- */
        .stories { display: grid; gap: 1rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        @media (max-width: 991.98px) {
            /* Phones and tablets: swipe sideways, one and a bit cards in view */
            .stories { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; gap: .85rem; padding-bottom: .5rem;
                margin: 0 -1.25rem; padding-left: 1.25rem; padding-right: 1.25rem; scrollbar-width: none; }
            .stories::-webkit-scrollbar { display: none; }
            .story { flex: 0 0 min(80%, 20rem); scroll-snap-align: start; }
        }
        @media (min-width: 992px) {
            .stories-layout.is-few { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); gap: 3rem; align-items: center; }
            .stories-layout.is-few .stories-head { flex-direction: column; align-items: flex-start !important; margin-bottom: 0 !important; }
            .stories-layout.is-few .stories { grid-template-columns: repeat(var(--n, 1), minmax(0, 1fr)); }
            .stories-layout.is-few[style*="--n: 1"] .stories { max-width: 26rem; }
        }
        .story { display: flex; flex-direction: column; border-radius: 1.15rem; overflow: hidden; border: 1px solid var(--line); background: var(--ink-3); min-width: 0; }
        .story-media { position: relative; aspect-ratio: 16 / 10; background: var(--navy); }
        .story-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .story-ph { position: absolute; inset: 0; display: grid; place-items: center; font-size: 2.6rem; color: var(--blue-soft);
            background: radial-gradient(circle at 30% 20%, rgba(0,184,220,.18), transparent 60%), var(--navy); }
        .story-badge { position: absolute; left: .75rem; bottom: .75rem; display: inline-flex; align-items: center; gap: .3rem; padding: .3rem .65rem;
            border-radius: 999px; font-size: .78rem; font-weight: 700; background: rgba(3,21,24,.82); color: #7FE0AE;
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
        .story-body { padding: 1rem 1.1rem 1.15rem; display: flex; flex-direction: column; gap: .4rem; flex: 1; }
        .story-meta { font-size: .8rem; font-weight: 700; color: var(--accent); }
        .story-note { margin: 0; font-weight: 600; color: var(--txt); line-height: 1.4; }
        .story-dates { margin-top: auto; display: flex; align-items: center; gap: .4rem; font-size: .8rem; color: var(--txt-dim); }
        [data-theme="sky"] .story { background: rgba(231,241,239,.92); border-color: rgba(255,255,255,.8); box-shadow: 0 10px 24px rgba(0,92,94,.1); }
        [data-theme="sky"] .story-media, [data-theme="sky"] .story-ph { background-color: #BBD3CF; }

        /* ---- Message from the Punong Barangay ---- */
        .captain-section { padding-top: 2rem !important; }
        .captain { display: grid; gap: 1.5rem; margin: 0; padding: 1.75rem; border-radius: 1.4rem; border: 1px solid var(--line);
            background: var(--ink-3); position: relative; overflow: hidden; }
        .captain::before { content: "\201C"; position: absolute; right: 1.5rem; top: -1.5rem; font-size: 10rem; line-height: 1;
            font-family: Georgia, serif; color: rgba(34,200,208,.08); pointer-events: none; }
        @media (min-width: 768px) { .captain { grid-template-columns: auto 1fr; align-items: center; gap: 2.25rem; padding: 2.25rem 2.5rem; } }
        .captain-photo { width: 7.5rem; height: 7.5rem; border-radius: 1.25rem; overflow: hidden; background: var(--navy); display: grid; place-items: center;
            font-size: 1.8rem; font-weight: 700; color: var(--blue-soft); border: 3px solid rgba(34,200,208,.25); }
        .captain-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .captain-quote { margin: 0 0 1rem; }
        .captain-quote p { margin: 0; font-size: clamp(1.05rem, 1.6vw, 1.25rem); line-height: 1.6; color: var(--txt); font-weight: 500; max-width: 46rem; }
        .captain-sign { display: flex; flex-direction: column; }
        .captain-sign strong { color: var(--txt); }
        .captain-sign span { font-size: .875rem; color: var(--txt-dim); }
        [data-theme="sky"] .captain { background: rgba(231,241,239,.92); border-color: rgba(255,255,255,.8); box-shadow: 0 10px 24px rgba(0,92,94,.1); }
        @media (max-width: 575.98px) { .captain { padding: 1.35rem; } .captain-photo { width: 5.5rem; height: 5.5rem; font-size: 1.4rem; } }

        /* ---- Find your way around Alejal ---- */
        .amap { display: grid; gap: 1rem; }
        @media (min-width: 992px) { .amap { grid-template-columns: minmax(0, 1fr) minmax(0, 2fr); align-items: stretch; } }
        .amap-list { display: flex; flex-direction: column; gap: .75rem; }
        .amap-home { padding: 1.1rem; border-radius: 1rem; border: 1px solid var(--line); background: var(--ink-3); color: var(--txt); }
        .amap-actions { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1rem; }
        .amap-actions .btn { display: inline-flex; align-items: center; gap: .35rem; font-weight: 600; padding: .4rem .9rem; }
        .amap-ghost { color: var(--txt); border: 1px solid var(--line); background: transparent; }
        .amap-ghost:hover { color: var(--accent); border-color: var(--accent); }
        .amap-label { margin-top: .5rem; font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--txt-dim); }
        .amap-soon-list { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
        .amap-soon-list li { display: flex; align-items: center; gap: .5rem; padding: .65rem .75rem; border-radius: .8rem;
            border: 1px dashed var(--line); font-size: .85rem; color: var(--txt-dim); }
        .amap-soon-list i { font-size: 1.05rem; color: var(--blue-soft); }
        .amap-go { margin-left: auto; color: var(--txt-dim); transition: transform .2s; }
        button.amap-place:hover .amap-go { transform: translateX(3px); color: var(--accent); }

        /* Map pins and controls */
        .amap-pin span { position: relative; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%;
            background: var(--blue); color: #fff; font-size: 17px; border: 2px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,.4); }
        .amap-pin.is-pulse span::before { content: ""; position: absolute; inset: -2px; border-radius: 50%; border: 2px solid var(--blue);
            animation: amapPulse 2s ease-out 3; }
        @keyframes amapPulse { from { transform: scale(1); opacity: .9; } to { transform: scale(2.4); opacity: 0; } }
        .amap-tip { background: var(--ink); color: #fff; border: 0; border-radius: 999px; padding: .25rem .7rem; font-weight: 700;
            font-family: inherit; font-size: .8rem; box-shadow: 0 4px 12px rgba(0,0,0,.35); }
        .amap-tip::before { border-top-color: var(--ink) !important; }
        .amap-bar { display: flex; gap: .4rem; }
        .amap-switch { display: flex; padding: 3px; border-radius: 999px; background: rgba(3,27,30,.85); backdrop-filter: blur(6px); }
        .amap-switch button, .amap-recenter { border: 0; background: transparent; color: #C3D7DD; font: 600 .78rem/1 'Host Grotesk', 'Segoe UI', Arial, sans-serif;
            padding: .45rem .8rem; border-radius: 999px; cursor: pointer; }
        .amap-switch button.is-on { background: #fff; color: #031B1E; }
        .amap-recenter { width: 2.1rem; padding: 0; display: grid; place-items: center; font-size: 1.05rem; background: rgba(3,27,30,.85); backdrop-filter: blur(6px); }
        .amap-recenter:hover, .amap-switch button:not(.is-on):hover { color: #fff; }
        .amap-activate { position: absolute; left: 50%; bottom: 1rem; transform: translateX(-50%); z-index: 500; pointer-events: none;
            padding: .4rem .85rem; border-radius: 999px; background: rgba(3,27,30,.8); color: #fff; font-size: .8rem; white-space: nowrap;
            transition: opacity .3s; }
        .amap-map.is-active .amap-activate { opacity: 0; }
        .amap-loading i { animation: amapSpin 1s linear infinite; display: inline-block; }
        @keyframes amapSpin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .amap-pin.is-pulse span::before, .amap-loading i { animation: none; } }
        .amap-place { display: flex; align-items: center; gap: .85rem; width: 100%; text-align: left; padding: .8rem .9rem; border-radius: .9rem;
            border: 1px solid var(--line); background: var(--ink-3); color: var(--txt); transition: border-color .2s, background-color .2s; }
        button.amap-place:hover, .amap-place.is-on { border-color: rgba(34,200,208,.5); }
        .amap-place .svc-icon.is-evac { background: rgba(63,179,127,.16); color: var(--green); }
        .amap-name { display: block; font-weight: 700; line-height: 1.25; }
        .amap-type { display: block; font-size: .825rem; color: var(--txt-dim); }
        .amap-map { position: relative; min-height: 28rem; border-radius: 1.1rem; overflow: hidden; border: 1px solid var(--line); background: var(--navy); z-index: 0; }
        .amap-loading { position: absolute; inset: 0; display: grid; place-items: center; color: var(--txt-dim); font-size: .9rem; }
        .amap-map .leaflet-control-attribution { font-size: 9px; }
        [data-theme="sky"] .amap-place, [data-theme="sky"] .amap-home { background: rgba(231,241,239,.92); border-color: rgba(255,255,255,.8); }
        [data-theme="sky"] .amap-soon-list li { border-color: rgba(17,46,46,.2); }
        @media (max-width: 575.98px) { .amap-map { min-height: 18rem; } }
        /* ---- Phones: the hero is as tall as its content, so tall screens don't get an empty block ----
           6rem = space under the top bar. */
        @media (max-width: 575.98px) {
            #home .hero-inner { padding-top: 6rem; padding-bottom: 3rem; }
            #home .hero-place { font-size: .95rem; margin-bottom: 1.4rem; }
            #home .hero-place img { width: 30px; height: 30px; }
            #home .hero-title { font-size: clamp(2.3rem, 10.5vw, 2.75rem); line-height: 1.12; margin-bottom: 1.25rem; max-width: none; }
            #home .hero-lede { font-size: 1.08rem; line-height: 1.7; }
            #home .hero-actions { gap: .9rem !important; margin-top: 2rem !important; }
            #home .btn-hero { padding: 1.05rem 1rem; font-size: 1.05rem; }
            #home .track-input { min-height: 3.5rem; font-size: 1rem; }
            #home .hero-note { font-size: .925rem; margin-top: 1.4rem; }
        }
        /* Short phones (e.g. iPhone SE): a tighter hero */
        @media (max-width: 575.98px) and (max-height: 700px) {
            #home .hero-inner { padding-top: 5.25rem; }
            #home .hero-place { margin-bottom: .9rem; }
            #home .hero-title { font-size: 2.1rem; margin-bottom: .9rem; }
            #home .hero-lede { font-size: 1rem; line-height: 1.6; }
            #home .hero-actions { margin-top: 1.4rem !important; gap: .7rem !important; }
            #home .btn-hero { padding: .9rem 1rem; }
            #home .track-input { min-height: 3.2rem; }
        }

        .amap-hint { margin: -.4rem 0 0; font-size: .8rem; color: var(--txt-dim); text-align: center; }

        /* ---- Language switch (navbar) ---- */
        .lang-switch .dropdown-toggle { display: inline-flex; align-items: center; gap: .35rem; height: 40px; padding: 0 .7rem; border-radius: 999px;
            border: 1.5px solid rgba(255,255,255,.35); background: transparent; color: #fff; font-weight: 600; font-size: .85rem; }
        .lang-switch .dropdown-toggle::after { display: none; }
        .lang-switch .dropdown-toggle:hover { background: rgba(255,255,255,.1); }
        #navbar.navbar-solid .lang-switch .dropdown-toggle { border-color: rgba(0,184,220,.5); color: var(--blue-soft); }
        .lang-switch .dropdown-menu { min-width: 11rem; padding: .35rem; border-radius: .9rem; background: var(--ink-3); border: 1px solid var(--line);
            box-shadow: 0 16px 40px rgba(1,11,13,.45); }
        .lang-switch .dropdown-item { border-radius: .6rem; color: var(--txt); font-weight: 600; font-size: .9rem; padding: .5rem .7rem;
            display: flex; justify-content: space-between; align-items: center; gap: .75rem; }
        .lang-switch .dropdown-item small { color: var(--txt-dim); font-weight: 500; }
        .lang-switch .dropdown-item:hover, .lang-switch .dropdown-item:focus { background: rgba(34,200,208,.12); color: var(--txt); }
        .lang-switch .dropdown-item.active { background: var(--blue); color: #fff; }
        .lang-switch .dropdown-item.active small { color: rgba(255,255,255,.75); }
        [data-theme="sky"] .lang-switch .dropdown-toggle { border-color: rgba(17,46,46,.35); color: #112E2E; }
        [data-theme="sky"] .lang-switch .dropdown-menu { background: #F0F6F5; }
        @media (max-width: 991.98px) {
            #navbar .nav-actions > .lang-switch { order: 5; grid-column: 1 / -1; }
            #navbar .nav-actions > .lang-switch .dropdown-toggle { width: 100%; justify-content: space-between; height: 48px; border-radius: .9rem;
                padding: 0 var(--space-3); font-size: var(--fs-small); font-weight: 600; }
            #navbar .nav-actions > .lang-switch .lang-label { order: 1; }
            #navbar .nav-actions > .lang-switch .ti-language { order: 2; font-size: 1.15rem; }
            #navbar .nav-actions > .lang-switch .dropdown-menu { width: 100%; }
        }

        /* ---- About: "What Tugon is for" + "How to get an account" side by side ---- */
        .about-cols > [class*="col-"] { display: flex; flex-direction: column; }
        .about-lead { color: var(--txt-dim); margin-bottom: .9rem; line-height: 1.7; }
        .about-cols .reg-steps { margin-top: .25rem; }
        .about-uses .step-num { background: rgba(46,204,113,.15); color: var(--green); font-size: 1rem; }
        .about-media { margin-top: auto; padding-top: 1.75rem; }
        .about-media .ratio { border: 1px solid var(--line); background: var(--ink-3); }
        .about-caption { margin: .6rem 0 0; font-size: .85rem; color: var(--txt-dim); min-height: 1.4em; }
        .about-caption a { color: var(--txt-dim); text-decoration: none; }
        .about-caption a:hover { color: var(--accent); }

        /* ---- About: intro with photo slideshow ---- */
        .about-block { margin-top: 5rem; }
        .about-facts { display: flex; flex-wrap: wrap; gap: 2rem; margin: 1.5rem 0 0; padding-top: 1.25rem; border-top: 1px solid var(--line); }
        .about-facts dt { font-size: .8125rem; font-weight: 600; color: var(--txt-dim); text-transform: uppercase; letter-spacing: .04em; }
        .about-facts dd { margin: .15rem 0 0; font-size: 1.6rem; font-weight: 800; color: var(--accent); }

        .about-photo-card { position: relative; border-radius: 1.1rem; overflow: hidden; border: 1px solid var(--line);
            transform: rotate(1.5deg); transition: transform .4s ease; box-shadow: 0 16px 40px rgba(0,0,0,.35); }
        .about-photo-card:hover { transform: rotate(0) scale(1.01); }
        .about-photo-card { aspect-ratio: 16 / 11; background: var(--ink-3); }
        .about-slide { position: absolute; inset: 0; margin: 0; opacity: 0; transition: opacity .9s ease; }
        .about-slide.is-active { opacity: 1; }
        .about-slide img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .about-slide figcaption { position: absolute; inset: auto 0 0 0; padding: 2.5rem 1rem 2rem; font-size: .82rem; color: #fff;
            background: linear-gradient(transparent, rgba(3,13,15,.85)); }
        .about-dots { position: absolute; left: 1rem; bottom: .8rem; display: flex; gap: .35rem; z-index: 1; }
        .about-dots button { width: .5rem; height: .5rem; padding: 0; border: 0; border-radius: 999px; background: rgba(255,255,255,.45); transition: width .3s, background .3s; }
        .about-dots button.is-active { width: 1.4rem; background: #fff; }

        [data-theme="sky"] .about-photo-card { box-shadow: 0 16px 36px rgba(0,92,94,.16); }
        @media (max-width: 991.98px) {
            .about-block { margin-top: 3.5rem; }
            .about-photo-card { transform: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            .about-photo-card, .about-slide { transition: none; }
        }

        /* ---- About: "How to get an account" as three animated scene cards ---- */
        .hs-track { display: none; }
        @media (min-width: 768px) {
            .hs-track { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; justify-items: center;
                position: relative; margin: 2rem 0 1.1rem; }
        }
        .hs-track-line { position: absolute; top: 50%; height: 2px; margin-top: -1px; border-radius: 2px; background: var(--line);
            left: calc((100% - 2.5rem) / 6); right: calc((100% - 2.5rem) / 6); }
        .hs-track-line i { position: absolute; left: 0; top: 0; bottom: 0; width: var(--hs-progress, 0%); border-radius: inherit;
            background: linear-gradient(90deg, var(--accent), var(--green)); transition: width .9s cubic-bezier(.22,.68,0,1); }
        .hs-track-line b { position: absolute; top: 50%; left: var(--hs-progress, 0%); width: 10px; height: 10px; border-radius: 50%;
            transform: translate(-50%, -50%); background: #fff; transition: left .9s cubic-bezier(.22,.68,0,1);
            box-shadow: 0 0 6px 2px var(--accent), 0 0 18px 6px color-mix(in srgb, var(--accent) 50%, transparent); }
        .hs-track.is-done .hs-track-line i { width: 100%; }
        .hs-track.is-done .hs-track-line b { display: none; }
        .hs-node { position: relative; z-index: 1; width: 2.75rem; height: 2.75rem; border-radius: 50%; display: grid; place-items: center;
            font-size: 1.25rem; background: var(--ink); color: var(--txt-dim); border: 1.5px solid var(--line);
            transition: background-color .4s ease, color .4s ease, border-color .4s ease, box-shadow .4s ease; }
        .hs-node.is-lit { background: var(--accent); border-color: var(--accent); color: var(--ink);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 18%, transparent), 0 0 20px color-mix(in srgb, var(--accent) 45%, transparent); }
        .hs-node.is-current::after { content: ""; position: absolute; inset: -4px; border-radius: 50%; border: 2px solid var(--accent);
            animation: hsPulse 1.6s ease-out infinite; }

        .hs-steps { display: grid; grid-template-columns: 1fr; gap: 1.25rem; margin: 1.5rem 0 0; }
        @media (min-width: 768px) { .hs-steps { grid-template-columns: repeat(3, 1fr); margin-top: 0; } }
        .hs-card { position: relative; overflow: hidden; padding: 1rem 1rem 1.25rem; border-radius: 1.1rem; border: 1px solid var(--line);
            background: color-mix(in srgb, var(--txt) 3%, transparent); outline: none;
            transition: transform .45s cubic-bezier(.22,.68,0,1), border-color .4s ease, box-shadow .4s ease; }
        .hs-card::after { content: ""; position: absolute; left: 0; bottom: 0; height: 3px; width: 0;
            background: linear-gradient(90deg, var(--accent), var(--green)); }
        .hs-card-head { display: flex; align-items: center; gap: .6rem; margin: .95rem 0 .35rem; }
        .hs-card-head strong { color: var(--txt); font-size: 1.02rem; }
        .hs-card-head .step-num { transition: background-color .4s ease; }
        .hs-card p { margin: 0; font-size: .9rem; line-height: 1.55; color: var(--txt-dim); }

        .hs-scene { position: relative; height: 9.5rem; overflow: hidden; border-radius: .8rem; border: 1px solid var(--line);
            background: radial-gradient(120% 90% at 50% 0%, color-mix(in srgb, var(--accent) 14%, transparent), transparent 70%),
                        color-mix(in srgb, var(--txt) 4%, transparent);
            transition: opacity .4s ease, filter .4s ease; }

        /* Scene 1: the form fills itself in */
        .hs-form { position: absolute; left: 50%; top: 50%; width: 64%; transform: translate(-50%, -50%); display: grid; gap: .4rem;
            padding: .55rem .6rem .6rem; border-radius: .6rem; background: var(--ink-3); border: 1px solid var(--line);
            box-shadow: 0 8px 20px rgba(0,0,0,.25); }
        .hs-form-head { display: flex; gap: .25rem; }
        .hs-form-head i { width: .35rem; height: .35rem; border-radius: 50%; background: color-mix(in srgb, var(--txt) 25%, transparent); }
        .hs-field { height: .6rem; border-radius: .3rem; overflow: hidden; background: color-mix(in srgb, var(--txt) 8%, transparent); }
        .hs-field b { display: block; height: 100%; width: var(--w); border-radius: inherit; background: color-mix(in srgb, var(--accent) 70%, transparent); }
        .hs-form-row { display: flex; justify-content: space-between; align-items: center; margin-top: .15rem; }
        .hs-id { width: 1.9rem; height: 1.35rem; border-radius: .3rem; display: grid; place-items: center; font-size: 1rem;
            color: var(--green); background: color-mix(in srgb, var(--green) 22%, transparent); }
        .hs-btn { font-size: .6rem; font-weight: 700; padding: .25rem .55rem; border-radius: 999px; background: var(--accent); color: var(--ink); }
        .hs-cursor { position: absolute; right: 23%; bottom: 14%; font-size: 1.35rem; color: #fff; filter: drop-shadow(0 2px 4px rgba(0,0,0,.5)); }

        /* Scene 2: an official checks the details, then stamps it */
        .hs-doc { position: absolute; left: 50%; top: 50%; width: 44%; height: 80%; transform: translate(-50%, -50%) rotate(-3deg);
            display: flex; flex-direction: column; gap: .32rem; padding: .55rem .6rem; border-radius: .45rem;
            background: #F3F7F7; box-shadow: 0 10px 22px rgba(0,0,0,.3); }
        .hs-doc-avatar { width: 1.3rem; height: 1.3rem; border-radius: 50%; display: grid; place-items: center; font-size: .8rem;
            background: #DAE7E8; color: #547277; margin-bottom: .1rem; }
        .hs-doc-line { height: .32rem; width: var(--w); border-radius: .2rem; background: #D3DEE0; }
        .hs-stamp { position: absolute; right: -.6rem; bottom: -.5rem; width: 2.6rem; height: 2.6rem; border-radius: 50%;
            display: grid; place-items: center; font-size: 1.4rem; color: #1F8A57; border: 2.5px solid #1F8A57;
            background: rgba(243,247,247,.9); transform: rotate(-14deg); }
        .hs-stamp::after { content: ""; position: absolute; inset: -3px; border-radius: 50%; border: 2px solid #1F8A57; opacity: 0; }
        .hs-lens { position: absolute; left: 32%; top: 20%; font-size: 1.7rem; color: var(--accent); opacity: 0;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,.45)); }

        /* Scene 3: the approval email arrives and the account unlocks */
        .hs-phone { position: absolute; left: 50%; top: 50%; width: 5.2rem; height: 8rem; transform: translate(-50%, -38%); overflow: hidden;
            border-radius: 1rem; border: 2px solid color-mix(in srgb, var(--txt) 22%, transparent); background: var(--ink-3);
            box-shadow: 0 10px 24px rgba(0,0,0,.3); }
        .hs-notif { position: absolute; left: .35rem; right: .35rem; top: .6rem; display: flex; align-items: center; gap: .3rem;
            padding: .3rem .35rem; border-radius: .45rem; font-size: .85rem; color: var(--accent);
            background: color-mix(in srgb, var(--accent) 22%, transparent); }
        .hs-notif span { flex: 1; height: .28rem; border-radius: .2rem; background: color-mix(in srgb, var(--accent) 50%, transparent); }
        .hs-lock { position: absolute; left: 50%; top: 55%; width: 2.4rem; height: 2.4rem; transform: translate(-50%, -50%);
            display: grid; place-items: center; border-radius: 50%; font-size: 1.3rem; color: var(--green);
            background: color-mix(in srgb, var(--green) 18%, transparent); }
        .hs-lock i { grid-area: 1 / 1; }
        .hs-lock .ti-lock { opacity: 0; }
        .hs-envelope { position: absolute; left: 50%; top: 26%; font-size: 1.6rem; color: var(--accent); opacity: 0;
            transform: translate(-50%, -50%); filter: drop-shadow(0 0 8px color-mix(in srgb, var(--accent) 60%, transparent)); }
        .hs-burst { position: absolute; left: 50%; top: 64%; }
        .hs-burst i { position: absolute; width: .4rem; height: .4rem; border-radius: 2px; opacity: 0; background: var(--accent); }
        .hs-burst i:nth-child(1) { --x: -2.2rem; --y: -1.6rem; }
        .hs-burst i:nth-child(2) { --x: 2.2rem;  --y: -1.7rem; background: var(--green); }
        .hs-burst i:nth-child(3) { --x: -2.9rem; --y: .2rem;   background: #FFD166; }
        .hs-burst i:nth-child(4) { --x: 2.9rem;  --y: .3rem; }
        .hs-burst i:nth-child(5) { --x: -1rem;   --y: -2.5rem; background: #FFD166; }
        .hs-burst i:nth-child(6) { --x: 1.2rem;  --y: -2.6rem; background: var(--green); }

        /* Animated mode (set by JS): the active card plays its scene, the others rest */
        .hs-steps.is-animated .hs-card:not(.is-active) .hs-scene { opacity: .55; filter: saturate(.6); }
        .hs-steps.is-animated .hs-card.is-active { transform: translateY(-4px); border-color: color-mix(in srgb, var(--accent) 45%, transparent);
            box-shadow: 0 14px 34px rgba(0,0,0,.25), 0 0 0 1px color-mix(in srgb, var(--accent) 20%, transparent); }
        .hs-steps.is-animated .hs-card.is-done .step-num { background: var(--green); }
        .hs-steps.is-animated .hs-card.is-active::after { animation: hsTimer 4.2s linear forwards; }
        .hs-steps.is-animated .hs-card.is-active:hover::after { animation: none; width: 100%; }

        .is-animated .is-active .hs-field:nth-child(2) b { animation: hsType .7s steps(10, end) .2s both; }
        .is-animated .is-active .hs-field:nth-child(3) b { animation: hsType .6s steps(8, end) .95s both; }
        .is-animated .is-active .hs-id { animation: hsSlideIn .5s cubic-bezier(.22,.68,0,1.3) 1.55s both; }
        .is-animated .is-active .hs-cursor { animation: hsCursor 2.6s ease-in-out .1s both; }
        .is-animated .is-active .hs-btn { animation: hsPress .4s ease 2.3s both; }

        .is-animated .is-active .hs-doc-line { animation: hsType .35s ease-out both; }
        .is-animated .is-active .hs-doc-line:nth-child(3) { animation-delay: .1s; }
        .is-animated .is-active .hs-doc-line:nth-child(4) { animation-delay: .2s; }
        .is-animated .is-active .hs-doc-line:nth-child(5) { animation-delay: .3s; }
        .is-animated .is-active .hs-lens { animation: hsScan 1.8s ease-in-out .35s both; }
        .is-animated .is-active .hs-stamp { animation: hsStamp .45s cubic-bezier(.3,.7,.4,1.4) 2.15s both; }
        .is-animated .is-active .hs-stamp::after { animation: hsRing .7s ease-out 2.45s both; }
        .is-animated .is-active .hs-doc { animation: hsThud .3s ease 2.45s both; }

        .is-animated .is-active .hs-envelope { animation: hsFly 1.1s cubic-bezier(.5,0,.3,1) .2s both; }
        .is-animated .is-active .hs-notif { animation: hsDrop .45s cubic-bezier(.22,.68,0,1.3) 1.2s both; }
        .is-animated .is-active .hs-lock .ti-lock { animation: hsLockOut 2.1s ease both; }
        .is-animated .is-active .hs-lock .ti-lock-open { animation: hsLockIn 2.5s ease both; }
        .is-animated .is-active .hs-lock { animation: hsLockGlow .8s ease-out 2s both; }
        .is-animated .is-active .hs-burst i { animation: hsBurst .8s cubic-bezier(.2,.7,.3,1) 2.05s both; }

        @keyframes hsTimer { from { width: 0; } to { width: 100%; } }
        @keyframes hsPulse { from { opacity: .8; transform: scale(1); } to { opacity: 0; transform: scale(1.6); } }
        @keyframes hsType { from { width: 0; } }
        @keyframes hsSlideIn { from { opacity: 0; transform: translateX(-.75rem); } }
        @keyframes hsCursor {
            0%   { opacity: 0; transform: translate(3.5rem, 2.5rem); }
            15%  { opacity: 1; }
            80%  { transform: translate(0, 0); }
            88%  { transform: scale(.8); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes hsPress {
            0%, 100% { transform: none; box-shadow: none; }
            40% { transform: scale(.88); box-shadow: 0 0 0 6px color-mix(in srgb, var(--accent) 30%, transparent); }
        }
        @keyframes hsScan {
            0%   { opacity: 0; transform: translate(0, 0); }
            12%  { opacity: 1; }
            32%  { transform: translate(3.4rem, 0); }
            55%  { transform: translate(0, 1.1rem); }
            78%  { transform: translate(3rem, 2rem); }
            90%  { opacity: 1; }
            100% { opacity: 0; transform: translate(2rem, 2.6rem); }
        }
        @keyframes hsStamp {
            0%   { opacity: 0; transform: scale(2.6) rotate(-35deg); }
            70%  { opacity: 1; transform: scale(.9) rotate(-14deg); }
            100% { opacity: 1; transform: scale(1) rotate(-14deg); }
        }
        @keyframes hsRing { 0% { opacity: .8; transform: scale(1); } 100% { opacity: 0; transform: scale(1.9); } }
        @keyframes hsThud {
            0%, 100% { transform: translate(-50%, -50%) rotate(-3deg); }
            40% { transform: translate(-50%, -47%) rotate(-3deg) scale(.97); }
        }
        @keyframes hsFly {
            0%   { opacity: 0; left: 6%;  top: 80%; transform: translate(-50%, -50%) rotate(-25deg) scale(.9); }
            15%  { opacity: 1; }
            60%  { left: 30%; top: 20%; transform: translate(-50%, -50%) rotate(-8deg) scale(1); }
            100% { opacity: 0; left: 50%; top: 26%; transform: translate(-50%, -50%) scale(.4); }
        }
        @keyframes hsDrop { from { opacity: 0; transform: translateY(-160%); } }
        @keyframes hsLockOut { 0%, 85% { opacity: 1; transform: none; } 100% { opacity: 0; transform: scale(.6); } }
        @keyframes hsLockIn {
            0%, 76% { opacity: 0; transform: scale(.5); }
            88%     { opacity: 1; transform: scale(1.25); }
            100%    { opacity: 1; transform: scale(1); }
        }
        @keyframes hsLockGlow {
            0%   { box-shadow: 0 0 0 0 color-mix(in srgb, var(--green) 55%, transparent); }
            100% { box-shadow: 0 0 0 14px transparent; }
        }
        @keyframes hsBurst {
            0%   { opacity: 1; transform: translate(-50%, -50%) scale(.4); }
            100% { opacity: 0; transform: translate(calc(-50% + var(--x)), calc(-50% + var(--y))) rotate(160deg) scale(1); }
        }
        @media (prefers-reduced-motion: reduce) {
            .hs-node.is-current::after { animation: none; }
        }

        /* ---- Register CTA: text + buttons on the left, 3 steps on the right ---- */
        .cta-split { display: grid; grid-template-columns: 1.25fr 1fr; gap: 2.5rem; align-items: center;
            padding: 3rem 3.25rem; border-top: 1px solid var(--line) !important; }
        .cta-split h2 { font-size: clamp(1.75rem, 3vw, 2.25rem); }
        .cta-split .cta-main p { color: var(--txt-dim); max-width: 34rem; }
        .cta-ghost { color: var(--txt); border: 1px solid var(--line); background: transparent; }
        .cta-ghost:hover { color: var(--accent); border-color: var(--accent); }
        .cta-steps { display: grid; gap: .75rem; }
        .cta-steps li { display: flex; gap: .9rem; align-items: flex-start; padding: 1rem 1.1rem;
            border: 1px solid var(--line); border-radius: 1rem; background: var(--ink-2); }
        .cta-steps strong { display: block; color: #fff; font-size: .95rem; }
        .cta-steps small { display: block; color: var(--txt-dim); font-size: .825rem; line-height: 1.45; margin-top: .15rem; }
        .cta-step-num { flex: none; width: 2rem; height: 2rem; border-radius: 50%; display: grid; place-items: center;
            font-weight: 800; font-size: .9rem; color: var(--ink); background: var(--accent); }
        @media (max-width: 991.98px) {
            .cta-split { grid-template-columns: 1fr; gap: 2rem; padding: 2.5rem 1.5rem !important; }
        }

        /* Register CTA decoration: faint map contour lines (rule below) and feature chips */
        .cta-split { position: relative; }
        .cta-split::after { content: ""; position: absolute; inset: 0; pointer-events: none; }
        .cta-main, .cta-steps { position: relative; z-index: 1; }
        .cta-perks li { display: inline-flex; align-items: center; gap: .4rem; padding: .35rem .8rem; border-radius: 999px;
            border: 1px solid var(--line); background: var(--ink-2); font-size: .8rem; font-weight: 600; color: var(--txt); }

        /* Contour lines, like a topographic map of the barangay: solid surfaces instead of glassy dots and glows */
        .cta-split::after, .bt-report::before {
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300' preserveAspectRatio='xMidYMid slice' fill='none' stroke='white' stroke-width='1.2' vector-effect='non-scaling-stroke'%3E%3Cpath d='M300 40c40 0 70 30 64 62s-44 48-80 40-52-36-44-64 24-38 60-38z'/%3E%3Cpath d='M300 14c58 0 98 40 90 86s-62 72-112 60-78-50-66-92 34-54 88-54z'/%3E%3Cpath d='M296-12c76 0 128 52 118 112s-82 96-146 80-104-66-88-120 40-72 116-72z'/%3E%3Cpath d='M290-40c96 0 160 66 146 140s-104 122-182 100-130-84-110-150 50-90 146-90z'/%3E%3Cpath d='M60 250c30-6 56 10 54 30s-30 32-56 26-38-24-30-38 12-14 32-18z'/%3E%3Cpath d='M56 222c46-8 86 16 82 50s-48 54-90 44-60-40-48-64 20-24 56-30z'/%3E%3Cpath d='M50 190c62-10 116 22 110 70s-66 76-122 62-82-56-64-90 26-34 76-42z'/%3E%3C/svg%3E") center / cover no-repeat;
            opacity: .07; -webkit-mask-image: none; mask-image: none; }
        .bt-report::before { opacity: .12; }
        .cta-perks i { color: var(--accent); font-size: 1rem; }

        /* Register CTA steps: a light wraps each card, then runs down to the next step */
        .cta-steps li { position: relative; transition: border-color .5s ease, background-color .5s ease; }
        .cta-step-text { flex: 1; min-width: 0; }
        .cta-step-num { position: relative; z-index: 3; transition: background-color .4s ease, color .4s ease, box-shadow .4s ease; }
        .cta-step-icon { flex: none; align-self: center; font-size: 1.4rem; color: var(--accent); opacity: .75;
            transition: color .4s ease, opacity .4s ease, transform .4s ease; }

        /* Light that traces the card outline at an even speed (SVG added by JS) */
        .cta-step-trace { position: absolute; inset: -.5px; width: calc(100% + 1px); height: calc(100% + 1px);
            overflow: visible; pointer-events: none; z-index: 2; }
        .cta-step-trace rect { fill: none; stroke: var(--accent); stroke-width: 2; stroke-linecap: round;
            stroke-dasharray: 16 84; stroke-dashoffset: 0; opacity: 0;
            filter: drop-shadow(0 0 3px var(--accent)) drop-shadow(0 0 8px color-mix(in srgb, var(--accent) 60%, transparent)); }

        /* Connector from this step's number to the next one */
        .cta-step-link { position: absolute; z-index: 2; left: calc(2.1rem - 1px); top: 3rem; width: 2px;
            height: calc(100% - 1.25rem + 2px); background: var(--line); border-radius: 2px; }
        .cta-step-link i { position: absolute; inset: 0; border-radius: inherit; transform-origin: top;
            background: linear-gradient(var(--accent), color-mix(in srgb, var(--accent) 55%, var(--green))); }
        .cta-step-link::after {
            content: ""; position: absolute; left: 50%; top: 0; width: 8px; height: 8px; margin: -4px 0 0 -4px; border-radius: 50%;
            background: #fff; opacity: 0;
            box-shadow: 0 0 6px 2px var(--accent), 0 0 18px 6px color-mix(in srgb, var(--accent) 55%, transparent);
        }

        /* Animated mode (set by JS): steps start dim and light up in turn */
        .cta-steps.is-animated li:not(.is-lit) .cta-step-num { background: transparent; color: var(--txt-dim); box-shadow: inset 0 0 0 1.5px var(--line); }
        .cta-steps.is-animated li:not(.is-lit) .cta-step-icon { color: var(--txt-dim); opacity: .35; }
        .cta-steps.is-animated li.is-lit { border-color: color-mix(in srgb, var(--accent) 38%, transparent);
            background-color: color-mix(in srgb, var(--accent) 7%, transparent); }
        .cta-steps.is-animated li.is-lit .cta-step-num {
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 18%, transparent), 0 0 22px color-mix(in srgb, var(--accent) 55%, transparent); }
        .cta-steps.is-animated li.is-lit .cta-step-icon { transform: scale(1.08); }
        .cta-steps.is-animated li.is-active .cta-step-trace rect { animation: ctaTrace 1.8s linear forwards; }
        .cta-steps.is-animated li.is-active .cta-step-num { animation: ctaPop .3s cubic-bezier(.2,.8,.2,1); }
        .cta-steps.is-animated .cta-step-link i { transform: scaleY(0); transition: transform .3s ease; }
        .cta-steps.is-animated li.is-flowing .cta-step-link i { transform: scaleY(1); transition: transform 1s linear; }
        .cta-steps.is-animated li.is-flowing .cta-step-link::after { animation: ctaSpark 1s linear forwards; }

        @keyframes ctaTrace {
            0%   { stroke-dashoffset: 0;    opacity: 0; }
            8%   { opacity: 1; }
            88%  { opacity: 1; }
            100% { stroke-dashoffset: -100; opacity: 0; }
        }
        @keyframes ctaPop { 0% { transform: scale(.94); } 60% { transform: scale(1.04); } 100% { transform: scale(1); } }
        @keyframes ctaSpark {
            0%   { top: 0;    opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .cta-step-trace rect, .cta-step-link::after { animation: none !important; }
        }

        /* ===================== PHONES: keep scrolling smooth =====================
           Frosted glass (backdrop-filter) is redrawn on every scroll frame, which stutters on
           budget Android phones. On phones and touch screens it is replaced by a solid color. */
        @media (max-width: 991.98px), (hover: none) {
            #navbar.navbar-solid, #navbar.menu-open, .mosaic-tile .news-tag, .story-badge, .amap-switch, .amap-recenter {
                backdrop-filter: none; -webkit-backdrop-filter: none; }
            #navbar.navbar-solid { background: rgb(3,15,18); box-shadow: 0 4px 12px rgba(0,0,0,.35); }
            [data-theme="sky"] #navbar.navbar-solid { background: rgb(198,218,213); }
        }
        /* Sections below the first screen are only drawn when scrolled near (Home, About, Services) */
        main > section.section-py, main > .pulse-wrap { content-visibility: auto; contain-intrinsic-size: auto 900px; }
</style>
