<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.favicon')
  <meta charset="UTF-8">
  <title>Manage Concerns - Tugon Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.51.0/dist/tabler-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root {
      --ref-blue: #007F94; --ref-navy-text: #13292F; --ref-gray-text: #6A7476;
      --ref-bg: #F5F6FA; --ref-border: #E2E8E9; --ref-red: #D64545;
    }
    body { font-family: 'Host Grotesk', 'Segoe UI', Arial, sans-serif; color: var(--ref-navy-text); background: var(--ref-bg); margin: 0; }

    .admin-layout { display: flex; min-height: 100vh; }
    .admin-sidebar { width: 250px; background: #13292F; padding: 24px 18px; flex-shrink: 0; }
    .admin-sidebar .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 30px; padding: 0 6px; }
    .admin-sidebar .brand-logo-lg { width: 34px; height: 34px; border-radius: 50%; background: var(--ref-blue); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; }
    .admin-sidebar .brand-name { color: #fff; font-size: 15px; font-weight: 700; }
    .sidebar-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #6D8891; padding: 10px 12px 6px; }
    .sidebar-link { display: flex; align-items: center; gap: 10px; color: #BACFD6; text-decoration: none; padding: 10px 12px; border-radius: 8px; font-size: 14px; margin-bottom: 2px; }
    .sidebar-link i { font-size: 17px; }
    .sidebar-link:hover { background: rgba(255,255,255,0.06); color: #fff; }
    .sidebar-link.active { background: var(--ref-blue); color: #fff; }

    .admin-main { flex: 1; padding: 28px 36px; }
    .admin-topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
    .admin-topbar h4 { font-weight: 800; margin: 0; }
    .admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--ref-blue); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 13px; }

    /* Stat strip */
    .stat-strip { display: flex; gap: 14px; margin-bottom: 22px; }
    .stat-mini { background: #fff; border: 1px solid var(--ref-border); border-radius: 12px; padding: 14px 18px; flex: 1; }
    .stat-mini .stat-number { font-size: 22px; font-weight: 800; }
    .stat-mini .stat-label { font-size: 11.5px; color: var(--ref-gray-text); }

    /* Filter bar */
    .filter-bar { background: #fff; border: 1px solid var(--ref-border); border-radius: 12px; padding: 14px 18px; margin-bottom: 18px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .filter-bar select, .filter-bar input { font-size: 13px; }

    /* Concern cards */
    .concern-card {
      background: #fff; border: 1px solid var(--ref-border); border-radius: 12px;
      padding: 16px 18px; margin-bottom: 10px; display: flex; align-items: center; gap: 14px;
      border-left: 4px solid var(--ref-border); cursor: pointer;
    }
    .concern-card:hover { box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    .concern-card.urgent-border { border-left-color: var(--ref-red); }
    .concern-card.normal-border { border-left-color: var(--ref-blue); }

    .concern-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; background: var(--ref-bg); }
    .concern-title { font-size: 14.5px; font-weight: 700; }
    .concern-meta { font-size: 12px; color: var(--ref-gray-text); }

    .badge-pill { font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 10px; white-space: nowrap; }
    .badge-anon { background: #EDEDED; color: #555; }
    .badge-verified { background: #E1F5E4; color: #1E7A34; }

    /* Photo check (Step 8) */
    .badge-photo { background: #FDF1D8; color: #92650C; }
    .badge-photo-kept { background: #3A2A0C; color: #F5D58A; }
    .photo-check { border: 1px solid var(--ref-border); border-radius: 10px; padding: 12px 14px; margin-top: 10px; font-size: 13px; }
    .photo-check.is-flagged { border-color: #F3DFA7; background: #FFFBF1; }
    .photo-check ul { margin: 6px 0 0; padding-left: 18px; }
    .photo-check li { margin-bottom: 3px; }
    .photo-check .sev { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; margin-right: 4px; }
    .photo-check .sev-strong { color: var(--ref-red); }
    .photo-check .sev-medium { color: #92650C; }
    .photo-check .sev-weak, .photo-check .sev-info { color: var(--ref-gray-text); }
    .photo-check .src { font-size: 11px; color: var(--ref-gray-text); }
    .evidence-wrap { position: relative; }
    .evidence-wrap.is-sensitive #modalEvidenceImg { filter: blur(24px); }
    .sensitive-cover { position: absolute; inset: 0; border-radius: 8px; background: rgba(13,26,30,.92); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; cursor: pointer; font-size: 13px; text-align: center; padding: 12px; }

    .status-pill { font-size: 11.5px; font-weight: 600; padding: 4px 11px; border-radius: 10px; white-space: nowrap; }
    .status-pending-pill { background: #FDF1D8; color: #92650C; }
    .status-progress-pill { background: #E4EFEE; color: #006B68; }
    .status-resolved-pill { background: #E1F5E4; color: #1E7A34; }
    .status-blotter-pill { background: #F0E8FB; color: #6B3FA0; }
    .status-rejected-pill { background: #FDE8E8; color: #9B2226; }

    /* Modal */
    .timeline-item { position: relative; padding-left: 26px; padding-bottom: 16px; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item::before { content: ''; position: absolute; left: 4px; top: 4px; width: 9px; height: 9px; border-radius: 50%; background: var(--ref-blue); }
    .timeline-item::after { content: ''; position: absolute; left: 8px; top: 13px; bottom: 0; width: 2px; background: var(--ref-border); }
    .timeline-item:last-child::after { display: none; }
    .timeline-label { font-size: 13px; font-weight: 600; }
    .timeline-date { font-size: 11.5px; color: var(--ref-gray-text); }

    .modal-section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--ref-gray-text); margin: 18px 0 8px; }
    .modal-section-label:first-of-type { margin-top: 0; }
    .meta-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .meta-chip { display: inline-flex; align-items: center; gap: 5px; font-size: 12.5px; padding: 4px 10px; border-radius: 999px; background: var(--ref-bg); border: 1px solid var(--ref-border); color: var(--ref-navy-text); }
    .meta-chip i { font-size: 14px; color: var(--ref-gray-text); }
    .meta-chip.is-ref { font-weight: 700; letter-spacing: .02em; }
    .info-block { background: var(--ref-bg); border-radius: 10px; padding: 12px 14px; flex: 1; }
    .info-block .modal-section-label { margin: 0 0 6px; display: flex; align-items: center; gap: 6px; }
    .info-text { font-size: 14px; margin: 0; white-space: pre-line; word-break: break-word; }
    .label-note { font-weight: 400; text-transform: none; letter-spacing: 0; color: var(--ref-gray-text); }
    .manage-block { border: 1px solid var(--ref-border); border-radius: 10px; padding: 14px 16px; margin-top: 12px; }
    .manage-block .modal-section-label { margin-top: 0; }    /* Whole photo visible (no cropping); click opens it full size */
    #modalEvidenceImg { display: block; width: 100%; max-height: 360px; object-fit: contain; background: #F3F7F8; border-radius: 8px; }
    #modalEvidenceOpen[href] { cursor: zoom-in; }

    /* Convert-to-blotter modal */
    .source-box { background: var(--ref-bg); border-radius: 10px; padding: 14px 16px; font-size: 13.5px; }
    .source-box .src-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--ref-gray-text); margin-top: 12px; }
    .source-box .src-label:first-child { margin-top: 0; }
    .convert-form .form-label { font-size: 12.5px; font-weight: 600; margin-bottom: 4px; }
    .convert-form .form-block { border: 1px solid var(--ref-border); border-radius: 10px; padding: 14px 16px; }
    .convert-form .form-section { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--ref-navy-text); margin: 0 0 12px; }
    .convert-form .step { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; background: var(--ref-blue); color: #fff; font-size: 11px; }
    .convert-form .section-toggle { font-size: 12.5px; font-weight: 500; text-transform: none; letter-spacing: 0; color: var(--ref-gray-text); }
    .convert-form .check-callout { background: #FFFBF1; border: 1px solid #F3DFA7; border-radius: 8px; padding: 8px 10px 8px 34px; font-size: 13px; font-weight: 600; }
    .source-sticky { display: flex; flex-direction: column; height: 100%; }
    .source-sticky > .guide-box:last-child { flex: 1; }
    .guide-box { border: 1px solid var(--ref-border); border-radius: 10px; padding: 12px 14px; font-size: 12.5px; color: var(--ref-navy-text); }
    .guide-steps { margin: 0; padding-left: 18px; }
    .guide-steps li { margin-bottom: 6px; }
    .guide-steps li:last-child { margin-bottom: 0; }
    .guide-refs { display: flex; flex-direction: column; gap: 8px; border-top: 1px solid var(--ref-border); padding-top: 10px; }
    .guide-refs .tag { display: inline-block; font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 10px; margin-right: 4px; background: #E1F5E4; color: #1E7A34; }
    .guide-refs .tag-red { background: #FDE8E8; color: var(--ref-red); }
    .guide-refs .tag-purple { background: #F0E8FB; color: #6B3FA0; }
    .source-head { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: var(--ref-blue); margin-bottom: 10px; }
    .rule-note { display: flex; gap: 8px; font-size: 12px; color: var(--ref-gray-text); background: var(--ref-bg); border-radius: 8px; padding: 8px 10px; }
    .rule-note i { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
  </style>
</head>
<body>

  @php
    $captain = config('pabarang.captain_name');

    // Real officials and tanods from admin > Officials, for "Assign to" and "Recorded by"
    $staffOptions = [];
    try {
        $staffOptions = \App\Models\Official::whereIn('group', ['council', 'tanod'])->ordered()->get()
            ->map(fn ($o) => $o->name . ' (' . $o->position . ')')->all();
    } catch (\Throwable $e) {}
    if ($staffOptions === []) {
        $staffOptions = [$captain . ' (Punong Barangay)'];
    }
  @endphp

  <div class="admin-layout">

    @include('partials.admin-sidebar')


    <!-- Main content -->
    <div class="admin-main">

      <div class="admin-topbar">
        <h4>Manage Concerns</h4>
        @include('partials.admin-user')
      </div>

      <div class="stat-strip">
        <div class="stat-mini"><div class="stat-number" id="cntTotal">{{ $counts['total'] }}</div><div class="stat-label">Total</div></div>
        <div class="stat-mini"><div class="stat-number" id="cntPending">{{ $counts['pending'] }}</div><div class="stat-label">Pending</div></div>
        <div class="stat-mini"><div class="stat-number" id="cntProgress">{{ $counts['progress'] }}</div><div class="stat-label">In Progress</div></div>
        <div class="stat-mini"><div class="stat-number" id="cntResolved">{{ $counts['resolved'] }}</div><div class="stat-label">Resolved</div></div>
        <div class="stat-mini"><div class="stat-number" id="cntRejected">{{ $counts['rejected'] }}</div><div class="stat-label">Rejected</div></div>
        <div class="stat-mini"><div class="stat-number" id="cntPhotos" style="color:#92650C;">{{ $counts['photos_to_review'] ?? 0 }}</div><div class="stat-label">Photos to review</div></div>
      </div>

      <div class="filter-bar">
        <select class="form-select form-select-sm" style="width: auto;" id="fStatus">
          <option value="">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="progress">In Progress</option>
          <option value="resolved">Resolved</option>
          <option value="rejected">Rejected</option>
          <option value="blotter">Converted to Blotter</option>
        </select>
        <select class="form-select form-select-sm" style="width: auto;" id="fCat">
          <option value="">All Categories</option>
          <option>Crime/Safety</option>
          <option>Environment</option>
          <option>Infrastructure</option>
          <option>Streetlights</option>
          <option>Noise</option>
          <option>Water Supply</option>
          <option>Other</option>
        </select>
        <select class="form-select form-select-sm" style="width: auto;" id="fZone">
          <option value="">All Puroks</option>
          @foreach (config('pabarang.puroks') as $purok)
            <option>{{ $purok }}</option>
          @endforeach
        </select>
        <select class="form-select form-select-sm" style="width: auto;" id="fPhoto">
          <option value="">All Photos</option>
          <option value="review">Flagged photos to review</option>
          <option value="flagged">All flagged photos</option>
          <option value="ai">Possibly AI-generated</option>
        </select>
        <input type="text" class="form-control form-control-sm" id="fSearch" placeholder="Search reference #..." style="width: 200px;">
      </div>

      {{-- Contact info is for admin follow-up only; the name is never stored for anonymous reports. --}}
      @php
        $statusLabels = ['pending' => 'Pending', 'progress' => 'In Progress', 'resolved' => 'Resolved', 'rejected' => 'Rejected', 'blotter' => 'Blotter'];
      @endphp

      <div id="concernList">
      @foreach ($concerns as $c)
        <div class="concern-card {{ $c['cat'] === 'Crime/Safety' ? 'urgent-border' : 'normal-border' }}"
             data-bs-toggle="modal" data-bs-target="#concernModal"
             data-ref="{{ $c['ref'] }}" data-title="{{ $c['title'] }}" data-cat="{{ $c['cat'] }}" data-zone="{{ $c['zone'] }}"
             data-reporter="{{ $c['reporter'] }}" data-contact="{{ $c['contact'] }}"
             data-status="{{ $c['status'] }}" data-assigned="{{ $c['assigned'] }}"
             data-internal="{{ $c['internal'] }}" data-public="{{ $c['public'] }}"
             data-blotter="{{ $c['blotter'] }}" data-evidence="{{ $c['evidence'] }}"
             data-desc="{{ $c['desc'] }}" data-filed="{{ $c['filed'] }}"
             data-photo="{{ json_encode($c['photo'] ?? []) }}"
             data-story="{{ json_encode($c['story'] ?? []) }}">
          <div class="concern-icon"><i class="ti {{ $c['icon'] }}" style="color:{{ $c['color'] }};"></i></div>
          <div class="flex-grow-1">
            <div class="concern-title">{{ $c['title'] }}</div>
            <div class="concern-meta">{{ $c['ref'] }} · {{ $c['cat'] }} · {{ $c['zone'] }} · Filed {{ $c['filed'] }}</div>
          </div>
          @if ($c['reporter'] === 'Anonymous')
            <span class="badge-pill badge-anon">Anonymous</span>
          @endif
          {{-- Filled by refreshCard() from data-photo --}}
          <span class="badge-pill pbadge d-none"></span>
          <span class="status-pill status-{{ $c['status'] }}-pill spill">{{ $c['status'] === 'blotter' ? 'Blotter ' . $c['blotter'] : ($statusLabels[$c['status']] ?? 'Pending') }}</span>
        </div>
      @endforeach
      </div>

      <div id="emptyMsg" class="text-center py-5 {{ count($concerns) ? 'd-none' : '' }}" style="color: var(--ref-gray-text); font-size: 14px;">
        {{ count($concerns) ? 'No concerns match your filters.' : 'No concerns have been submitted yet.' }}
      </div>

    </div>
  </div>

  <!-- One shared modal, filled in from the card that was clicked -->
  <div class="modal fade" id="concernModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Concern Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
            <div class="meta-chips" id="modalMeta"></div>
            <span class="badge-pill" id="modalReporterBadge"></span>
          </div>

          <div class="row g-3">
          <div class="col-md-7 d-flex flex-column gap-3">
            <div class="info-block">
              <div class="modal-section-label"><i class="ti ti-align-left"></i> Description</div>
              <p class="info-text" id="modalDesc"></p>
            </div>
            <div class="info-block">
              <div class="modal-section-label"><i class="ti ti-address-book"></i> Contact Info</div>
              <p class="info-text" id="modalContact"></p>
              <div class="label-note mt-1" style="font-size:11.5px;">Optional, from the reporter. For follow-up only, never shown publicly.</div>
            </div>
          </div>

          <div class="col-md-5">
          <div class="modal-section-label">Photo Evidence</div>
          <div class="evidence-wrap" id="evidenceWrap">
            <a id="modalEvidenceOpen" target="_blank" rel="noopener" title="Open full size"><img id="modalEvidenceImg" src="{{ asset('images/no-photo.svg') }}" alt="Evidence"></a>
            <div class="sensitive-cover d-none" id="sensitiveCover" role="button" tabindex="0">
              <i class="ti ti-eye-off fs-4"></i>
              <span id="sensitiveText">This photo may show sensitive content.</span>
              <span style="font-size:12px; opacity:.8;">Click to show</span>
            </div>
          </div>

          {{-- Photo check result (Step 8). Never rejects a report; officials decide. --}}
          <div class="photo-check" id="photoCheck">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div><strong>Photo check:</strong> <span id="photoStatus"></span></div>
              <span class="src" id="photoSource"></span>
            </div>
            <ul id="photoFlags" class="d-none"></ul>
            <div id="photoReviewLine" class="src mt-2 d-none"></div>
            <div class="d-flex gap-2 mt-2 d-none" id="photoReviewBtns">
              <button type="button" class="btn btn-sm btn-outline-success" id="photoOkBtn"><i class="ti ti-check"></i> Photo is OK</button>
              <button type="button" class="btn btn-sm btn-outline-warning" id="photoKeepBtn"><i class="ti ti-flag"></i> Keep flag</button>
            </div>
          </div>
          </div>
          </div>

          {{-- Actions: grouped into a compact grid so short controls share a row --}}
          <div class="manage-block">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="modal-section-label">Status</div>
                <select class="form-select form-select-sm" id="modalStatusSelect">
                  <option value="pending">Pending</option>
                  <option value="progress">In Progress</option>
                  <option value="resolved">Resolved</option>
                  <option value="rejected">Rejected (prank, duplicate or not a barangay matter)</option>
                  <option value="blotter" disabled>Converted to Blotter</option>
                </select>
              </div>
              <div class="col-md-6">
                <div class="modal-section-label">Assign To</div>
                <select class="form-select form-select-sm" id="modalAssign">
                  <option value="" selected>Select an official/tanod</option>
                  @foreach ($staffOptions as $staff)
                    <option>{{ $staff }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="row g-3 mt-0">
              <div class="col-md-6">
                <div class="modal-section-label">Internal Notes <span class="label-note">(not visible to resident)</span></div>
                <textarea class="form-control form-control-sm" rows="3" id="modalInternal" maxlength="1000" placeholder="Notes for other officials only..."></textarea>
              </div>
              <div class="col-md-6">
                <div class="modal-section-label">Public Update <span class="label-note">(visible to the resident)</span></div>
                <textarea class="form-control form-control-sm" rows="3" id="modalPublicUpdate" maxlength="500" placeholder="Message the resident will see on their status timeline..."></textarea>
                <button type="button" class="btn btn-link btn-sm p-0 mt-1" style="font-size:12.5px;" id="inviteBtn">Use "please visit the barangay hall" message</button>
              </div>
            </div>
          </div>

          <div class="manage-block d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <div class="flex-grow-1" style="min-width: 240px;">
              <div class="modal-section-label mb-1">Blotter</div>
              <p class="mb-0" style="font-size: 12.5px; color: var(--ref-gray-text);" id="convertHint"></p>
            </div>
            <button type="button" class="btn btn-sm flex-shrink-0" style="border: 1px solid var(--ref-blue); color: var(--ref-blue);" id="convertBtn">
              <i class="ti ti-clipboard-text"></i> Convert to Blotter Report
            </button>
          </div>

          {{-- "Fixed in Alejal" on the public home page. Only the note and the fix photo are public. --}}
          <div class="manage-block">
          <div class="modal-section-label">Home Page Story <span class="label-note">(public, resolved reports only)</span></div>
          <div id="storyBox" class="story-box">
            <label class="d-flex align-items-start gap-2 mb-2" style="font-size:13.5px;cursor:pointer;">
              <input type="checkbox" class="form-check-input mt-1" id="storyPublic">
              <span>Show on the Tugon home page under <strong>Fixed in Alejal</strong>. Residents see the category, purok,
                dates, your note and the fix photo, never the reporter's name, description or photo.</span>
            </label>
            <input type="text" class="form-control form-control-sm mb-2" id="storyNote" maxlength="160"
                   placeholder="One public line, e.g. Replaced the bulb and repaired the wiring.">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <label class="btn btn-sm btn-outline-secondary mb-0" for="storyPhoto"><i class="ti ti-photo"></i> Add photo of the fix</label>
              <input type="file" id="storyPhoto" accept="image/jpeg,image/png,image/webp" class="d-none">
              <span id="storyPhotoName" style="font-size:12.5px;color:var(--ref-gray-text);"></span>
              <button type="button" class="btn btn-link btn-sm p-0 text-danger d-none" id="storyPhotoRemove">Remove photo</button>
            </div>
            <img id="storyPhotoPreview" alt="" class="d-none mt-2 rounded" style="max-height:110px;">
            <p id="storyHint" class="mb-0 mt-2" style="font-size:12.5px;color:var(--ref-gray-text);"></p>
          </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-sm" style="background: var(--ref-blue); color: #fff;" id="saveBtn">Save Changes</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Convert to Blotter. The officer types the entry from the complainant's
       statement; the resident's report on the left is for reference only. -->
  <div class="modal fade" id="convertModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <form id="convertForm" class="convert-form">
          <div class="modal-header">
            <h5 class="modal-title">Convert to Blotter Report</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-4">

              <div class="col-lg-4">
                <div class="source-sticky">
                  <div class="source-box">
                    <div class="source-head"><i class="ti ti-file-search"></i> Reference only</div>
                    <div class="src-label">Concern on file</div>
                    <div class="fw-bold" id="srcTitle"></div>
                    <div style="font-size: 12px; color: var(--ref-gray-text);" id="srcMeta"></div>
                    <div class="src-label">Reported by</div>
                    <div id="srcReporter"></div>
                    <div class="src-label">Contact</div>
                    <div id="srcContact"></div>
                    <div class="src-label">Resident's description</div>
                    <div id="srcDesc" style="white-space: pre-line; word-break: break-word;"></div>
                  </div>
                  <div class="rule-note mt-2">
                    <i class="ti ti-info-circle"></i>
                    <span>Write the blotter entry in your own words from the complainant's statement at the barangay hall. The report above is only a reference.</span>
                  </div>

                  <div class="guide-box mt-3">
                    <div class="source-head"><i class="ti ti-list-check"></i> Before you record</div>
                    <ol class="guide-steps">
                      <li>Check the complainant's valid ID against the name you type.</li>
                      <li>Take the statement in order: what happened, when, where and who.</li>
                      <li>Write facts only. Leave out opinions and conclusions of guilt.</li>
                      <li>Read the entry back to the complainant, then have them sign it.</li>
                    </ol>
                  </div>

                  <div class="guide-box mt-3">
                    <div class="source-head"><i class="ti ti-scale"></i> Mediation or referral?</div>
                    <p class="mb-2">Mediation covers disputes between residents of the same barangay (or adjoining barangays) where there is a private offended party and the offense carries no more than 1 year imprisonment or a Php 5,000 fine.</p>
                    <p class="mb-2">Anything else is recorded and referred. Violence against a woman or her child (RA 9262) is never mediated.</p>
                    <div class="guide-refs">
                      <div><span class="tag">Mediation</span> Neighbor, boundary, debt, noise, minor property disputes</div>
                      <div><span class="tag tag-red">Refer to PNP</span> Offenses above the mediation limit, or with no private offended party</div>
                      <div><span class="tag tag-purple">WCPD / BCPC</span> VAWC cases and children in conflict with the law</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-8 d-flex flex-column gap-3">
                <div class="form-block">
                <div class="form-section"><span class="step">1</span> Incident</div>
                <div class="row g-2 mb-2">
                  <div class="col-md-3"><label class="form-label">Date</label><input type="date" class="form-control form-control-sm" id="cvDate" required></div>
                  <div class="col-md-3"><label class="form-label">Time</label><input type="time" class="form-control form-control-sm" id="cvTime" required></div>
                  <div class="col-md-6"><label class="form-label">Place</label><input type="text" class="form-control form-control-sm" id="cvPlace" placeholder="Address or landmark" required></div>
                </div>
                <div class="mb-2">
                  <label class="form-label">Type of incident</label>
                  <select class="form-select form-select-sm" id="cvType" required>
                    <option value="" selected disabled>Select type</option>
                    <option>Boundary Dispute</option>
                    <option>Verbal Altercation</option>
                    <option>Physical Injury</option>
                    <option>Property Damage</option>
                    <option>Theft</option>
                    <option>Threats / Harassment</option>
                    <option>Debt / Financial Dispute</option>
                    <option>Noise Disturbance</option>
                    <option>Family / Domestic Dispute</option>
                    <option>Other</option>
                  </select>
                </div>
                <div id="vawcNote" class="alert alert-warning py-2 d-none" style="font-size: 12.5px;">
                  If this involves violence or threats against a woman or her child, it falls under RA 9262 (VAWC) and is not subject to mediation. Refer it to the Women and Children Protection Desk and ask the Punong Barangay about a Barangay Protection Order.
                </div>
                <div>
                  <label class="form-label">Narrative</label>
                  <textarea class="form-control form-control-sm" rows="4" id="cvNarrative" placeholder="What happened, in order, as told by the complainant. State facts only, no conclusions of guilt." required></textarea>
                </div>
                </div>

                <div class="form-block">
                <div class="form-section"><span class="step">2</span> Complainant</div>
                <div class="row g-2 mb-2">
                  <div class="col-md-6"><label class="form-label">Full name</label><input type="text" class="form-control form-control-sm" id="cvCompName" required></div>
                  <div class="col-md-2"><label class="form-label">Age</label><input type="number" min="0" class="form-control form-control-sm" id="cvCompAge" required></div>
                  <div class="col-md-4">
                    <label class="form-label">Civil status</label>
                    <select class="form-select form-select-sm" id="cvCompCivil" required>
                      <option value="" selected disabled>Select</option>
                      <option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option>
                    </select>
                  </div>
                </div>
                <div class="row g-2 mb-2">
                  <div class="col-md-6"><label class="form-label">Address</label><input type="text" class="form-control form-control-sm" id="cvCompAddress" required></div>
                  <div class="col-md-3"><label class="form-label">Contact no. <span class="text-muted fw-normal">(optional)</span></label><input type="tel" class="form-control form-control-sm" id="cvCompContact"></div>
                  <div class="col-md-3"><label class="form-label">Email <span class="text-muted fw-normal">(optional)</span></label><input type="email" class="form-control form-control-sm" id="cvCompEmail" maxlength="255" title="For the Notice of Hearing"></div>
                </div>
                <div class="form-text mb-2" style="font-size: 12px;">Ask the complainant for these details and check a valid ID. The email is used for the Notice of Hearing.</div>
                <div class="form-check check-callout mb-0">
                  <input class="form-check-input" type="checkbox" id="cvAppeared" required>
                  <label class="form-check-label" for="cvAppeared">Complainant appeared in person and signed the blotter entry</label>
                </div>
                </div>

                <div class="form-block">
                <div class="form-section justify-content-between">
                  <span class="d-flex align-items-center gap-2"><span class="step">3</span> Respondent</span>
                  <span class="form-check mb-0 section-toggle">
                    <input class="form-check-input" type="checkbox" id="cvUnknown">
                    <label class="form-check-label" for="cvUnknown">Identity unknown</label>
                  </span>
                </div>
                <div class="row g-2" id="cvRespFields">
                  <div class="col-md-4"><label class="form-label">Full name</label><input type="text" class="form-control form-control-sm" id="cvRespName" required></div>
                  <div class="col-md-5"><label class="form-label">Address <span class="text-muted fw-normal">(if known)</span></label><input type="text" class="form-control form-control-sm" id="cvRespAddress"></div>
                  <div class="col-md-3"><label class="form-label">Email <span class="text-muted fw-normal">(optional)</span></label><input type="email" class="form-control form-control-sm" id="cvRespEmail" maxlength="255" title="For the Summons copy"></div>
                </div>
                <div class="mt-2">
                  <label class="form-label">Witnesses <span class="text-muted fw-normal">(optional)</span></label>
                  <input type="text" class="form-control form-control-sm" id="cvWitnesses" placeholder="Names, separated by commas">
                </div>
                </div>

                <div class="form-block">
                <div class="form-section"><span class="step">4</span> Recording</div>
                <div class="row g-2 mb-2">
                  <div class="col-md-6">
                    <label class="form-label">Recorded by</label>
                    <select class="form-select form-select-sm" id="cvRecordedBy" required>
                      <option value="" selected disabled>Select officer</option>
                      @foreach ($staffOptions as $staff)
                        <option>{{ $staff }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Action taken</label>
                    <select class="form-select form-select-sm" id="cvAction" required>
                      <option value="" selected disabled>Select action</option>
                      <option value="mediation">For mediation (Katarungang Pambarangay)</option>
                      <option value="record">Record only, no action requested</option>
                      <option value="pnp">Refer to PNP / prosecutor</option>
                      <option value="vawc">Refer to Women and Children Protection Desk</option>
                      <option value="bcpc">Refer to BCPC / MSWDO (child in conflict with the law)</option>
                    </select>
                  </div>
                </div>
                <div class="form-text mt-0" style="font-size: 12px;">Not sure which action? See <strong>Mediation or referral?</strong> on the left.</div>
                </div>
              </div>

            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-sm" style="background: var(--ref-blue); color: #fff;">Record in Blotter</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 2000;">
    <div class="toast align-items-center text-bg-dark border-0" id="appToast" role="status" aria-live="polite" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body" id="toastMsg"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const $ = id => document.getElementById(id);
    let activeCard = null;
    // Only the Punong Barangay and Secretary record blotter entries (the server checks this too).
    const CAN_CONVERT = {{ in_array($me['role'] ?? '', ['captain', 'secretary'], true) ? 'true' : 'false' }};
    function toast(msg, linkText) {
      const body = $('toastMsg');
      body.textContent = msg;
      if (linkText) {
        const a = document.createElement('a');
        a.href = "{{ url('/admin/blotters') }}";
        a.textContent = linkText;
        a.className = 'text-white fw-bold ms-2';
        body.appendChild(a);
      }
      bootstrap.Toast.getOrCreateInstance($('appToast')).show();
    }
    function fmtTime(t) {
      const [h, m] = t.split(':').map(Number);
      return (h % 12 || 12) + ':' + String(m).padStart(2, '0') + ' ' + (h >= 12 ? 'PM' : 'AM');
    }
    function fmtDate(d) {
      return new Date(d + 'T00:00').toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    const STATUS_LABELS = { pending: 'Pending', progress: 'In Progress', resolved: 'Resolved', rejected: 'Rejected' };
    const PLACEHOLDER_IMG = '{{ asset('images/no-photo.svg') }}';

    // Re-draw one card's badges from its data-* attributes
    function refreshCard(card) {
      const d = card.dataset;
      const pill = card.querySelector('.spill');
      pill.className = 'status-pill spill status-' + d.status + '-pill';
      pill.textContent = d.status === 'blotter' ? 'Blotter ' + d.blotter : (STATUS_LABELS[d.status] || 'Pending');

      // Photo check badge: shown while a flagged photo waits for review, or after "Keep flag"
      const p = photoOf(card), pb = card.querySelector('.pbadge');
      const show = p.status === 'flagged' && p.review !== 'ok';
      const ai = isAiFlagged(p);
      pb.className = 'badge-pill pbadge ' + (p.review === 'kept' ? 'badge-photo-kept' : 'badge-photo') + (show ? '' : ' d-none');
      pb.innerHTML = '<i class="ti ' + (ai ? 'ti-robot' : 'ti-photo-exclamation') + '"></i> ';
      pb.append(ai ? (p.review === 'kept' ? 'AI image (flag kept)' : 'Possibly AI image')
                   : (p.review === 'kept' ? 'Photo flag kept' : 'Photo flagged'));
      pb.title = (p.flags || []).filter(f => f.severity !== 'info').map(f => f.label).join('\n');
    }

    // ---- Photo check (Step 8) ----
    // Flag codes meaning "possibly AI-generated" (same list as BasicPhotoChecker::AI_CODES)
    const AI_CODES = @json(\App\Support\PhotoCheck\BasicPhotoChecker::AI_CODES);
    function isAiFlagged(p) {
      return p.status === 'flagged' && (p.flags || []).some(f => AI_CODES.includes(f.code));
    }
    function photoOf(card) {
      try { return JSON.parse(card.dataset.photo || '{}'); } catch (e) { return {}; }
    }
    const PHOTO_STATUS = {
      pending: 'Not checked yet', clear: 'No problems found', flagged: 'Flagged for review', error: 'Could not be checked'
    };
    const PHOTO_SOURCE = {
      'basic': 'Basic checks', 'basic+ai': 'Basic + AI checks', 'basic+ai_failed': 'Basic checks (AI check failed)'
    };
    const SEV_LABEL = { strong: 'Strong', medium: 'Check', weak: 'Hint', info: 'Note' };

    function renderPhoto(card) {
      const p = photoOf(card);
      const flagged = p.status === 'flagged';
      $('photoCheck').classList.toggle('is-flagged', flagged && p.review !== 'ok');
      $('photoStatus').textContent = PHOTO_STATUS[p.status] || PHOTO_STATUS.pending;
      $('photoSource').textContent = PHOTO_SOURCE[p.source] || '';

      const list = $('photoFlags');
      list.innerHTML = '';
      (p.flags || []).forEach(f => {
        const li = document.createElement('li');
        const sev = document.createElement('span');
        sev.className = 'sev sev-' + f.severity;
        sev.textContent = (SEV_LABEL[f.severity] || '') + (f.source === 'ai' ? ' · AI' : '');
        li.append(sev, f.label);
        (f.related || []).forEach(code => {
          const a = document.createElement('a');
          a.href = '#';
          a.className = 'ms-1';
          a.textContent = code;
          a.addEventListener('click', e => {
            e.preventDefault();
            $('fSearch').value = code; $('fPhoto').value = '';
            bootstrap.Modal.getInstance($('concernModal')).hide();
            applyFilters();
          });
          li.append(' ', a);
        });
        list.appendChild(li);
      });
      list.classList.toggle('d-none', !(p.flags || []).length);

      const line = $('photoReviewLine');
      line.textContent = p.review
        ? (p.review === 'ok' ? 'Marked OK' : 'Flag kept') + ' by ' + (p.reviewed_by || 'an official') + (p.reviewed_at ? ', ' + p.reviewed_at : '')
        : '';
      line.classList.toggle('d-none', !p.review);
      $('photoReviewBtns').classList.toggle('d-none', !flagged);
      $('photoOkBtn').classList.toggle('active', p.review === 'ok');
      $('photoKeepBtn').classList.toggle('active', p.review === 'kept');

      // Nudity or gore found by the AI check: covered until the official clicks
      const sensitive = !!p.sensitive && !!card.dataset.evidence;
      $('evidenceWrap').classList.toggle('is-sensitive', sensitive);
      $('sensitiveCover').classList.toggle('d-none', !sensitive);
      const sf = (p.flags || []).find(f => f.code === 'sensitive');
      $('sensitiveText').textContent = sf ? sf.label.replace(' (blurred for admins)', '') + '.' : 'This photo may show sensitive content.';
    }
    function revealPhoto() {
      $('evidenceWrap').classList.remove('is-sensitive');
      $('sensitiveCover').classList.add('d-none');
    }
    $('sensitiveCover').addEventListener('click', revealPhoto);
    $('sensitiveCover').addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); revealPhoto(); } });

    async function reviewPhoto(decision, btn) {
      if (!activeCard) return;
      btn.disabled = true;
      try {
        const res = await fetch("{{ url('/admin/concerns') }}/" + encodeURIComponent(activeCard.dataset.ref) + '/photo-review', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                     'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
          body: JSON.stringify({ decision })
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) { toast(data.message || 'Could not save the photo review.'); return; }
        activeCard.dataset.photo = JSON.stringify(data.photo);
        refreshCard(activeCard); renderPhoto(activeCard); recount(); applyFilters();
        toast(data.message);
      } catch (e) {
        toast('Could not reach the server. Check your connection and try again.');
      } finally {
        btn.disabled = false;
      }
    }
    $('photoOkBtn').addEventListener('click', function () { reviewPhoto('ok', this); });
    $('photoKeepBtn').addEventListener('click', function () { reviewPhoto('kept', this); });

    // Stat strip + filters work on the cards already on the page
    const cards = () => Array.from(document.querySelectorAll('.concern-card'));
    function recount() {
      const c = cards();
      const n = f => c.filter(f).length;
      $('cntTotal').textContent = c.length;
      $('cntPending').textContent = n(x => x.dataset.status === 'pending');
      $('cntProgress').textContent = n(x => x.dataset.status === 'progress' || x.dataset.status === 'blotter');
      $('cntResolved').textContent = n(x => x.dataset.status === 'resolved');
      $('cntRejected').textContent = n(x => x.dataset.status === 'rejected');
      $('cntPhotos').textContent = n(x => { const p = photoOf(x); return p.status === 'flagged' && !p.review; });
    }
    function applyFilters() {
      const st = $('fStatus').value, cat = $('fCat').value, zone = $('fZone').value, ph = $('fPhoto').value;
      const q = $('fSearch').value.trim().toUpperCase();
      let shown = 0;
      cards().forEach(card => {
        const d = card.dataset;
        const p = photoOf(card);
        const photoOk = !ph || (ph === 'ai' ? isAiFlagged(p) : (p.status === 'flagged' && (ph === 'flagged' || !p.review)));
        const ok = (!st || d.status === st) && (!cat || d.cat === cat) && (!zone || d.zone === zone) && (!q || d.ref.includes(q)) && photoOk;
        card.classList.toggle('d-none', !ok);
        if (ok) shown++;
      });
      $('emptyMsg').textContent = cards().length ? 'No concerns match your filters.' : 'No concerns have been submitted yet.';
      $('emptyMsg').classList.toggle('d-none', shown > 0);
    }
    ['fStatus', 'fCat', 'fZone', 'fPhoto'].forEach(id => $(id).addEventListener('change', applyFilters));
    $('fSearch').addEventListener('input', applyFilters);

    // Draw the photo badges, and open with "Flagged photos to review" when the
    // dashboard link adds ?photo=review
    cards().forEach(refreshCard);
    const qRef = new URLSearchParams(location.search).get('q');
    if (qRef) { $('fSearch').value = qRef.toUpperCase(); applyFilters(); }
    if (new URLSearchParams(location.search).get('photo') === 'review') {
      $('fPhoto').value = 'review';
      applyFilters();
    }

    // Saves to the server. Returns true on success. Updates the card that is open.
    async function saveConcern(ref, payload) {
      try {
        const res = await fetch("{{ url('/admin/concerns') }}/" + encodeURIComponent(ref), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify(payload)
        });
        if (res.status === 401) { toast('Your session expired. Please log in again.'); return false; }
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          const first = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Could not save.');
          toast(first);
          return false;
        }
        const c = data.concern, d = activeCard.dataset;
        d.status = c.status; d.assigned = c.assigned;
        d.internal = c.internal; d.public = c.public; d.blotter = c.blotter;
        if (c.photo) d.photo = JSON.stringify(c.photo);
        if (c.story) d.story = JSON.stringify(c.story);
        refreshCard(activeCard);
        recount();
        applyFilters();
        return true;
      } catch (e) {
        toast('Could not reach the server. Check your connection and try again.');
        return false;
      }
    }

    $('saveBtn').addEventListener('click', async function () {
      if (!activeCard) return;
      // Same rule as the server: the resident must be told why their report was rejected
      if ($('modalStatusSelect').value === 'rejected' && !$('modalPublicUpdate').value.trim()) {
        toast('Write the reason for rejecting this report in the Public Update, so the resident knows why.');
        $('modalPublicUpdate').focus();
        return;
      }
      this.disabled = true;
      const ok = await saveConcern(activeCard.dataset.ref, {
        status: $('modalStatusSelect').value,
        assigned_to: $('modalAssign').value || null,
        internal_notes: $('modalInternal').value.trim() || null,
        public_update: $('modalPublicUpdate').value.trim() || null
      });
      const storyOk = ok ? await saveStory(activeCard) : false;
      this.disabled = false;
      if (ok && storyOk) {
        bootstrap.Modal.getInstance($('concernModal')).hide();
        toast('Changes saved.');
      }
    });

    // ---- Home page story ("Fixed in Alejal") ----
    let storyDirty = false, storyFile = null, storyRemove = false;
    function storyOf(card) { try { return JSON.parse(card.dataset.story || '{}'); } catch (e) { return {}; } }
    function syncStoryState(status) {
      const resolved = (status || $('modalStatusSelect').value) === 'resolved';
      $('storyPublic').disabled = !resolved;
      if (!resolved) $('storyPublic').checked = false;
      $('storyBox').style.opacity = resolved ? '1' : '.6';
      $('storyHint').textContent = resolved
        ? 'Saved together with Save Changes.'
        : 'Set the status to Resolved to show this report on the home page.';
    }
    function showStoryPhoto(src) {
      $('storyPhotoPreview').src = src || '';
      $('storyPhotoPreview').classList.toggle('d-none', !src);
      $('storyPhotoRemove').classList.toggle('d-none', !src);
    }
    // Runs before the main "fill the modal" listener below, so read the clicked card from the event
    $('concernModal').addEventListener('show.bs.modal', function (event) {
      const card = event.relatedTarget;
      if (!card || !card.dataset) return;
      const s = storyOf(card);
      storyDirty = false; storyFile = null; storyRemove = false;
      $('storyPublic').checked = !!s.public;
      $('storyNote').value = s.note || '';
      $('storyPhoto').value = '';
      $('storyPhotoName').textContent = '';
      showStoryPhoto(s.photo || '');
      syncStoryState(card.dataset.status);
    });
    $('modalStatusSelect').addEventListener('change', function () {
      syncStoryState();
      // Moving away from Resolved takes the story off the home page (the server does the same)
      if (this.value !== 'resolved') storyDirty = false;
    });
    $('storyPublic').addEventListener('change', () => { storyDirty = true; });
    $('storyNote').addEventListener('input', () => { storyDirty = true; });
    $('storyPhoto').addEventListener('change', function () {
      const f = this.files[0];
      if (!f) return;
      if (f.size > 5 * 1024 * 1024) { toast('That photo is over 5MB. Please pick a smaller one.'); this.value = ''; return; }
      storyFile = f; storyRemove = false; storyDirty = true;
      $('storyPhotoName').textContent = f.name;
      const r = new FileReader();
      r.onload = e => showStoryPhoto(e.target.result);
      r.readAsDataURL(f);
    });
    $('storyPhotoRemove').addEventListener('click', function () {
      storyFile = null; storyRemove = true; storyDirty = true;
      $('storyPhoto').value = ''; $('storyPhotoName').textContent = '';
      showStoryPhoto('');
    });

    // Sends the story only when something in it changed. Returns true when there is nothing to save or it saved.
    async function saveStory(card) {
      if (!storyDirty) return true;
      const body = new FormData();
      body.append('story_public', $('storyPublic').checked && !$('storyPublic').disabled ? '1' : '0');
      body.append('story_note', $('storyNote').value.trim());
      if (storyFile) body.append('story_photo', storyFile);
      if (storyRemove) body.append('remove_photo', '1');
      try {
        const res = await fetch("{{ url('/admin/concerns') }}/" + encodeURIComponent(card.dataset.ref) + '/story', {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
          body
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          toast(data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Could not save the home page story.'));
          return false;
        }
        card.dataset.story = JSON.stringify(data.story);
        storyDirty = false; storyFile = null; storyRemove = false;
        return true;
      } catch (e) {
        toast('Could not reach the server to save the home page story.');
        return false;
      }
    }

    // Fill the shared concern modal from the clicked card's data-* attributes
    $('concernModal').addEventListener('show.bs.modal', function (event) {
      const card = event.relatedTarget;
      activeCard = card;

      $('modalTitle').textContent = card.dataset.title;
      // Reference, category, purok and filed date as small chips
      $('modalMeta').replaceChildren(...[
        ['ti-hash', card.dataset.ref, 'is-ref'],
        ['ti-tag', card.dataset.cat],
        ['ti-map-pin', card.dataset.zone],
        ['ti-calendar', 'Filed ' + card.dataset.filed],
      ].map(([icon, text, extra]) => {
        const chip = document.createElement('span');
        chip.className = 'meta-chip ' + (extra || '');
        const i = document.createElement('i');
        i.className = 'ti ' + icon;
        chip.append(i, document.createTextNode(text));
        return chip;
      }));
      $('modalDesc').textContent = card.dataset.desc;
      $('modalContact').textContent = card.dataset.contact
        ? card.dataset.contact
        : (card.dataset.reporter === 'Anonymous' ? 'Not provided (anonymous report; follow up through a Public Update)' : 'Not provided');
      $('modalStatusSelect').value = card.dataset.status;
      $('modalEvidenceImg').src = card.dataset.evidence || PLACEHOLDER_IMG;
      if (card.dataset.evidence) { $('modalEvidenceOpen').href = card.dataset.evidence; } else { $('modalEvidenceOpen').removeAttribute('href'); }
      renderPhoto(card);
      // Keep an assignee who is no longer on the officials list, so saving does not clear it
      const assigned = card.dataset.assigned || '';
      if (assigned && ![...$('modalAssign').options].some(o => o.value === assigned)) {
        $('modalAssign').add(new Option(assigned, assigned));
      }
      $('modalAssign').value = assigned;
      $('modalInternal').value = card.dataset.internal || '';
      $('modalPublicUpdate').value = card.dataset.public || '';

      const badge = $('modalReporterBadge');
      if (card.dataset.reporter === 'Anonymous') {
        badge.textContent = 'Anonymous';
        badge.className = 'badge-pill badge-anon';
      } else {
        badge.textContent = card.dataset.reporter;
        badge.className = 'badge-pill badge-verified';
      }

      // A blotter entry needs a named complainant who signs it, so anonymous reports can't be converted.
      const anon = card.dataset.reporter === 'Anonymous';
      const done = card.dataset.blotter;
      const resolved = card.dataset.status === 'resolved';
      const rejected = card.dataset.status === 'rejected';
      $('convertBtn').disabled = anon || !!done || resolved || rejected || !CAN_CONVERT;
      $('convertHint').textContent = done
        ? `Already recorded as ${done}. Follow it up in Blotter Reports.`
        : anon
          ? 'Anonymous reports cannot be recorded in the blotter. A blotter entry needs a named complainant who signs it at the barangay hall.'
          : resolved
            ? 'This concern is already resolved.'
            : rejected
            ? 'This concern was rejected. Set it back to Pending first if it needs a blotter entry.'
            : !CAN_CONVERT
            ? 'Only the Punong Barangay or the Secretary can record a blotter entry.'
            : 'Use this when the concern is a dispute or incident that needs mediation, a referral, or an official record. You will type the blotter entry yourself.';
    });

    $('inviteBtn').addEventListener('click', () => {
      $('modalPublicUpdate').value = 'Your report needs to be recorded at the barangay hall. Please visit with a valid ID so an officer can take your statement.';
    });

    // Close the concern modal, then open the blotter form
    $('convertBtn').addEventListener('click', () => {
      const concernEl = $('concernModal');
      concernEl.addEventListener('hidden.bs.modal', () => {
        bootstrap.Modal.getOrCreateInstance($('convertModal')).show();
      }, { once: true });
      bootstrap.Modal.getInstance(concernEl).hide();
    });

    $('convertModal').addEventListener('show.bs.modal', () => {
      const d = activeCard.dataset;
      $('convertForm').reset();
      $('cvRespFields').classList.remove('d-none');
      $('cvRespName').required = true;
      $('vawcNote').classList.add('d-none');

      $('srcTitle').textContent = d.title;
      $('srcMeta').textContent = `${d.ref} · ${d.cat} · ${d.zone} · Filed ${d.filed}`;
      $('srcReporter').textContent = d.reporter;
      $('srcContact').textContent = d.contact || 'Not provided';
      $('srcDesc').textContent = d.desc;
    });

    $('cvType').addEventListener('change', function () {
      $('vawcNote').classList.toggle('d-none', this.value !== 'Family / Domestic Dispute');
    });
    $('cvUnknown').addEventListener('change', function () {
      $('cvRespFields').classList.toggle('d-none', this.checked);
      $('cvRespName').required = !this.checked;
    });

    $('convertForm').addEventListener('submit', async function (e) {
      e.preventDefault();
      const d = activeCard.dataset;
      const unknown = $('cvUnknown').checked;
      const action = $('cvAction').value;
      const respAddr = $('cvRespAddress').value.trim();
      const contact = $('cvCompContact').value.trim();
      const compInfo = [$('cvCompAge').value && ($('cvCompAge').value + ' yrs old'), $('cvCompCivil').value, $('cvCompAddress').value.trim(), contact].filter(Boolean).join(' · ');
      let ref;
      try {
        const res = await fetch("{{ url('/admin/concerns') }}/" + encodeURIComponent(d.ref) + '/blotter', { method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
          body: JSON.stringify({ action, type: $('cvType').value, complainant: $('cvCompName').value.trim(), complainant_info: compInfo,
            complainant_email: $('cvCompEmail').value.trim() || null,
            respondent: unknown ? 'Unknown person' : $('cvRespName').value.trim(), respondent_info: unknown ? '' : respAddr,
            respondent_email: unknown ? null : ($('cvRespEmail').value.trim() || null),
            narrative: $('cvNarrative').value.trim(), incident: fmtDate($('cvDate').value) + ', ' + fmtTime($('cvTime').value),
            place: $('cvPlace').value.trim(), witnesses: $('cvWitnesses').value.trim(), recorded_by: $('cvRecordedBy').value.trim() }) });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) { toast(data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Could not save the blotter.')); return; }
        ref = data.blotter_ref;
        const c = data.concern;
        d.status = c.status; d.assigned = c.assigned;
        d.internal = c.internal; d.public = c.public; d.blotter = c.blotter;
        refreshCard(activeCard); recount(); applyFilters();
      } catch (err) { toast('Could not reach the server.'); return; }

      bootstrap.Modal.getInstance($('convertModal')).hide();
      toast(d.ref + ' recorded as ' + ref + '.', 'View in Blotter Reports');
    });
  </script>
  <link href="{{ asset('css/pabarang.css') }}?v={{ @filemtime(public_path('css/pabarang.css')) }}" rel="stylesheet">
</body>
</html>