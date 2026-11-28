@php
  /** @var \App\Models\Resident|null $resident  Set by Resident\PortalController@profile */
  $residentName  = $resident
      ? trim(collect([$resident->first_name, $resident->middle_name, $resident->last_name])->filter()->implode(' '))
      : session('resident.full_name', 'Resident');
  $residentEmail = $resident?->email ?? session('resident.email', '');
  $status = $resident?->status ?? 'approved';
  [$statusText, $statusTag] = [
      'approved' => ['Verified resident', 'approved'],
      'pending'  => ['Waiting for approval', 'pending'],
      'rejected' => ['Not approved', 'rejected'],
  ][$status] ?? ['Verified resident', 'approved'];

  // Profile details are read-only. Changes go through a correction request that staff approve.
  $sectionLook = ['Personal details' => ['blue', 'ti-user'], 'Contact' => ['blue', 'ti-address-book'], 'Account' => ['blue', 'ti-shield-check']];
  $sections = [
    'Personal details' => [
      'Full name' => $residentName,
      'Civil status' => $resident?->civil_status,
      'Purok' => $resident?->purok,
      'Address' => $resident?->address,
    ],
    'Contact' => [
      'Email' => $residentEmail,
      'Mobile number' => $resident?->contact,
      'Emergency contact' => $resident?->emergency_contact,
    ],
    'Account' => [
      'Resident ID' => $resident?->resident_no,
      'Verified on' => $resident?->approved_at?->format('F j, Y'),
      'ID on file' => $resident?->id_type ?: 'Valid ID',
    ],
  ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Profile'])
  <style>
    .who { display: flex; align-items: center; gap: 16px; }
    .who .avatar { width: 64px; height: 64px; font-size: 24px; background: var(--navy); color: #fff; border: 0; }
    .who h1 { font-size: 1.6rem; }
    .panel .panel-head + .panel-pad { padding-top: 18px; }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page page-narrow">
      <header class="page-head">
        <div class="who">
          <span class="avatar">{{ mb_strtoupper(mb_substr($residentName, 0, 1)) }}</span>
          <div>
            <h1>{{ $residentName }}</h1>
            <span class="tag tag-{{ $statusTag }} mt-1">@if ($status === 'approved')<i class="ti ti-check"></i>@endif{{ $statusText }}</span>
          </div>
        </div>
      </header>

      @foreach ($sections as $heading => $rows)
        <section class="panel">
          <div class="panel-head"><h2><span class="glyph c-{{ $sectionLook[$heading][0] }}"><i class="ti {{ $sectionLook[$heading][1] }}"></i></span>{{ $heading }}</h2></div>
          <div class="panel-pad">
            <dl class="summary">
              @foreach ($rows as $label => $value)
                <div><dt>{{ $label }}</dt><dd>@if (filled($value)){{ $value }}@else<span class="not-set">Not on file</span>@endif</dd></div>
              @endforeach
            </dl>
            @if ($heading === 'Account')
              <p class="hint mt-3 mb-0"><i class="ti ti-lock"></i> Your ID photo is only visible to barangay staff.</p>
            @endif
          </div>
        </section>
      @endforeach

      <section class="panel">
        <div class="panel-head"><h2><span class="glyph c-blue"><i class="ti ti-edit"></i></span>{{ __('Need to correct something?') }}</h2></div>
        <div class="panel-pad">
          <p class="mb-2">{{ __('Only barangay staff can change your details, so no one else can edit your record.') }}</p>
          <p class="hint mb-0">{{ __('Visit the barangay hall with a valid ID and proof of the change (for example, a marriage certificate for a new surname). Staff will update your record.') }}</p>
        </div>
      </section>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
