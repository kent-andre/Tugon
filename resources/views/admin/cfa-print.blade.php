<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.favicon')
  <meta charset="UTF-8">
  <title>CFA {{ $case['cfa_no'] }} - Tugon Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { margin: 0; background: #E7EBEC; font-family: Georgia, 'Times New Roman', serif; }
    .toolbar { font-family: Arial, sans-serif; padding: 12px 16px; background: #13292F; color: #fff; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .toolbar button { font-size: 14px; padding: 7px 14px; border: 0; border-radius: 6px; background: #007F94; color: #fff; cursor: pointer; }
    .toolbar span { font-size: 13px; color: #BACFD6; }
    .page { background: #fff; width: 210mm; max-width: 100%; min-height: 280mm; margin: 18px auto; padding: 20mm 18mm; box-sizing: border-box; }
    .doc { color: #111; max-width: 640px; margin: 0 auto; font-size: 15px; line-height: 1.6; }
    .sign { margin-top: 46px; display: flex; justify-content: space-between; gap: 24px; }
    .sign div { flex: 1; text-align: center; }
    .sign .name { border-top: 1px solid #111; padding-top: 4px; font-weight: bold; min-height: 1.6em; }
    @page { size: A4; margin: 12mm 14mm; }
    @media print {
      body { background: #fff; }
      .toolbar { display: none; }
      .page { width: auto; margin: 0; padding: 0; min-height: auto; }
    }
  </style>
</head>
<body>

  <div class="toolbar">
    <button type="button" onclick="window.print()">Print</button>
    <span>Give the signed copy to the complainant. Keep one copy with the case record.</span>
  </div>

  <div class="page">
    <div class="doc">
      <div style="text-align: center;">
        Republic of the Philippines<br>
        @if ($case['address']){{ $case['address'] }}<br>@endif
        <strong>{{ strtoupper($case['barangay']) }}</strong><br>
        OFFICE OF THE LUPONG TAGAPAMAYAPA
      </div>

      <table style="width: 100%; margin-top: 26px; font-size: 15px; border-collapse: collapse;">
        <tr>
          <td style="vertical-align: top; padding: 0;">
            <strong>{{ $case['complainant'] }}</strong><br><em>Complainant</em><br><br>
            against<br><br>
            <strong>{{ $case['respondent'] }}</strong><br><em>Respondent</em>
          </td>
          <td style="vertical-align: top; text-align: right; padding: 0;">
            Barangay Case No. {{ $case['ref'] }}<br>
            For: {{ $case['type'] }}<br>
            CFA No. {{ $case['cfa_no'] }}
          </td>
        </tr>
      </table>

      <h3 style="text-align: center; letter-spacing: .08em; margin: 30px 0 18px; font-size: 18px;">CERTIFICATION TO FILE ACTION</h3>

      <p>This is to certify that:</p>
      @if ($case['reason'] === 'respondent_absent')
        {{-- RA 7160 Sec. 412: the respondent ignored the summons, so the complainant may go to court. --}}
        @php
          $servedOn = $case['served_at'] ? ' on '.$case['served_at'] : '';
          $hearingOn = $case['hearing_date'] ? ' at the hearing on '.$case['hearing_date'] : '';
        @endphp
        <p>1. The respondent, <strong>{{ $case['respondent'] }}</strong>, was duly summoned{{ $servedOn }}
          but willfully failed or refused to appear{{ $hearingOn }} without justifiable reason.</p>
        <p>2. Therefore, the corresponding complaint for the dispute may now be filed in court or with the
          appropriate government office. The respondent is barred from filing any counterclaim arising from this complaint.</p>
      @elseif ($case['reason'] === 'no_settlement')
        <p>1. There has been a personal confrontation between the parties before the Punong Barangay and the
          Pangkat ng Tagapagkasundo, but mediation and conciliation failed and no settlement was reached.</p>
        <p>2. Therefore, the corresponding complaint for the dispute may now be filed in court or with the
          appropriate government office.</p>
      @else
        {{-- CFAs issued before a reason was recorded. --}}
        <p>1. There has been a personal confrontation between the parties before the Punong Barangay or the
          Pangkat ng Tagapagkasundo, but mediation and conciliation failed and no settlement was reached.</p>
        <p>2. Therefore, the corresponding complaint for the dispute may now be filed in court or with the
          appropriate government office.</p>
      @endif

      <p>Issued this {{ $case['issued'] }}.</p>

      {{-- After the Pangkat fails, its secretary certifies and its chairman attests. --}}
      @if ($case['reason'] === 'no_settlement' && $case['pangkat_chairman'])
        <div class="sign">
          <div>
            <div class="name">&nbsp;</div>
            Pangkat Secretary
          </div>
          <div>
            <div class="name">{{ strtoupper($case['pangkat_chairman']) }}</div>
            Pangkat Chairman
          </div>
        </div>
      @else
        <div class="sign">
          <div>
            <div class="name">&nbsp;</div>
            Lupon Secretary
          </div>
          <div>
            <div class="name">{{ strtoupper($case['captain']) }}</div>
            Punong Barangay / Lupon Chairman
          </div>
        </div>
      @endif
    </div>
  </div>

</body>
</html>
