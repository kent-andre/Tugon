/* Tugon guided tour: step-by-step "coach marks" (used by the resident welcome tour on Home).
 *
 *   PbTour.start({
 *     steps: [{ target: '.css-selector' | ['.a', '.b'] | null,   // null = centered card (welcome, finish)
 *               title, text, icon: 'ti-…',                      // icon shows on centered cards only
 *               before: fn, after: fn,                          // e.g. open a menu, close it again
 *               placement: 'right',                             // preferred side on wide screens
 *               actions: [{ label, href, primary }] }],         // optional links on a step (last step)
 *     labels: { next, back, skip, done, step: 'Step {n} of {t}', start },
 *     onEnd: function (reason) {}                               // 'done' or 'skip'
 *   });
 *
 * Each step lights up one thing on the page. A small bubble with an arrow points at it and a hand
 * marker shows where to press; pressing the lit-up thing moves on, same as Next.
 * A step whose target is missing or hidden is skipped. Esc skips the tour, arrow keys move.
 *
 * Built for budget phones: nothing runs while the resident reads (no timers), the highlight jumps
 * instead of animating its size, and weak or reduced-motion devices get no animation at all.
 * Styles: public/css/tour.css. */
(function () {
  'use strict';

  var lowEnd = (navigator.hardwareConcurrency || 8) <= 4 || (navigator.deviceMemory || 8) <= 4;
  function calm() {
    return lowEnd || window.matchMedia('(prefers-reduced-motion: reduce)').matches
      || document.documentElement.classList.contains('reduce-motion');
  }

  function visible(node) {
    if (!node) return false;
    var r = node.getBoundingClientRect();
    var s = getComputedStyle(node);
    return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none';
  }

  function resolve(target) {
    if (!target) return [];
    var list = Array.isArray(target) ? target : [target];
    var found = [];
    list.forEach(function (sel) {
      var node = Array.prototype.find.call(document.querySelectorAll(sel), visible);
      if (node) found.push(node);
    });
    return found;
  }

  function unionRect(nodes) {
    var r = { top: Infinity, left: Infinity, right: -Infinity, bottom: -Infinity };
    nodes.forEach(function (node) {
      var b = node.getBoundingClientRect();
      r.top = Math.min(r.top, b.top); r.left = Math.min(r.left, b.left);
      r.right = Math.max(r.right, b.right); r.bottom = Math.max(r.bottom, b.bottom);
    });
    r.width = r.right - r.left; r.height = r.bottom - r.top;
    return r;
  }

  function el(tag, cls, html) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (html != null) n.innerHTML = html;
    return n;
  }

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function clamp(v, min, max) { return Math.max(min, Math.min(v, max)); }

  var active = null;

  function start(opts) {
    if (active) active.end('skip');
    var steps = (opts.steps || []).slice();
    if (!steps.length) return;
    var L = Object.assign({ next: 'Next', back: 'Back', skip: 'Skip tour', done: 'Finish', step: 'Step {n} of {t}' }, opts.labels || {});
    var quiet = calm();

    var lastFocus = document.activeElement;
    var root = el('div', 'pbt' + (quiet ? ' pbt-calm' : ''));
    var blocker = el('div', 'pbt-blocker');
    var spot = el('div', 'pbt-spot is-none');
    var tap = el('div', 'pbt-tap', '<i class="ti ti-hand-finger"></i>');
    tap.setAttribute('aria-hidden', 'true');
    tap.hidden = true;
    var pop = el('div', 'pbt-pop');
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-modal', 'true');
    pop.setAttribute('aria-labelledby', 'pbtTitle');
    pop.setAttribute('aria-describedby', 'pbtText');
    root.appendChild(blocker); root.appendChild(spot); root.appendChild(tap); root.appendChild(pop);
    document.body.appendChild(root);
    document.documentElement.classList.add('pbt-open');

    // seq: each move gets a number, so a quick second click cancels the first move's delayed render
    var i = -1, targets = [], raf = 0, ended = false, current = null, seq = 0, settle = 0, radius = 10, lit = null;

    function place() {
      raf = 0;
      if (ended) return;
      var vw = window.innerWidth, vh = window.innerHeight, pad = 6, gap = 14, edge = 12;
      var anim = pop.classList.contains('pbt-in') ? ' pbt-in' : '';
      pop.style.width = '';

      if (!targets.length) {
        lit = null;
        spot.style.cssText = '';
        spot.classList.add('is-none');
        tap.hidden = true;
        pop.className = 'pbt-pop is-center' + anim;
        pop.style.left = pop.style.top = '';
        delete pop.dataset.side;
        return;
      }

      var r = unionRect(targets);
      lit = { top: r.top - pad, left: r.left - pad, width: r.width + pad * 2, height: r.height + pad * 2 };
      lit.right = lit.left + lit.width; lit.bottom = lit.top + lit.height;
      spot.classList.remove('is-none');
      spot.style.top = lit.top + 'px';
      spot.style.left = lit.left + 'px';
      spot.style.width = lit.width + 'px';
      spot.style.height = lit.height + 'px';
      spot.style.borderRadius = Math.min(radius + pad, 22) + 'px';

      // Hand marker: on the middle of a button, near the bottom of a bigger area
      var cx = lit.left + lit.width / 2;
      var small = lit.height <= 90 && lit.width <= 360;
      tap.hidden = false;
      tap.style.left = cx + 'px';
      tap.style.top = (small ? lit.top + lit.height / 2 : lit.bottom - 26) + 'px';

      // Bubble beside the highlight with its arrow on the highlight. Phones: full width, above or below.
      var phone = vw < 576;
      pop.className = 'pbt-pop' + anim;
      if (phone) pop.style.width = (vw - edge * 2) + 'px';
      var pw = pop.offsetWidth, ph = pop.offsetHeight;
      var room = { bottom: vh - lit.bottom - gap - edge, top: lit.top - gap - edge, right: vw - lit.right - gap - edge, left: lit.left - gap - edge };
      var order = phone ? ['bottom', 'top']
        : (current && current.placement ? [current.placement] : []).concat(['bottom', 'top', 'right', 'left']);
      var side = order.find(function (s) { return (s === 'bottom' || s === 'top') ? room[s] >= ph : room[s] >= pw; });

      if (!side) {
        // Highlight too big to sit beside: pin the bubble to the screen edge away from it, no arrow
        var low = (lit.top + lit.height / 2) > vh / 2;
        pop.style.width = '';
        pop.className = 'pbt-pop is-sheet ' + (low ? 'is-top' : 'is-bottom') + anim;
        pop.style.left = pop.style.top = '';
        delete pop.dataset.side;
        return;
      }

      var x, y, cy = lit.top + lit.height / 2;
      if (side === 'bottom' || side === 'top') {
        x = clamp(cx - pw / 2, edge, vw - pw - edge);
        y = side === 'bottom' ? lit.bottom + gap : lit.top - gap - ph;
        pop.style.setProperty('--arrow', clamp(cx - x, 18, pw - 18) + 'px');
      } else {
        y = clamp(cy - ph / 2, edge, vh - ph - edge);
        x = side === 'right' ? lit.right + gap : lit.left - gap - pw;
        pop.style.setProperty('--arrow', clamp(cy - y, 18, ph - 18) + 'px');
      }
      pop.style.left = x + 'px';
      pop.style.top = y + 'px';
      pop.dataset.side = side;
    }

    function schedule() { if (!raf) raf = requestAnimationFrame(place); }

    function restart(node, cls) { node.classList.remove(cls); void node.offsetWidth; node.classList.add(cls); }

    function render() {
      var s = current;
      var n = i + 1, t = steps.length, last = i === steps.length - 1, centered = !targets.length;
      var dots = '';
      for (var k = 0; k < t; k++) dots += '<i class="' + (k === i ? 'on' : (k < i ? 'past' : '')) + '"></i>';
      var actions = (s.actions || []).map(function (a) {
        return '<a class="pbt-btn ' + (a.primary ? 'pbt-primary' : 'pbt-ghost') + '" href="' + esc(a.href) + '">' + esc(a.label) + '</a>';
      }).join('');

      pop.innerHTML =
        '<button type="button" class="pbt-x" data-act="skip" aria-label="' + esc(L.skip) + '"><i class="ti ti-x"></i></button>' +
        (centered && s.icon ? '<span class="pbt-icon"><i class="ti ' + esc(s.icon) + '"></i></span>' : '') +
        '<div class="pbt-count">' + esc(L.step.replace('{n}', n).replace('{t}', t)) + '</div>' +
        '<h2 class="pbt-title" id="pbtTitle">' + esc(s.title) + '</h2>' +
        '<p class="pbt-text" id="pbtText">' + esc(s.text) + '</p>' +
        (actions ? '<div class="pbt-links">' + actions + '</div>' : '') +
        '<div class="pbt-foot">' +
          '<span class="pbt-dots" aria-hidden="true">' + dots + '</span>' +
          (i > 0 ? '<button type="button" class="pbt-btn pbt-ghost" data-act="back">' + esc(L.back) + '</button>' :
                   '<button type="button" class="pbt-btn pbt-ghost" data-act="skip">' + esc(L.skip) + '</button>') +
          '<button type="button" class="pbt-btn pbt-primary" data-act="next">' + esc(last ? L.done : (i === 0 && L.start ? L.start : L.next)) + '</button>' +
        '</div>';

      radius = targets.length ? (parseFloat(getComputedStyle(targets[0]).borderTopLeftRadius) || 10) : 10;
      if (!quiet) restart(pop, 'pbt-in');
      place();
      if (!quiet && targets.length) restart(tap, 'is-on');
      // One more check once menus and fonts have settled; nothing runs after that until a scroll or resize
      clearTimeout(settle);
      settle = setTimeout(schedule, 350);
      var primary = pop.querySelector('[data-act="next"]');
      if (primary) primary.focus({ preventScroll: true });
    }

    function go(to, dir) {
      if (current && current.after) { try { current.after(); } catch (e) {} }
      if (to < 0) to = 0;
      if (to >= steps.length) return end('done');
      i = to; current = steps[i];
      var my = ++seq;
      if (current.before) { try { current.before(); } catch (e) {} }

      // Wait a moment for menus opened by before() to slide in, then find the target
      setTimeout(function () {
        if (ended || my !== seq) return;
        targets = resolve(current.target);
        if (current.target && !targets.length) {
          // Missing on this page or screen size: drop the step and move on
          steps.splice(i, 1);
          i = i - 1;
          return go(dir < 0 ? Math.max(0, i) : i + 1, dir);
        }
        if (targets.length) {
          var r = unionRect(targets);
          if (r.top < 70 || r.bottom > window.innerHeight - 40) {
            targets[0].scrollIntoView({ block: 'center', behavior: quiet ? 'auto' : 'smooth' });
            setTimeout(function () { if (!ended && my === seq) render(); }, quiet ? 30 : 380);
            return;
          }
        }
        render();
      }, current.before ? 260 : 0);
    }

    function end(reason) {
      if (ended) return;
      ended = true;
      clearTimeout(settle);
      if (raf) cancelAnimationFrame(raf);
      if (current && current.after) { try { current.after(); } catch (e) {} }
      window.removeEventListener('resize', schedule);
      window.removeEventListener('scroll', schedule, true);
      document.removeEventListener('keydown', onKey, true);
      document.documentElement.classList.remove('pbt-open');
      if (quiet) { root.remove(); } else { root.classList.add('pbt-out'); setTimeout(function () { root.remove(); }, 200); }
      if (lastFocus && lastFocus.focus) { try { lastFocus.focus({ preventScroll: true }); } catch (e) {} }
      active = null;
      if (opts.onEnd) opts.onEnd(reason);
    }

    function onKey(e) {
      if (e.key === 'Escape') { e.preventDefault(); end('skip'); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); go(i + 1, 1); }
      else if (e.key === 'ArrowLeft') { e.preventDefault(); if (i > 0) go(i - 1, -1); }
      else if (e.key === 'Tab') {
        // Keep keyboard focus inside the tour bubble
        var f = pop.querySelectorAll('button, a[href]');
        if (!f.length) return;
        var first = f[0], lastEl = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); lastEl.focus(); }
        else if (!e.shiftKey && document.activeElement === lastEl) { e.preventDefault(); first.focus(); }
      }
    }

    pop.addEventListener('click', function (e) {
      var b = e.target.closest('[data-act]');
      if (!b) return;
      var act = b.dataset.act;
      if (act === 'next') go(i + 1, 1);
      else if (act === 'back') go(i - 1, -1);
      else if (act === 'skip') end('skip');
    });
    // Pressing the lit-up thing moves on (the page itself stays put, so the tour can't be lost)
    blocker.addEventListener('click', function (e) {
      if (lit && e.clientX >= lit.left && e.clientX <= lit.right && e.clientY >= lit.top && e.clientY <= lit.bottom) go(i + 1, 1);
    });
    window.addEventListener('resize', schedule);
    window.addEventListener('scroll', schedule, { capture: true, passive: true });
    document.addEventListener('keydown', onKey, true);

    active = { end: end };
    go(0, 1);
  }

  window.PbTour = { start: start, isOpen: function () { return !!active; } };
})();
