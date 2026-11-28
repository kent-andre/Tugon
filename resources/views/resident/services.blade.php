@php
  // [icon, color, title, what it covers, link text, link]
  $services = [
    ['ti-file-certificate', 'blue', 'Certificates and clearances', 'Barangay clearance, certificate of residency, certificate of indigency, business clearance.', 'Request a document', '/request-document'],
    ['ti-vaccine', 'green', 'Health services', 'Vaccination schedules, basic checkups, maternal care and vitamin distribution at the health center.', 'Book a vaccination', '/request-document#vaccination'],
    ['ti-id-badge-2', 'blue', 'Senior citizen and PWD ID', 'Apply for an ID. Other social services such as 4Ps coordination, relief and feeding programs are posted as announcements.', 'Apply for an ID', '/request-document#id'],
    ['ti-road', 'blue', 'Roads, streetlights and facilities', 'Road repairs, broken streetlights, drainage and barangay hall upkeep.', 'Report a problem', '/submit-concern'],
    ['ti-shield-check', 'blue', 'Peace and order', 'Incidents and disputes start as a concern. Officials record a blotter entry when one is needed. Patrols and curfew are handled by the tanod on duty.', 'Submit a concern', '/submit-concern'],
    ['ti-scale', 'blue', 'Katarungang Pambarangay', 'Mediation between residents, required before many cases can go to court.', 'How it works', '/faq#disputes'],
    ['ti-alert-triangle', 'rose', 'Disaster and emergency', 'Evacuation, rescue and emergency response contacts.', 'Emergency hotlines', '/emergency-hotlines'],
    ['ti-leaf', 'blue', 'Environment', 'Clean-up drives, waste collection schedules, anti-dengue campaigns and tree planting.', 'See announcements', '/announcements'],
    ['ti-ball-basketball', 'blue', 'Community programs', 'Sports leagues, SK youth programs, livelihood trainings and fiestas.', 'See the calendar', '/calendar'],
  ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Services'])
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page">
      <header class="page-head">
        <div>
          <h1>Services</h1>
          <p class="lead">What Barangay Alejal offers, and where to start each one.</p>
        </div>
      </header>

      <div class="tile-grid">
        @foreach ($services as [$icon, $color, $title, $desc, $cta, $href])
          <a href="{{ url($href) }}" class="tile">
            <span class="glyph c-{{ $color }}"><i class="ti {{ $icon }}"></i></span>
            <div class="grow">
              <div class="row-title">{{ $title }}</div>
              <div class="row-meta">{{ $desc }}</div>
              <span class="tile-link"><span>{{ $cta }}</span><i class="ti ti-arrow-right"></i></span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
