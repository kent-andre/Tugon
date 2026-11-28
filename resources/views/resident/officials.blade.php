@php
  // Data: Resident\PortalController@officials, the same `officials` table the admin edits.
  $all = $officials->collapse();
  $captain = $all->firstWhere('position', 'Punong Barangay');
  $isOfficer = fn ($o) => (bool) preg_match('/secretary|treasurer/i', (string) $o->position);
  $notCaptain = fn ($o) => ! ($captain && $o->is($captain));

  // Council members first, then the appointed officers (secretary, treasurer), then the other groups.
  $sections = [];
  foreach ($groupLabels as $key => $label) {
      $list = $officials->get($key, collect())->filter($notCaptain);
      $sections[$label] = $list->reject($isOfficer)->values();
      if ($key === 'council') {
          $sections['Barangay officers'] = $all->filter($notCaptain)->filter($isOfficer)->values();
      }
  }
  $sections = array_filter($sections, fn ($list) => $list->isNotEmpty());
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Officials'])
  <style>
    .people { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .people > .panel + .panel { margin-top: 0; }
    .person { display: flex; align-items: center; gap: 14px; padding: 16px; }
    .person-photo, .person-initials { width: 56px; height: 56px; border-radius: 50%; flex-shrink: 0; }
    /* Same size and framing for every photo; the crop leans toward the top, where faces usually are */
    .person-photo { object-fit: cover; object-position: 50% 18%; background: var(--surface-2); border: 1px solid var(--line); }
    /* No photo yet: a plain grey circle */
    .person-initials { display: flex; align-items: center; justify-content: center; font-size: 17px; font-weight: 600; background: var(--surface-2); color: var(--muted); border: 1px solid var(--line); }
    .person-name { font-size: 15px; font-weight: 600; line-height: 1.3; }
    .person-role { font-size: 13.5px; color: var(--ink-2); }
    .person-committee { font-size: 13px; color: var(--muted); margin-top: 2px; }

    /* Punong Barangay: bigger photo and more room, no color needed */
    .lead-official { display: flex; align-items: center; gap: 28px; padding: 28px 32px; margin-bottom: 12px; }
    .lead-official .person-photo, .lead-official .person-initials { width: 120px; height: 120px; font-size: 34px; }
    .lead-official .eyebrow { font-size: 13px; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
    .lead-official .person-name { font-size: 24px; font-weight: 700; letter-spacing: -0.015em; line-height: 1.2; }
    .lead-official .person-committee { font-size: 14.5px; margin-top: 6px; }

    @media (max-width: 1199.98px) { .people { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 767.98px) {
      .people { grid-template-columns: minmax(0, 1fr); }
      .lead-official { gap: 18px; padding: 20px; }
      .lead-official .person-photo, .lead-official .person-initials { width: 84px; height: 84px; font-size: 26px; }
      .lead-official .person-name { font-size: 20px; }
    }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page">
      <header class="page-head">
        <div>
          <h1>Barangay officials</h1>
          <p class="lead">Elected and appointed officials serving Barangay Alejal, Carmen, Davao del Norte.</p>
        </div>
      </header>

      @if ($captain)
        <div class="panel lead-official">
          @include('resident.partials.official-photo', ['o' => $captain])
          <div class="min-w-0">
            <div class="eyebrow">Punong Barangay</div>
            <div class="person-name">{{ $captain->name }}</div>
            @if ($captain->committee)<div class="person-committee">{{ $captain->committee }}</div>@endif
          </div>
        </div>
      @endif

      @foreach ($sections as $label => $list)
        <h2 class="section-h">{{ $label }}</h2>
        <div class="people">
          @foreach ($list as $o)
            <div class="panel person">
              @include('resident.partials.official-photo', ['o' => $o])
              <div class="min-w-0">
                <div class="person-name">{{ $o->name }}</div>
                <div class="person-role">{{ $o->position }}</div>
                @if ($o->committee)<div class="person-committee">{{ $o->committee }}</div>@endif
              </div>
            </div>
          @endforeach
        </div>
      @endforeach

      @if ($officials->isEmpty())
        <div class="panel empty"><strong>No officials listed yet</strong>The barangay hasn't published the directory.</div>
      @endif

      <p class="hint mt-4 mb-0">For certified records of officials, visit the Barangay Alejal hall.</p>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
