<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.favicon')
  <meta charset="UTF-8">
  @php
    $d = $doc['details'];
    $isPwd = ($d['ID type'] ?? '') === 'PWD ID';
    $titles = [
      'clearance' => 'BARANGAY CLEARANCE',
      'residency' => 'CERTIFICATE OF RESIDENCY',
      'indigency' => 'CERTIFICATE OF INDIGENCY',
      'business' => 'BARANGAY BUSINESS CLEARANCE',
      'vaccination' => 'VACCINATION APPOINTMENT SLIP',
      'id' => 'BARANGAY CERTIFICATION',
    ];
    $title = $titles[$doc['type']] ?? strtoupper($doc['type']);
    // Clearances can be requested in several copies; everything else prints once.
    $copies = $doc['type'] === 'clearance' ? $doc['copies'] : 1;
    // "35 years old, Married" - only the parts the resident's profile has.
    $profile = collect([$doc['age'] !== null ? $doc['age'].' years old' : null, $doc['civil_status'] ?: null])->filter()->implode(', ');
    $who = '<strong>'.e(strtoupper($doc['name'])).'</strong>,'.($profile !== '' ? ' '.e($profile).',' : '');
  @endphp
  <title>{{ $title }} {{ $doc['ref'] }} - Tugon Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { margin: 0; background: #E7EBEC; font-family: Georgia, 'Times New Roman', serif; }
    .toolbar { font-family: Arial, sans-serif; padding: 12px 16px; background: #13292F; color: #fff; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .toolbar button { font-size: 14px; padding: 7px 14px; border: 0; border-radius: 6px; background: #007F94; color: #fff; cursor: pointer; }
    .toolbar span { font-size: 13px; color: #BACFD6; }
    .page { background: #fff; width: 210mm; max-width: 100%; min-height: 280mm; margin: 18px auto; padding: 20mm 18mm; box-sizing: border-box; }
    .doc { color: #111; max-width: 640px; margin: 0 auto; font-size: 15px; line-height: 1.6; }
    .head { text-align: center; }
    .head .office { margin-top: 2px; letter-spacing: .04em; }
    .rule { border: 0; border-top: 2px solid #111; margin: 14px 0 0; }
    h3 { text-align: center; letter-spacing: .08em; margin: 28px 0 22px; font-size: 19px; }
    .salute { font-weight: bold; margin-bottom: 14px; }
    p { margin: 0 0 14px; text-align: justify; }
    .indent { text-indent: 36px; }
    .facts { width: 100%; border-collapse: collapse; margin: 4px 0 18px; font-size: 15px; }
    .facts td { padding: 4px 0; vertical-align: top; }
    .facts td:first-child { width: 38%; color: #333; }
    .sign-area { margin-top: 40px; display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; }
    .thumb { text-align: center; font-size: 12px; }
    .thumb .box { width: 26mm; height: 30mm; border: 1px solid #111; margin-bottom: 4px; }
    .signer { text-align: center; min-width: 260px; }
    .signer .name { border-top: 1px solid #111; padding-top: 4px; font-weight: bold; }
    .applicant { margin-top: 34px; width: 240px; text-align: center; font-size: 13px; }
    .applicant div { border-top: 1px solid #111; padding-top: 4px; }
    .fees { margin-top: 34px; font-size: 13px; line-height: 1.8; }
    .line { display: inline-block; min-width: 140px; border-bottom: 1px solid #111; }
    .prepared { margin-top: 26px; font-size: 13px; }
    .seal-note { margin-top: 18px; font-size: 12px; font-style: italic; color: #333; }
    .reminders { font-size: 14px; margin: 0 0 14px 18px; padding: 0; }
    .toolbar button[aria-pressed="true"] { background: #fff; color: #13292F; }
    .toolbar #resetBtn { background: transparent; border: 1px solid #6D8891; }
    /* Edit mode: show which parts of the paper can be changed */
    .doc[contenteditable="true"] { outline: 2px dashed #007F94; outline-offset: 10px; cursor: text; }
    .doc[contenteditable="true"]:focus { outline-style: solid; }
    @page { size: A4; margin: 12mm 14mm; }
    @media print {
      body { background: #fff; }
      .toolbar { display: none; }
      .page { width: auto; margin: 0; padding: 0; min-height: auto; }
      .page + .page { page-break-before: always; }
      .doc[contenteditable="true"] { outline: none; }
    }
  </style>
</head>
<body>

  <div class="toolbar">
    <button type="button" onclick="window.print()">Print</button>
    <button type="button" id="editBtn" aria-pressed="false">Edit text</button>
    <button type="button" id="resetBtn" hidden>Undo all edits</button>
    <span id="editHint" hidden>Click any text on the paper to change it. Changes are only for this printout and are not saved.</span>
    <span id="printHint">
      @if ($copies > 1){{ $copies }} copies requested, one per page. @endif
      @if ($doc['type'] === 'vaccination')
        Give this slip to the resident.
      @else
        Sign it and stamp the barangay seal before giving it to the resident.
      @endif
    </span>
  </div>

  @for ($copy = 1; $copy <= $copies; $copy++)
  <div class="page">
    <div class="doc">

      <div class="head">
        Republic of the Philippines<br>
        @if ($doc['barangay_address']){{ $doc['barangay_address'] }}<br>@endif
        <strong>{{ strtoupper($doc['barangay']) }}</strong><br>
        <div class="office">{{ $doc['type'] === 'vaccination' ? 'BARANGAY HEALTH CENTER' : 'OFFICE OF THE PUNONG BARANGAY' }}</div>
        <hr class="rule">
      </div>

      <h3>{{ $title }}</h3>

      @switch($doc['type'])

        @case('clearance')
          <div class="salute">TO WHOM IT MAY CONCERN:</div>
          <p class="indent">This is to certify that {!! $who !!} a resident of {{ $doc['address'] }}, is known to this office
            and has no derogatory record on file in this barangay as of this date.</p>
          <p class="indent">This clearance is issued upon the request of the above-named person for the purpose of
            <strong>{{ $doc['purpose'] }}</strong>.</p>
          <p class="indent">Issued this {{ $doc['issued'] }} at the Office of the Punong Barangay, {{ $doc['barangay'] }}.</p>
          @break

        @case('residency')
          @php
            $years = (int) ($d['Years of residency'] ?? 0);
            $since = $years < 1 ? 'for less than a year' : 'for '.$years.' '.($years === 1 ? 'year' : 'years');
          @endphp
          <div class="salute">TO WHOM IT MAY CONCERN:</div>
          <p class="indent">This is to certify that {!! $who !!} is a bona fide resident of {{ $doc['address'] }},
            and has been residing in this barangay {{ $since }}.</p>
          <p class="indent">This certification is issued upon the request of the above-named person for the purpose of
            <strong>{{ $doc['purpose'] }}</strong>.</p>
          <p class="indent">Issued this {{ $doc['issued'] }} at the Office of the Punong Barangay, {{ $doc['barangay'] }}.</p>
          @break

        @case('indigency')
          <div class="salute">TO WHOM IT MAY CONCERN:</div>
          <p class="indent">This is to certify that {!! $who !!} a resident of {{ $doc['address'] }}, belongs to an
            indigent family in this barangay, as assessed by this office.</p>
          <p class="indent">This certification is issued upon the request of the above-named person for the purpose of
            <strong>{{ $doc['purpose'] }}</strong>, and is issued free of charge.</p>
          <p class="indent">Issued this {{ $doc['issued'] }} at the Office of the Punong Barangay, {{ $doc['barangay'] }}.</p>
          @break

        @case('business')
          <div class="salute">TO WHOM IT MAY CONCERN:</div>
          <p class="indent">This is to certify that the business described below, located within the territorial
            jurisdiction of this barangay, is hereby granted this clearance to operate, subject to existing laws and
            barangay ordinances:</p>
          <table class="facts">
            <tr><td>Business name</td><td><strong>{{ $d['Business name'] ?? '' }}</strong></td></tr>
            <tr><td>Business address</td><td>{{ $d['Business address'] ?? '' }}</td></tr>
            <tr><td>Type of business</td><td>{{ $d['Type of business'] ?? '' }}</td></tr>
            <tr><td>Owner / Operator</td><td>{{ strtoupper($doc['name']) }}</td></tr>
          </table>
          <p class="indent">This clearance is a requirement for securing a Mayor's / Business Permit and is valid until
            <strong>{{ $doc['year_end'] }}</strong>. It may be revoked if the business violates any barangay ordinance.</p>
          <p class="indent">Issued this {{ $doc['issued'] }} at the Office of the Punong Barangay, {{ $doc['barangay'] }}.</p>
          @break

        @case('vaccination')
          <table class="facts">
            <tr><td>Reference No.</td><td>{{ $doc['ref'] }}</td></tr>
            @if (! empty($d['Dependent']))
              <tr><td>Patient</td><td><strong>{{ $d['Dependent'] }}</strong></td></tr>
              <tr><td>Parent / Guardian</td><td>{{ $doc['name'] }}</td></tr>
            @else
              <tr><td>Patient</td><td><strong>{{ $doc['name'] }}</strong>{{ $doc['age'] !== null ? ' (age '.$doc['age'].')' : '' }}</td></tr>
            @endif
            <tr><td>Address</td><td>{{ $doc['address'] }}</td></tr>
            <tr><td>Vaccine</td><td><strong>{{ $d['Vaccine'] ?? '' }}</strong></td></tr>
            @if (! empty($d['Event']))
              <tr><td>Event</td><td>{{ $d['Event'] }}</td></tr>
            @endif
            <tr><td>Schedule</td><td><strong>{{ $d['Preferred date'] ?? '' }}</strong></td></tr>
            <tr><td>Place</td><td>Barangay Health Center, {{ $doc['barangay'] }}</td></tr>
          </table>
          <div class="salute">Please remember:</div>
          <ul class="reminders">
            <li>Bring this slip and one valid ID.</li>
            <li>For children, bring the immunization card (baby book).</li>
            <li>Tell the health worker if the patient has a fever, allergies, or is taking any medicine.</li>
          </ul>
          @break

        @case('id')
          <div class="salute">TO WHOM IT MAY CONCERN:</div>
          @php
            $applicant = strtoupper($d['Full name'] ?? $doc['name']);
            $born = ! empty($d['Birthdate']) ? \Illuminate\Support\Carbon::parse($d['Birthdate']) : null;
          @endphp
          <p class="indent">This is to certify that <strong>{{ $applicant }}</strong>@if ($born), born on {{ $born->format('F j, Y') }}
            ({{ $born->age }} years old)@endif, is a bona fide resident of {{ $doc['address'] }}.</p>
          @if ($isPwd)
            <p class="indent">The above-named person has declared a <strong>{{ $d['Disability'] ?? '' }}</strong> disability,
              as supported by the medical certificate submitted to this office.</p>
            <p class="indent">This certification is issued to support the application for a <strong>Person with Disability
              (PWD) ID</strong> with the Persons with Disability Affairs Office (PDAO).</p>
          @else
            <p class="indent">This certification is issued to support the application for a <strong>Senior Citizen ID</strong>
              with the Office of Senior Citizens Affairs (OSCA).</p>
          @endif
          <p class="indent">Issued this {{ $doc['issued'] }} at the Office of the Punong Barangay, {{ $doc['barangay'] }}.</p>
          @break

      @endswitch

      @if ($doc['type'] === 'vaccination')
        <div class="sign-area" style="justify-content: flex-end;">
          <div class="signer">
            <div class="name">&nbsp;</div>
            Barangay Health Worker
          </div>
        </div>
      @else
        <div class="sign-area">
          @if (in_array($doc['type'], ['clearance', 'business'], true))
            <div class="thumb"><div class="box"></div>Right thumbmark</div>
          @else
            <div></div>
          @endif
          <div class="signer">
            <div class="name">{{ strtoupper($doc['captain']) }}</div>
            Punong Barangay
          </div>
        </div>

        @if (in_array($doc['type'], ['clearance', 'business'], true))
          <div class="applicant"><div>Signature of applicant</div></div>
        @endif

        <div class="fees">
          Control No.: <strong>{{ $doc['ref'] }}</strong><br>
          @if ($doc['type'] === 'indigency')
            Fee: Free of charge<br>
          @else
            O.R. No.: <span class="line">&nbsp;</span> &nbsp; Amount paid: <span class="line">&nbsp;</span><br>
            Date paid: <span class="line">&nbsp;</span><br>
          @endif
          @if ($doc['type'] === 'clearance')
            Valid until: {{ $doc['valid_until'] }}<br>
          @endif
        </div>

        <div class="prepared">Prepared by: <span class="line" style="min-width: 200px;">&nbsp;</span> Barangay Secretary</div>
        <div class="seal-note">Not valid without the official barangay seal.</div>
      @endif

    </div>
  </div>
  @endfor

  <script>
    // Lets the official fix a typo on the paper before printing. Nothing is sent to the server;
    // reloading the page brings back the original text.
    (function () {
      const docs = [...document.querySelectorAll('.doc')];
      const original = docs.map(d => d.innerHTML);
      const editBtn = document.getElementById('editBtn');
      const resetBtn = document.getElementById('resetBtn');
      let editing = false;

      editBtn.addEventListener('click', () => {
        editing = !editing;
        docs.forEach(d => d.contentEditable = editing ? 'true' : 'false');
        editBtn.textContent = editing ? 'Done editing' : 'Edit text';
        editBtn.setAttribute('aria-pressed', editing);
        document.getElementById('editHint').hidden = !editing;
        document.getElementById('printHint').hidden = editing;
        if (editing) docs[0].focus();
      });

      // With several copies, a change on one page is copied to the others.
      docs.forEach(d => d.addEventListener('input', () => {
        docs.forEach(other => { if (other !== d) other.innerHTML = d.innerHTML; });
        resetBtn.hidden = false;
      }));

      resetBtn.addEventListener('click', () => {
        if (!confirm('Undo all edits and go back to the original text?')) return;
        docs.forEach((d, i) => d.innerHTML = original[i]);
        resetBtn.hidden = true;
      });
    })();
  </script>

</body>
</html>
