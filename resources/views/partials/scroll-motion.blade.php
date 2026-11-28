{{-- Scroll motion for public pages (Home, About): a scroll progress bar, hero parallax and a
     different entrance per section as it scrolls into view. Include once per page.
     Sections are picked by their existing classes (see the list in the script); missing ones are skipped.
     Keyframes use translate/scale/rotate with "backwards" fill, so hover effects keep working afterwards. --}}
@push('styles')
<style>
    @property --p { syntax: '<number>'; inherits: false; initial-value: 0; }

    .lp-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 2000; pointer-events: none;
        transform-origin: left; transform: scaleX(var(--lp-scroll, 0)); background: linear-gradient(90deg, var(--accent), var(--green)); }
    .lp-w { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .1em; margin-bottom: -.1em; }
    .lp-w > span { display: inline-block; }

    /* Durations 300-400ms, one easing, transform and opacity only (Design rules in CLAUDE.md) */
    .lp-head, .lp-single, .lp-rise, .lp-flip, .lp-bento, .lp-stories, .lp-news, .lp-cta,
    .lp-photo, .lp-captain, .lp-org, .lp-amap { --lp-ease: var(--ease, cubic-bezier(.2,.8,.2,1)); }

    @media (prefers-reduced-motion: no-preference) {
        /* Headings and intro blocks: eyebrow slides in, title rises word by word, then the rest */
        .lp-head:not(.lp-in) > .eyebrow, .lp-head:not(.lp-in) > p, .lp-head:not(.lp-in) > dl > div,
        .lp-head:not(.lp-in) > .cta-perks li, .lp-head:not(.lp-in) > .d-flex,
        .lp-head:not(.lp-in) > .hs-track, .lp-head:not(.lp-in) > .hs-steps > li { opacity: 0; }
        .lp-head:not(.lp-in) .lp-w > span { translate: 0 110%; }
        .lp-head.lp-in > .eyebrow { animation: lpLeft .3s var(--lp-ease) backwards; }
        .lp-head.lp-in .lp-w > span { animation: lpWord .4s var(--lp-ease) backwards; animation-delay: calc(.05s + var(--w) * 35ms); }
        .lp-head.lp-in > p { animation: lpUp .4s var(--lp-ease) backwards; animation-delay: calc(.15s + var(--wc, 4) * 35ms + var(--i, 0) * 60ms); }
        .lp-head.lp-in > dl > div { animation: lpPop .3s var(--lp-ease) backwards; animation-delay: calc(.35s + var(--i) * 60ms); }
        .lp-head.lp-in > .cta-perks li { animation: lpPop .3s var(--lp-ease) backwards; animation-delay: calc(.35s + var(--i) * 50ms); }
        .lp-head.lp-in > .d-flex { animation: lpUp .4s var(--lp-ease) .45s backwards; }
        .lp-head.lp-in > .hs-track { animation: lpUp .4s var(--lp-ease) .3s backwards; }
        .lp-head > .hs-steps { perspective: 1400px; }
        .lp-head.lp-in > .hs-steps > li { animation: lpFlip .4s var(--lp-ease) backwards; animation-delay: calc(.35s + var(--i) * 80ms); }

        .lp-single:not(.lp-in) { opacity: 0; }
        .lp-single.lp-in { animation: lpUp .4s var(--lp-ease) .2s backwards; }

        /* Children rise one after another (live strip, stats) */
        .lp-rise:not(.lp-in) > * { opacity: 0; }
        .lp-rise.lp-in > * { animation: lpUp .4s var(--lp-ease) backwards; animation-delay: calc(var(--i) * 60ms); }

        /* Children flip up one after another (charts) */
        .lp-flip { perspective: 1400px; }
        .lp-flip:not(.lp-in) > * { opacity: 0; }
        .lp-flip.lp-in > * { animation: lpFlip .4s var(--lp-ease) backwards; animation-delay: calc(var(--i) * 80ms); }

        /* Home bento: tiles flip up, then their insides pop in */
        .lp-bento { perspective: 1400px; }
        .lp-bento:not(.lp-in) > .bt, .lp-bento:not(.lp-in) .bt-cat, .lp-bento:not(.lp-in) .bt-docs-list > span,
        .lp-bento:not(.lp-in) .bt-face { opacity: 0; }
        .lp-bento.lp-in > .bt { animation: lpFlip .4s var(--lp-ease) backwards; animation-delay: calc(var(--i) * 70ms); }
        .lp-bento.lp-in .bt-cat { animation: lpPop .3s var(--lp-ease) backwards; animation-delay: calc(.3s + var(--i) * 40ms); }
        .lp-bento.lp-in .bt-docs-list > span { animation: lpRight .3s var(--lp-ease) backwards; animation-delay: calc(.3s + var(--i) * 50ms); }
        .lp-bento.lp-in .bt-face { animation: lpPop .3s var(--lp-ease) backwards; animation-delay: calc(.35s + var(--i) * 40ms); }

        /* Home stories: cards rise, the badge pops */
        .lp-stories:not(.lp-in) > .story { opacity: 0; }
        .lp-stories.lp-in > .story { animation: lpUp .4s var(--lp-ease) backwards; animation-delay: calc(var(--i) * 80ms); }
        .lp-stories.lp-in .story-badge { animation: lpPop .3s var(--lp-ease) backwards; animation-delay: calc(.35s + var(--i) * 80ms); }

        /* Home news: cards drop in slightly turned, then straighten */
        .lp-news:not(.lp-in) > * { opacity: 0; }
        .lp-news.lp-in > * { animation: lpCard .4s var(--lp-ease) backwards; animation-delay: calc(var(--i) * 80ms); }

        /* Home register CTA: the banner opens out, the steps slide in from the right */
        .lp-cta:not(.lp-in) { opacity: 0; }
        .lp-cta.lp-in { animation: lpCta .4s var(--lp-ease) backwards; }
        .lp-cta:not(.lp-in) .cta-steps > li { opacity: 0; }
        .lp-cta.lp-in .cta-steps > li { animation: lpRight .4s var(--lp-ease) backwards; animation-delay: calc(.2s + var(--i) * 80ms); }

        /* About photo: swings in from the right */
        .lp-photo:not(.lp-in) { opacity: 0; }
        .lp-photo.lp-in { animation: lpPhoto .4s var(--lp-ease) .1s backwards; }

        /* Captain's message: card rises, photo pops, the words slide in */
        .lp-captain:not(.lp-in), .lp-captain:not(.lp-in) .captain-photo, .lp-captain:not(.lp-in) .captain-body > * { opacity: 0; }
        .lp-captain.lp-in { animation: lpUp .4s var(--lp-ease) backwards; }
        .lp-captain.lp-in .captain-photo { animation: lpPop .3s var(--lp-ease) .15s backwards; }
        .lp-captain.lp-in .captain-body > * { animation: lpRight .4s var(--lp-ease) backwards; animation-delay: calc(.2s + var(--i) * 80ms); }

        /* Officials: the captain first, then each group, then its people pop in */
        .lp-org:not(.lp-in) .org-node, .lp-org:not(.lp-in) .org-group { opacity: 0; }
        .lp-org.lp-in .org-node-lead { animation: lpPop .3s var(--lp-ease) backwards; }
        .lp-org.lp-in .org-group { animation: lpUp .4s var(--lp-ease) backwards; animation-delay: calc(.15s + var(--g) * 150ms); }
        .lp-org.lp-in .org-grid > .org-node { animation: lpPop .3s var(--lp-ease) backwards;
            animation-delay: calc(.25s + var(--g) * 150ms + var(--i) * 40ms); }

        /* Map: the list slides in, places follow, the map rises into place */
        .lp-amap:not(.lp-in) .amap-list, .lp-amap:not(.lp-in) .amap-place, .lp-amap:not(.lp-in) .amap-map { opacity: 0; }
        .lp-amap.lp-in .amap-list { animation: lpLeft .4s var(--lp-ease) backwards; }
        .lp-amap.lp-in .amap-place { animation: lpLeft .3s var(--lp-ease) backwards; animation-delay: calc(.15s + var(--i) * 35ms); }
        .lp-amap.lp-in .amap-map { animation: lpMap .4s var(--lp-ease) .1s backwards; }
    }

    @keyframes lpUp    { from { opacity: 0; translate: 0 8px; } }
    @keyframes lpLeft  { from { opacity: 0; translate: -8px 0; } }
    @keyframes lpRight { from { opacity: 0; translate: 8px 0; } }
    @keyframes lpWord  { from { translate: 0 110%; } }
    @keyframes lpPop   { from { opacity: 0; scale: .95; } }
    @keyframes lpFlip  { from { opacity: 0; translate: 0 12px; } }
    @keyframes lpCard  { from { opacity: 0; translate: 0 12px; } }
    @keyframes lpCta   { from { opacity: 0; scale: .99; } }
    @keyframes lpPhoto { from { opacity: 0; translate: 12px 0; } }
    @keyframes lpMap   { from { opacity: 0; translate: 0 12px; } }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        var bar = document.createElement('div');
        bar.className = 'lp-progress';
        bar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(bar);

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        // Parallax writes styles on every scroll frame: desktop only, never on phones or touch screens
        var noParallax = reduceMotion || window.matchMedia('(max-width: 991.98px), (hover: none)').matches;
        var hero = document.querySelector('.hero-bg');
        var heroCopy = hero && hero.querySelector('.hero-copy');
        var board = hero && hero.querySelector('.board');
        var ticking = false;

        // Progress bar, and the hero text/board drifting at different speeds
        function onScroll() {
            ticking = false;
            var y = window.scrollY;
            var max = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.setProperty('--lp-scroll', max > 0 ? Math.min(y / max, 1) : 0);
            if (noParallax || !hero) return;
            var h = hero.offsetHeight;
            if (y > h) return;
            if (heroCopy) {
                heroCopy.style.translate = '0 ' + (y * 0.1).toFixed(1) + 'px';
                heroCopy.style.opacity = (1 - Math.min(y / h, 1) * 0.4).toFixed(3);
            }
            if (board) board.style.translate = '0 ' + (y * 0.05).toFixed(1) + 'px';
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
        }, { passive: true });
        onScroll();

        if (reduceMotion || !('IntersectionObserver' in window) || !document.documentElement.classList.contains('js-reveal')) return;

        function index(nodes) {
            Array.prototype.forEach.call(nodes, function (n, i) { n.style.setProperty('--i', i); });
        }
        function splitWords(h2) {
            var words = h2.textContent.trim().split(/\s+/);
            h2.textContent = '';
            words.forEach(function (word, i) {
                var outer = document.createElement('span');
                var inner = document.createElement('span');
                outer.className = 'lp-w';
                inner.textContent = word;
                inner.style.setProperty('--w', i);
                outer.appendChild(inner);
                h2.appendChild(outer);
                if (i < words.length - 1) h2.appendChild(document.createTextNode(' '));
            });
            return words.length;
        }

        var targets = [];
        function use(el, variant) {
            if (!el || el.classList.contains('lp')) return;
            el.classList.remove('reveal');
            el.classList.add('lp', variant);
            targets.push(el);
        }
        function each(selector, fn) { document.querySelectorAll(selector).forEach(fn); }

        // Headings and intro blocks
        each('.section-head, .cta-main, #about .row > .col-lg-7, .about-block', function (head) {
            var h2 = head.querySelector(':scope > h2');
            if (h2) head.style.setProperty('--wc', splitWords(h2));
            index(head.querySelectorAll(':scope > p'));
            index(head.querySelectorAll(':scope > dl > div'));
            index(head.querySelectorAll(':scope > .cta-perks li'));
            index(head.querySelectorAll(':scope > .hs-steps > li'));
            use(head, 'lp-head');
        });
        each('.stories-head', function (wrap) {
            wrap.classList.remove('reveal');
            use(wrap.querySelector(':scope > .btn'), 'lp-single');
        });

        // Lists whose children rise or flip in turn
        each('.pulse, .tp-stats', function (el) { index(el.children); use(el, 'lp-rise'); });
        each('.tp-charts', function (el) { index(el.children); use(el, 'lp-flip'); });

        // Home
        each('.bento', function (el) {
            index(el.children);
            index(el.querySelectorAll('.bt-cat'));
            index(el.querySelectorAll('.bt-docs-list > span'));
            index(el.querySelectorAll('.bt-face'));
            use(el, 'lp-bento');
        });
        each('.stories', function (el) { index(el.children); use(el, 'lp-stories'); });
        each('.news-grid', function (el) { index(el.children); use(el, 'lp-news'); });
        each('.cta-banner', function (el) { index(el.querySelectorAll('.cta-steps > li')); use(el, 'lp-cta'); });

        // About
        each('.about-photo-card', function (el) { use(el, 'lp-photo'); });
        each('.captain', function (el) { index(el.querySelectorAll('.captain-body > *')); use(el, 'lp-captain'); });
        each('.org', function (el) {
            el.querySelectorAll('.org-group').forEach(function (group, g) {
                group.style.setProperty('--g', g);
                index(group.querySelectorAll('.org-grid > .org-node'));
            });
            use(el, 'lp-org');
        });
        each('.amap', function (el) { index(el.querySelectorAll('.amap-place')); use(el, 'lp-amap'); });

        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('lp-in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
        targets.forEach(function (t) { io.observe(t); });
    })();
</script>
@endpush
