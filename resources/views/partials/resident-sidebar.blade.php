{{--
  Resident sidebar. Include right after <body> on every resident page:
      @include('partials.resident-sidebar')
  Styles live in public/css/resident.css (loaded by partials/resident-head).
--}}
@php
  $groups = [
    'report' => ['label' => 'Report', 'links' => [
      ['submit-concern', 'Submit a concern', 'ti-file-plus'],
      ['my-reports', 'My reports', 'ti-list-check'],
      ['emergency-hotlines', 'Emergency hotlines', 'ti-phone-call'],
    ]],
    'services' => ['label' => 'Services', 'links' => [
      ['services', 'All services', 'ti-layout-grid'],
      ['request-document', 'Request a document', 'ti-file-text'],
    ]],
    'community' => ['label' => 'Community', 'links' => [
      ['calendar', 'Calendar', 'ti-calendar'],
      ['announcements', 'Announcements', 'ti-speakerphone'],
      ['officials', 'Officials', 'ti-users'],
      ['faq', 'Help & FAQ', 'ti-help-circle'],
    ]],
  ];
  $signedIn = (bool) session('resident_logged_in');
  $residentName = session('resident.full_name', 'Resident');
  $residentInitial = mb_strtoupper(mb_substr($residentName, 0, 1));
  $onAccountPage = request()->is('profile') || request()->is('settings');
  $openGroup = null;
  foreach ($groups as $key => $g) {
      foreach ($g['links'] as [$path]) {
          if (request()->is($path)) { $openGroup = $key; break 2; }
      }
  }
@endphp

<div class="mobile-topbar">
  <button type="button" class="mobile-menu-btn" id="sidebarOpen" aria-label="Open menu" aria-controls="residentSidebar" aria-expanded="false">
    <i class="ti ti-menu-2"></i>
  </button>
  <a href="{{ url($signedIn ? '/home' : '/') }}" class="mobile-brand">
    <span class="sb-logo">@include('partials.tugon-logo')</span>Tugon
  </a>
  {{-- Right side of the phone bar: the resident's avatar opens Profile --}}
  @if ($signedIn)
    <a href="{{ url('/profile') }}" class="mobile-account {{ $onAccountPage ? 'active' : '' }}" aria-label="Profile">
      <span class="avatar">{{ $residentInitial }}</span>
    </a>
  @else
    <a href="{{ url('/login') }}" class="mobile-account mobile-login">Log in</a>
  @endif
</div>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<nav class="sidebar" id="residentSidebar" aria-label="Main">
  <a href="{{ url($signedIn ? '/home' : '/') }}" class="sb-brand">
    <span class="sb-logo">@include('partials.tugon-logo')</span>
    <span>Tugon<span class="sb-place">Barangay Alejal</span></span>
  </a>

  <div class="sb-scroll">
    <a class="sb-link {{ request()->is('home') ? 'active' : '' }}" href="{{ url('/home') }}" @if (request()->is('home')) aria-current="page" @endif>
      <i class="ti ti-home"></i>Home
    </a>

    @foreach ($groups as $key => $g)
      @php $open = $openGroup === $key; @endphp
      <button class="sb-group" type="button" data-bs-toggle="collapse" data-bs-target="#group-{{ $key }}"
              aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="group-{{ $key }}">
        <span>{{ $g['label'] }}</span><i class="ti ti-chevron-down chev"></i>
      </button>
      <div class="collapse {{ $open ? 'show' : '' }}" id="group-{{ $key }}">
        @foreach ($g['links'] as [$path, $label, $icon])
          @php $on = request()->is($path); @endphp
          <a class="sb-link {{ $on ? 'active' : '' }} {{ $path === 'emergency-hotlines' ? 'sb-sos' : '' }}" href="{{ url('/' . $path) }}" @if ($on) aria-current="page" @endif>
            <i class="ti {{ $icon }}"></i>{{ $label }}
          </a>
        @endforeach
      </div>
    @endforeach
  </div>

  <div class="sb-account" id="accountWrap">
    @if ($signedIn)
      <div class="account-popup" id="accountPopup" role="menu">
        <a class="account-item {{ request()->is('profile') ? 'active' : '' }}" href="{{ url('/profile') }}" role="menuitem"><i class="ti ti-user"></i>Profile</a>
        <a class="account-item {{ request()->is('settings') ? 'active' : '' }}" href="{{ url('/settings') }}" role="menuitem"><i class="ti ti-settings"></i>Settings</a>
        <div class="account-sep"></div>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
          @csrf
          <button type="submit" class="account-item logout" role="menuitem" style="width: 100%; border: 0; background: none; font: inherit; text-align: left; cursor: pointer;"><i class="ti ti-logout"></i>Log out</button>
        </form>
      </div>
      <button type="button" class="account-btn {{ $onAccountPage ? 'active' : '' }}" id="accountBtn"
              aria-haspopup="true" aria-expanded="false" aria-controls="accountPopup">
        <span class="avatar">{{ $residentInitial }}</span>
        <span class="account-text">
          <span class="account-name">{{ $residentName }}</span>
          <span class="account-role">Resident</span>
        </span>
        <i class="ti ti-selector chev"></i>
      </button>
    @else
      <a class="btn btn-primary w-100" href="{{ url('/login') }}"><i class="ti ti-login-2 me-1"></i>Log in</a>
    @endif
  </div>
</nav>

<script>
(function () {
  // Remember which sidebar groups are open
  var KEY = 'pabarang.sidebar.openSections';
  function getStored() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
  function setStored(list) { try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {} }
  var stored = getStored();
  ['report', 'services', 'community'].forEach(function (g) {
    var panel = document.getElementById('group-' + g);
    var toggle = document.querySelector('[data-bs-target="#group-' + g + '"]');
    if (!panel || !toggle) return;
    if (panel.classList.contains('show')) { if (stored.indexOf(g) === -1) stored.push(g); }
    else if (stored.indexOf(g) !== -1) { panel.classList.add('show'); toggle.setAttribute('aria-expanded', 'true'); }
    panel.addEventListener('shown.bs.collapse', function () { var l = getStored(); if (l.indexOf(g) === -1) { l.push(g); setStored(l); } });
    panel.addEventListener('hidden.bs.collapse', function () { setStored(getStored().filter(function (x) { return x !== g; })); });
  });
  setStored(stored);

  // Phone and tablet drawer
  var sidebar = document.getElementById('residentSidebar');
  var backdrop = document.getElementById('sidebarBackdrop');
  var openBtn = document.getElementById('sidebarOpen');
  function setDrawer(open) {
    sidebar.classList.toggle('open', open);
    backdrop.classList.toggle('show', open);
    document.body.classList.toggle('sidebar-open', open);
    openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  openBtn.addEventListener('click', function () { setDrawer(!sidebar.classList.contains('open')); });
  backdrop.addEventListener('click', function () { setDrawer(false); });
  sidebar.querySelectorAll('a.sb-link').forEach(function (a) { a.addEventListener('click', function () { setDrawer(false); }); });
  window.addEventListener('resize', function () { if (window.innerWidth >= 992) setDrawer(false); });

  // Account menu
  var btn = document.getElementById('accountBtn');
  var popup = document.getElementById('accountPopup');
  var wrap = document.getElementById('accountWrap');
  function setMenu(open) {
    if (!btn) return;
    popup.classList.toggle('show', open);
    btn.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (btn) {
    btn.addEventListener('click', function () { setMenu(!popup.classList.contains('show')); });
    document.addEventListener('click', function (e) { if (!wrap.contains(e.target)) setMenu(false); });
  }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { setDrawer(false); setMenu(false); } });
})();
</script>
