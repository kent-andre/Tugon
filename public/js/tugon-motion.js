/*
 * Tugon motion: small animations on top of the landing and Check Status pages.
 * Load with: <script type="module" src="{{ asset('js/tugon-motion.js') }}"></script>
 *
 * Everything here is an extra. The pages already work without it, so if the CDN
 * is unreachable nothing breaks; elements just change state without animating.
 * Motion handles UI feedback (press, springs, count-up, crossfade);
 * Anime.js handles the looping pulse and staggered sequences.
 */
import { animate, press, inView } from 'https://cdn.jsdelivr.net/npm/motion@12.23.12/+esm';
import { animate as anime, stagger } from 'https://cdn.jsdelivr.net/npm/animejs@4.0.2/+esm';

/** True when the OS or the resident's Settings toggle asks for less motion. */
function reduced() {
    let r = window.matchMedia('(prefers-reduced-motion: reduce)').matches
        || document.documentElement.classList.contains('reduce-motion');
    try { r = r || localStorage.getItem('pabarang.reduceMotion') === '1'; } catch (e) {}
    return r;
}

const tugonMotion = {
    /** Buttons shrink slightly while held, so a tap on a slow phone still feels registered. */
    pressFeedback(selector) {
        press(selector, (el) => {
            if (reduced()) { return; }
            animate(el, { scale: 0.97 }, { duration: 0.1 });
            return () => animate(el, { scale: 1 }, { type: 'spring', stiffness: 600, damping: 30 });
        });
    },

    /** A short settle when something becomes selected. */
    pop(el) {
        if (!el || reduced()) { return; }
        animate(el, { scale: [0.96, 1] }, { type: 'spring', bounce: 0.3, visualDuration: 0.25 });
    },

    /** The "Concern submitted" card rises in. */
    revealCard(el) {
        if (!el || reduced()) { return; }
        animate(el, { opacity: [0, 1], y: [12, 0], scale: [0.97, 1] }, { type: 'spring', bounce: 0.2, visualDuration: 0.4 });
    },

    /** The tracking code appears one character at a time. textContent stays the same code. */
    typeIn(el) {
        if (!el) { return; }
        const text = el.textContent;
        el.setAttribute('aria-label', text);
        el.innerHTML = '';
        [...text].forEach((ch) => {
            const span = document.createElement('span');
            span.textContent = ch;
            span.style.display = 'inline-block';
            span.setAttribute('aria-hidden', 'true');
            el.appendChild(span);
        });
        if (reduced()) { return; }
        anime(el.children, { opacity: [0, 1], translateY: [6, 0], delay: stagger(35, { start: 180 }), duration: 260, ease: 'out(3)' });
    },

    /** Copy icon turns into a check. */
    swapIcon(icon) {
        if (!icon || reduced()) { return; }
        animate(icon, { opacity: [0, 1], scale: [0.5, 1], filter: ['blur(3px)', 'blur(0px)'] }, { duration: 0.2 });
    },

    /** Transparency totals count up the first time they scroll into view. */
    countUp(selector) {
        inView(selector, (list) => {
            if (reduced()) { return; }
            list.querySelectorAll('dd[data-count]').forEach((dd) => {
                const end = Number(dd.dataset.count);
                const suffix = dd.dataset.suffix ?? '';
                animate(0, end, {
                    duration: 0.8,
                    ease: [0.22, 0.68, 0, 1],
                    onUpdate: (v) => { dd.textContent = Math.round(v).toLocaleString() + suffix; },
                });
            });
        }, { amount: 0.4 });
    },

    /** Emergency team dot pulses only while the team is responding; status text crossfades on change. */
    teamStatus() {
        const pulses = new Map();
        const sync = (dot) => {
            let ring = dot.querySelector('.team-ring');
            if (!ring) {
                ring = document.createElement('span');
                ring.className = 'team-ring';
                dot.appendChild(ring);
            }
            pulses.get(dot)?.pause();
            pulses.delete(dot);
            ring.style.opacity = '0';
            if (dot.dataset.status === 'responding' && !reduced()) {
                pulses.set(dot, anime(ring, { scale: [1, 2.6], opacity: [0.55, 0], duration: 1400, ease: 'out(3)', loop: true }));
            }
        };
        document.querySelectorAll('[data-team-dot]').forEach((dot) => {
            sync(dot);
            new MutationObserver(() => sync(dot)).observe(dot, { attributes: true, attributeFilter: ['data-status'] });
        });
        document.querySelectorAll('[data-team-text]').forEach((text) => {
            new MutationObserver(() => {
                if (!reduced()) { animate(text, { opacity: [0, 1], y: [4, 0] }, { duration: 0.22 }); }
            }).observe(text, { childList: true, characterData: true, subtree: true });
        });
    },

    /** Check Status: the line fills up to the current step, then each reached dot pops in turn. */
    drawSteps(stepsEl) {
        if (!stepsEl || reduced()) { return; }
        const reached = [...stepsEl.querySelectorAll('.step.done, .step.current')];
        reached.forEach((li) => li.style.setProperty('--fill', '0'));
        anime(reached, { '--fill': [0, 1], delay: stagger(220), duration: 320, ease: 'inOut(2)' });
        anime(reached.map((li) => li.querySelector('.step-dot')), {
            scale: [0.6, 1], delay: stagger(220, { start: 120 }), duration: 260, ease: 'outBack(1.6)',
        });
    },
};

window.tugonMotion = tugonMotion;

// Page-level wiring. Each block only runs where its elements exist.
if (document.querySelector('.category-pill')) {
    tugonMotion.pressFeedback('.btn-pill');
    document.querySelectorAll('.category-pill .btn-check').forEach((input) => {
        input.addEventListener('change', () => tugonMotion.pop(input.nextElementSibling));
    });
}
if (document.querySelector('.tp-stats dd[data-count]')) { tugonMotion.countUp('.tp-stats'); }
if (document.querySelector('[data-team-dot]')) { tugonMotion.teamStatus(); }
