@php
  // [section id, heading, [[question, answer HTML], ...]]
  $faq = [
    ['account', 'Account and registration', 'blue', 'ti-user-check', [
      ['How long does account approval take?',
       'Most new accounts are reviewed within 1 to 2 working days. You can log in once a barangay official has checked your ID and address.'],
      ['I forgot my password. What do I do?',
       'On the login page, choose <a href="' . e(url('/forgot-password')) . '">Forgot password</a> and enter the email you registered with. We will send you a link to set a new one.'],
    ]],
    ['concerns', 'Concerns and reports', 'blue', 'ti-file-alert', [
      ['This is an emergency. Should I use this site?',
       'No. If anyone is in danger, call <a href="tel:911"><strong>911</strong></a> first. A report here notifies barangay officials, but it is not an emergency response. The <a href="' . e(url('/emergency-hotlines')) . '">Emergency hotlines</a> page lists local numbers.'],
      ['If I tick "Hide my name", can officials still see who I am?',
       'No. Officials see the report as anonymous, and it is not linked to your account. Because of that it will not appear in My reports, so keep the tracking code and follow it on Check Status.'],
      ['Can other residents see my concerns or requests?',
       'No. Only you and barangay officials can see your reports. The public transparency figures on the <a href="' . e(url('/about#transparency')) . '">About page</a> only show barangay-wide totals, never individual reports.'],
    ]],
    ['disputes', 'Disputes and blotter', 'blue', 'ti-scale', [
      ['What is the difference between a concern and a blotter entry?',
       'A concern is for issues that need the barangay\'s attention, such as a broken streetlight, illegal dumping or noise. A blotter entry is a formal record of an incident or dispute involving a specific person. You start with a concern. If it needs a blotter, officials will ask you to come to the barangay hall to give a statement and sign it.'],
      ['What is Katarungang Pambarangay?',
       'It is the barangay\'s mediation process. The Lupon helps both sides reach an agreement, and for many disputes it is required before a case can be filed in court.'],
    ]],
    ['documents', 'Documents', 'blue', 'ti-file-certificate', [
      ['How long does a document request take?',
       'Most documents, like the barangay clearance and certificate of residency, are ready in 1 to 3 working days. A certificate of indigency can take longer because it may need a follow-up assessment.'],
      ['Do I have to pick up the document in person?',
       'Yes. Barangay documents need an original signature and the official seal, so they are released at the Barangay Alejal hall. My reports will show when yours is ready.'],
    ]],
  ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Help & FAQ'])
  <style>
    .faq-search { position: relative; margin-bottom: 8px; }
    .faq-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 18px; }
    .faq-search input { padding-left: 38px; }
    .qa { border-top: 1px solid var(--line); }
    .qa:first-of-type { border-top: 0; }
    .qa summary {
      list-style: none; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 16px;
      padding: 15px 20px; font-size: 15px; font-weight: 600;
    }
    .qa summary::-webkit-details-marker { display: none; }
    .qa summary:hover { background: var(--surface-2); }
    .qa summary i { color: var(--muted); transition: transform .18s ease-out; flex-shrink: 0; }
    .qa[open] summary i { transform: rotate(45deg); }
    .qa .a { padding: 0 20px 16px; color: var(--ink-2); font-size: 15px; max-width: 68ch; }
    .faq-section { scroll-margin-top: 80px; margin-top: 28px; }
    .faq-search { margin-bottom: 0; }
    .faq-h { display: flex; align-items: center; gap: 10px; font-size: 15px; color: var(--ink); }
    .faq-h .glyph { width: 30px; height: 30px; font-size: 16px; border-radius: 8px; }
    @media (max-width: 767.98px) { .qa summary { padding: 14px 16px; } .qa .a { padding: 0 16px 14px; } }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page page-narrow">
      <header class="page-head">
        <div>
          <h1>Help &amp; FAQ</h1>
          <p class="lead">Answers to common questions about Tugon and barangay services.</p>
        </div>
      </header>

      <div class="faq-search">
        <i class="ti ti-search"></i>
        <input type="search" class="form-control" id="faqSearch" placeholder="Search questions" aria-label="Search questions">
      </div>

      @foreach ($faq as [$id, $heading, $color, $icon, $items])
        <section id="{{ $id }}" class="faq-section">
          <h2 class="section-h faq-h"><span class="glyph c-{{ $color }}"><i class="ti {{ $icon }}"></i></span>{{ $heading }}</h2>
          <div class="panel">
            @foreach ($items as [$q, $a])
              <details class="qa">
                <summary>{{ $q }}<i class="ti ti-plus"></i></summary>
                <div class="a">{!! $a !!}</div>
              </details>
            @endforeach
          </div>
        </section>
      @endforeach

      <div id="noMatch" class="panel empty mt-4 d-none"><strong>No matching questions</strong>Try another word, or call the barangay office.</div>

      <div class="panel panel-pad mt-4 d-flex gap-3 align-items-start">
        <span class="glyph"><i class="ti ti-building-community"></i></span>
        <div>
          <div class="row-title">Still need help?</div>
          <div class="row-meta">Visit the Barangay Alejal hall on weekdays, 8 AM to 5 PM, or call +63 912 345 6789.</div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      // A link like /faq#disputes opens that section's first question
      var target = location.hash && document.querySelector(location.hash + ' details');
      if (target) target.open = true;

      var input = document.getElementById('faqSearch');
      input.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        var any = false;
        document.querySelectorAll('.faq-section').forEach(function (sec) {
          var shown = 0;
          sec.querySelectorAll('.qa').forEach(function (qa) {
            var match = !q || qa.textContent.toLowerCase().indexOf(q) !== -1;
            qa.classList.toggle('d-none', !match);
            if (q) qa.open = match;
            if (match) shown++;
          });
          sec.classList.toggle('d-none', shown === 0);
          if (shown) any = true;
        });
        document.getElementById('noMatch').classList.toggle('d-none', any);
      });
    })();
  </script>
</body>
</html>
