@php
  /*
   | Hotline list. Each number: [what to dial, what to show, optional label].
   | Sources checked Nov 2026:
   |  - 911, Red Cross 143: Emergency 911 National Office / Philippine Red Cross
   |  - NCMH 1553, 0919 057 1553, 0917 899 8727: DOH / NCMH (Dec 2025 announcements)
   |  - DavNor 911 Emergency & Disaster Hotline: davaodelnorte.gov.ph (PDRRMC contact page)
   |  - Carmen 24/7 response 0950 222 1280 and (084) 628 8667: municipal 24/7 radio
   |    communication service, as listed by a local directory (not an official LGU page)
   |  - Carmen police 0907 227 5245: not verified against an official source
   |  - Davao del Norte Hospital - Carmen Zone (084) 823 3120: HealthSpace facility directory
   | Call each local number once to confirm it still works.
   */
  $groups = [
    'National' => [
      ['name' => 'Philippine Red Cross', 'desc' => 'Emergency response, ambulance and disaster help',
       'icon' => 'ti-first-aid-kit', 'numbers' => [['143', '143']]],
      ['name' => 'NCMH Crisis Hotline', 'desc' => 'Mental health and suicide crisis support, 24/7',
       'icon' => 'ti-heart-handshake', 'numbers' => [
          ['1553', '1553', 'Landline'],
          ['09190571553', '0919 057 1553', 'Smart / TNT'],
          ['09178998727', '0917 899 8727', 'Globe / TM'],
       ]],
    ],
    'Davao del Norte' => [
      ['name' => 'DavNor 911 Emergency & Disaster Hotline', 'desc' => 'Provincial disaster and emergency response (PDRRMO), Tagum City',
       'icon' => 'ti-alert-octagon', 'numbers' => [
          ['09992221967', '0999 222 1967', 'Smart'],
          ['09178103526', '0917 810 3526', 'Globe'],
          ['0846559415', '(084) 655 9415', 'Landline'],
       ]],
    ],
    'Carmen' => [
      ['name' => 'Carmen 24/7 Emergency Response', 'desc' => 'Police, rescue, fire and medical assistance',
       'icon' => 'ti-radio', 'numbers' => [
          ['09502221280', '0950 222 1280', 'Mobile'],
          ['0846288667', '(084) 628 8667', 'Landline'],
       ]],
      ['name' => 'Carmen Municipal Police Station', 'desc' => 'Local police station',
       'icon' => 'ti-shield', 'numbers' => [['09072275245', '0907 227 5245']]],
      ['name' => 'Davao del Norte Hospital, Carmen Zone', 'desc' => 'Government hospital, National Highway, Carmen',
       'icon' => 'ti-building-hospital', 'numbers' => [['0848233120', '(084) 823 3120']]],
    ],
  ];

  // The barangay emergency team number (BARANGAY_HOTLINE in .env) goes first when it is set.
  if (\App\Support\EmergencyTeam::hotline()) {
    $groups = ['Barangay Alejal' => [
      ['name' => 'Barangay emergency team', 'desc' => 'Barangay hall and tanod on duty',
       'icon' => 'ti-home', 'numbers' => [[\App\Support\EmergencyTeam::dialNumber(), \App\Support\EmergencyTeam::displayNumber()]]],
    ]] + $groups;
  }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Emergency hotlines'])
  <meta name="format-detection" content="telephone=yes">
  <style>
    .sos { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
           padding: 20px 24px; border-radius: var(--radius); background: var(--bad-bg); color: var(--bad); margin-bottom: 28px; }
    .sos h2 { color: inherit; font-size: 18px; font-weight: 700; margin: 0 0 2px; }
    .sos p { margin: 0; font-size: 14.5px; color: inherit; opacity: .9; }
    .sos .btn { font-size: 17px; padding: 11px 22px; }
    .line { align-items: flex-start; flex-wrap: wrap; }
    .nums { display: flex; flex-wrap: wrap; gap: 8px; }
    .call {
      display: inline-flex; align-items: center; gap: 7px; white-space: nowrap; text-decoration: none;
      border: 1px solid var(--line-strong); border-radius: var(--radius-sm); padding: 7px 12px;
      color: var(--ink); font-weight: 600; font-size: 15px; font-variant-numeric: tabular-nums; background: var(--surface);
    }
    .call i { color: var(--ok); }
    .call small { font-size: 12px; font-weight: 500; color: var(--muted); }
    .call:hover { background: var(--surface-2); color: var(--ink); border-color: var(--ink-2); }
    .call:active { transform: translateY(1px); }
    .tap-hint { display: none; }
    .sos-bar { display: none; }
    @media (max-width: 767.98px) {
      .page { padding-bottom: 110px; }
      .tap-hint { display: block; }
      .nums { width: 100%; padding-left: 52px; }
      .sos .btn { display: none; }   /* the fixed bar below does this job on phones */
      .sos-bar {
        display: flex; position: fixed; left: 12px; right: 12px; bottom: 12px; z-index: 1030;
        align-items: center; justify-content: center; gap: 8px; padding: 14px; border-radius: 12px;
        background: var(--red); color: #fff; font-size: 17px; font-weight: 700; text-decoration: none;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .2);
      }
    }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page page-narrow">
      <header class="page-head">
        <div>
          <h1>Emergency hotlines</h1>
          <p class="lead">Numbers for Barangay Alejal, Carmen and Davao del Norte.</p>
        </div>
      </header>

      <div class="sos">
        <div>
          <h2>In danger right now?</h2>
          <p>Call 911 for police, fire, ambulance and rescue. Don't wait to file a report.</p>
        </div>
        <a href="tel:911" class="btn btn-danger"><i class="ti ti-phone-call me-1"></i>Call 911</a>
      </div>

      <p class="tap-hint hint">Tap a number to open your phone's dialer.</p>

      @foreach ($groups as $heading => $hotlines)
        <h2 class="section-h">{{ $heading }}</h2>
        <div class="panel">
          @foreach ($hotlines as $h)
            <div class="row-item line">
              <span class="glyph c-blue"><i class="ti {{ $h['icon'] }}"></i></span>
              <div class="grow">
                <div class="row-title">{{ $h['name'] }}</div>
                <div class="row-meta">{{ $h['desc'] }}</div>
              </div>
              <div class="nums">
                @foreach ($h['numbers'] as $n)
                  <a href="tel:{{ $n[0] }}" class="call" aria-label="Call {{ $h['name'] }}, {{ $n[1] }}{{ isset($n[2]) ? ', ' . $n[2] : '' }}">
                    <i class="ti ti-phone"></i>{{ $n[1] }}@isset($n[2])<small>{{ $n[2] }}</small>@endisset
                  </a>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      @endforeach

      <p class="hint mt-4 mb-0">Calls go out from your own phone. Numbers can change; if one doesn't connect, check with the municipal or barangay office.</p>
    </div>
  </main>

  <a href="tel:911" class="sos-bar" aria-label="Call 911 now"><i class="ti ti-phone-call"></i>Call 911</a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
