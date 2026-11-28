{{--
  Loading screen. Include right after <body>:  @include('partials.page-loader')
  Shows the Tugon logo while the page loads: the two walls slide in from the sides,
  the gold bar spreads across the top, the stem comes down between the walls, and a
  thin gold line runs under the name until the page is ready. Self-contained (own styles and script).
  Shown once per browser session (about 0.6s); later pages in the same visit skip it.
  Phones get a smaller, still version that hides as soon as the page is ready.
--}}
<script>
  try { if (sessionStorage.getItem('tg.loaderSeen')) document.documentElement.classList.add('tg-loader-skip'); } catch (e) {}
</script>
<style>
  .tg-loader {
    position: fixed; inset: 0; z-index: 3000; background: #031B1E;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .35rem;
    font-family: 'Host Grotesk', 'Segoe UI', Arial, sans-serif; color: #fff;
    transition: opacity .25s ease, visibility 0s linear .25s;
  }
  html.tg-loader-skip .tg-loader { display: none; }
  .tg-sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
  .tg-loader.done { opacity: 0; visibility: hidden; }
  .tg-loader-mark { width: 128px; height: 128px; margin-bottom: .9rem; }
  .tg-loader-mark svg { width: 100%; height: 100%; display: block; overflow: visible; }
  .tg-loader-name { font-weight: 800; font-size: 2.1rem; letter-spacing: -0.02em; opacity: 0; animation: tgFade .25s ease .35s forwards; }
  .tg-loader-sub { font-size: 1.05rem; color: #A4BDC4; opacity: 0; animation: tgFade .25s ease .35s forwards; }

  /* About 0.6s in all: 1. the tile fades up, 2. the walls slide in from the sides,
     3. the gold bar spreads from the middle, 4. the stem comes down from the bar */
  .tg-l-tile { transform-origin: 50% 50%; animation: tgTile .22s ease-out both; }
  .tg-l-w1 { animation: tgFromLeft .24s cubic-bezier(.2,.8,.2,1) .08s both; }
  .tg-l-w2 { animation: tgFromRight .24s cubic-bezier(.2,.8,.2,1) .08s both; }
  .tg-l-bar { transform-box: fill-box; transform-origin: 50% 50%; animation: tgSpread .22s cubic-bezier(.2,.8,.2,1) .22s both; }
  .tg-l-stem { transform-box: fill-box; transform-origin: 50% 0; animation: tgDown .2s ease-out .34s both; }

  /* Thin line under the name, only if the page is still loading after the logo is drawn */
  .tg-loader-track { width: 140px; height: 3px; border-radius: 3px; background: rgba(255,255,255,.12); overflow: hidden; margin-top: 1rem; opacity: 0; animation: tgFade .2s ease .6s forwards; }
  .tg-loader-track span { display: block; width: 40%; height: 100%; border-radius: 3px; background: #22C8D0; animation: tgRun 1.1s ease-in-out .6s infinite; }

  @keyframes tgTile { from { transform: scale(.94); opacity: 0; } to { transform: none; opacity: 1; } }
  @keyframes tgFromLeft { from { transform: translateX(-14px); opacity: 0; } to { transform: none; opacity: 1; } }
  @keyframes tgFromRight { from { transform: translateX(14px); opacity: 0; } to { transform: none; opacity: 1; } }
  @keyframes tgSpread { from { transform: scaleX(0); } to { transform: none; } }
  @keyframes tgDown { from { transform: scaleY(0); } to { transform: none; } }
  @keyframes tgFade { to { opacity: 1; } }
  @keyframes tgRun { 0% { transform: translateX(-100%); } 100% { transform: translateX(250%); } }

  @media (prefers-reduced-motion: reduce) {
    .tg-loader *, .tg-loader-mark { animation: none !important; opacity: 1 !important; }
    .tg-loader-track { display: none; }
  }
  html.reduce-motion .tg-loader *, html.reduce-motion .tg-loader-mark { animation: none !important; opacity: 1 !important; }
  html.reduce-motion .tg-loader-track { display: none; }

  /* Phones: a small, still mark; it leaves as soon as the page is ready (see script) */
  @media (max-width: 991.98px) {
    .tg-loader { gap: .15rem; }
    .tg-loader-mark { width: 56px; height: 56px; margin-bottom: .5rem; }
    .tg-loader-name { font-size: 1.25rem; }
    .tg-loader-sub { font-size: .8125rem; }
    .tg-loader *, .tg-loader-mark { animation: none !important; opacity: 1 !important; }
    .tg-loader-track { display: none; }
  }
</style>

<div id="tgLoader" class="tg-loader" role="status" aria-live="polite">
  <div class="tg-loader-mark" aria-hidden="true">
    <svg width="56" height="56" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <rect class="tg-l-tile" x="1" y="1" width="98" height="98" rx="19" fill="#002A30" stroke="#FFFFFF" stroke-opacity=".22" stroke-width="2"/>
      <rect class="tg-l-wall tg-l-w1" x="22" y="40" width="16" height="38" rx="2" fill="#FFFFFF" fill-opacity=".9"/>
      <rect class="tg-l-wall tg-l-w2" x="62" y="40" width="16" height="38" rx="2" fill="#FFFFFF" fill-opacity=".9"/>
      <rect class="tg-l-stem" x="44" y="34" width="12" height="44" rx="2" fill="#D9B44A"/>
      <rect class="tg-l-bar" x="22" y="22" width="56" height="12" rx="2" fill="#D9B44A"/>
    </svg>
  </div>
  <div class="tg-loader-name">Tugon</div>
  <div class="tg-loader-sub">Barangay Alejal</div>
  <div class="tg-loader-track" aria-hidden="true"><span></span></div>
  <span class="tg-sr">Loading</span>
</div>

<script>
  (function () {
    var el = document.getElementById('tgLoader');
    if (!el) return;
    // Already seen in this session: remove it before it is ever drawn
    if (document.documentElement.classList.contains('tg-loader-skip')) { el.parentNode.removeChild(el); return; }
    try { sessionStorage.setItem('tg.loaderSeen', '1'); } catch (e) {}
    var shownAt = Date.now();
    var hidden = false;
    function hide() {
      if (hidden) return;
      hidden = true;
      // Let the 0.6s logo build finish, never longer than needed after that.
      // Phones show a still logo, so there is nothing to wait for.
      var phone = window.matchMedia && window.matchMedia('(max-width: 991.98px)').matches;
      var wait = phone ? 0 : Math.max(0, 600 - (Date.now() - shownAt));
      setTimeout(function () {
        el.classList.add('done');
        setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 300);
      }, wait);
    }
    // Hide once the page itself is ready; images and fonts can keep loading behind it
    if (document.readyState !== 'loading') hide();
    else document.addEventListener('DOMContentLoaded', hide);
    // Never block the page: give up after 3 seconds
    setTimeout(hide, 3000);
    // Coming back with the browser Back button: no loader
    window.addEventListener('pageshow', function (e) { if (e.persisted) hide(); });
  })();
</script>
