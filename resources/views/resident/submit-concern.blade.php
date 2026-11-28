{{--
    Concern form for signed-in residents (guests use public/report.blade.php).
    Posts to POST /concerns, the same route the public form uses, so the report shows
    on the admin Concerns page, on My reports, and on /check-status.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Submit a concern'])
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    .step { padding: 22px 24px; }
    .step + .step { border-top: 1px solid var(--line); }
    .step-h { display: flex; align-items: center; gap: 10px; margin: 0 0 16px; font-size: 16px; font-weight: 700; }
    .step-n { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 50%;
              background: var(--blue-bg); color: var(--blue); font-size: 13px; font-weight: 700; font-variant-numeric: tabular-nums; flex-shrink: 0; }

    .cats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; }
    .cat-option .btn-check + label {
      position: relative; width: 100%; height: 100%; margin: 0; cursor: pointer; display: flex; align-items: center; gap: 8px;
      padding: 12px; border: 1px solid var(--line-strong); border-radius: var(--radius-sm);
      background: var(--surface); color: var(--ink-2); font-size: 14px; font-weight: 600;
    }
    .cat-option .btn-check + label i { font-size: 18px; color: var(--blue); }
    .cat-option .btn-check + label:hover { background: var(--surface-2); }
    /* Picked: blue border, light blue tint and a check mark in the corner */
    .cat-option .btn-check:checked + label { border-color: var(--brand); background: var(--blue-bg); color: var(--ink); box-shadow: inset 0 0 0 1px var(--brand); }
    .cat-option .btn-check:checked + label::after {
      content: ''; position: absolute; top: -7px; right: -7px; width: 20px; height: 20px; border-radius: 50%;
      background: var(--brand) url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='m6 10 3 3 5-6'/%3e%3c/svg%3e") center / 14px no-repeat;
      box-shadow: 0 0 0 2px var(--surface);
    }
    .cat-option .btn-check:focus-visible + label { outline: 2px solid var(--focus); outline-offset: 2px; }

    .drop {
      display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: var(--radius-sm);
      border: 1px dashed var(--line-strong); background: var(--surface-2); color: var(--ink-2); font-size: 15px; cursor: pointer;
    }
    button.drop { font: inherit; }
    button.drop:hover { border-color: var(--ink-2); }
    .drop.is-invalid { border-color: var(--bad); border-style: solid; }
    .drop i { font-size: 22px; color: var(--muted); }
    .camera-panel { background: #000; border-radius: var(--radius-sm); overflow: hidden; margin-top: 12px; }
    .camera-panel video { width: 100%; display: block; max-height: 22rem; object-fit: cover; }
    #locationMap { height: 240px; border-radius: var(--radius-sm); border: 1px solid var(--line); overflow: hidden; }

    .check-row { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; border: 1px solid var(--line); border-radius: var(--radius-sm); cursor: pointer; margin: 0; }
    .check-row + .check-row, .check-row + .field-error + .check-row { margin-top: 10px; }
    .check-row .form-check-input { margin-top: 3px; flex-shrink: 0; }
    .check-row strong { display: block; font-size: 14.5px; font-weight: 600; }
    .submit-bar { padding: 18px 24px; border-top: 1px solid var(--line); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    @media (max-width: 767.98px) {
      .step, .submit-bar { padding: 18px 16px; }
      .cats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .submit-bar .btn { width: 100%; }
    }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page page-narrow">
      <header class="page-head">
        <div>
          <h1>Submit a concern</h1>
          <p class="lead">Tell the barangay about a problem in your area. You can follow it in <a href="{{ url('/my-reports') }}">My reports</a>.</p>
        </div>
      </header>

      <form action="{{ route('concerns.store') }}" method="POST" enctype="multipart/form-data" id="concernForm" class="panel" novalidate>
        @csrf

        {{-- Honeypot spam trap: submissions with this filled in are ignored --}}
        <input type="text" name="website" id="website" autocomplete="off" tabindex="-1"
               style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;" aria-hidden="true">

        <fieldset class="step">
          <legend class="step-h"><span class="step-n">1</span>What kind of problem is it?</legend>
          <div class="cats">
            @foreach (['Crime/Safety', 'Environment', 'Infrastructure', 'Water Supply', 'Streetlights', 'Noise', 'Neighbor Dispute', 'Other'] as $cat)
              @php $icon = \App\Support\Look::concern($cat)[1]; @endphp
              <div class="cat-option">
                <input type="radio" class="btn-check" name="category" id="cat-{{ Str::slug($cat) }}" value="{{ $cat }}" required autocomplete="off">
                {{-- The value stays "Neighbor Dispute" (the form script and the server use it); the card just says "Dispute" --}}
                <label for="cat-{{ Str::slug($cat) }}"><i class="ti {{ $icon }}"></i>{{ $cat === 'Neighbor Dispute' ? 'Dispute' : $cat }}</label>
              </div>
            @endforeach
          </div>
          <p id="catError" class="d-none field-error">Choose a category.</p>

          {{-- Crime/Safety only --}}
          <div id="hotlineWarning" class="d-none notice notice-danger mt-3">
            <i class="ti ti-alert-triangle"></i>
            <span>If this is happening now or someone is in danger, @include('partials.emergency-call'). This form notifies barangay officials but is not an emergency response.</span>
          </div>
          {{-- Neighbor Dispute only --}}
          <div id="disputeNote" class="d-none notice mt-3">
            <i class="ti ti-info-circle"></i>
            <span>Officials review your report first. If the dispute needs mediation, you'll be asked to come to the barangay hall to give a statement and sign a blotter entry. Sending this form does not file a blotter by itself.</span>
          </div>
        </fieldset>

        <fieldset class="step">
          <legend class="step-h"><span class="step-n">2</span>What happened?</legend>
          <div class="mb-3">
            <label class="form-label" for="title">Short title</label>
            <input type="text" id="title" name="title" maxlength="80" class="form-control" placeholder="Broken streetlight on Rizal St.">
            <p id="titleError" class="d-none field-error">Add a short title.</p>
          </div>
          <div>
            <div class="d-flex justify-content-between align-items-baseline">
              <label class="form-label" for="description">Details</label>
              <span class="hint num"><span id="charCount">0</span>/900</span>
            </div>
            <textarea id="description" name="description" rows="4" maxlength="900" class="form-control"
                      placeholder="What happened, where exactly, when, and who is involved."></textarea>
            <p id="descError" class="d-none field-error">Describe the concern.</p>
          </div>
        </fieldset>

        <fieldset class="step">
          <legend class="step-h"><span class="step-n">3</span>Where is it?</legend>
          <div class="mb-3">
            <label class="form-label" for="purok">Purok</label>
            <select id="purok" name="purok" class="form-select">
              <option value="" selected disabled>Choose a purok</option>
              @foreach (config('pabarang.puroks') as $p)
                <option>{{ $p }}</option>
              @endforeach
            </select>
            <p id="purokError" class="d-none field-error">Choose a purok.</p>
          </div>
          <label class="form-label">Exact spot</label>
          <div class="drop" id="locationDrop" style="cursor:default;">
            <button type="button" id="useLocationBtn" class="btn btn-quiet btn-sm">
              <i class="ti ti-current-location me-1"></i>Use my location
            </button>
            <span id="locationText" class="hint" aria-live="polite">No location yet.</span>
          </div>
          <input type="hidden" name="latitude" id="latitudeInput">
          <input type="hidden" name="longitude" id="longitudeInput">
          <input type="hidden" name="location_accuracy" id="accuracyInput">
          <input type="hidden" name="location_adjusted" id="adjustedInput" value="0">
          {{-- Appears once a location is found: drag the pin to the exact spot --}}
          <div id="locationMap" class="d-none mt-2"></div>
          <p id="locationMissing" class="d-none field-error">Tap "Use my location" so officials know where this is.</p>
        </fieldset>

        <fieldset class="step position-relative">
          <legend class="step-h"><span class="step-n">4</span>Add a photo</legend>
          {{-- Phones and tablets: taken live with the camera (or their own camera app as a fallback).
               Computers: choose or drop a photo file (set up in the script below). --}}
          <button type="button" id="evidenceDrop" class="drop w-100 text-start">
            <i class="ti ti-camera"></i>
            <span><span id="fileLabel">Take a photo</span><span id="photoHint" class="hint d-block">Required. Taken with your camera, up to 10 MB.</span></span>
          </button>
          <input type="file" id="evidenceUpload" name="evidence" accept="image/jpeg,image/png,image/webp" capture="environment"
                 style="position:absolute;opacity:0;width:1px;height:1px;pointer-events:none;" tabindex="-1">
          <div id="cameraPanel" class="camera-panel d-none">
            <video id="cameraVideo" autoplay playsinline muted></video>
            @include('partials.camera-controls')
          </div>
          <canvas id="cameraCanvas" class="d-none"></canvas>
          <p id="cameraNote" class="d-none field-error"></p>
          <p id="fileError" class="d-none field-error">That photo is over 10 MB. Please take it again.</p>
          <p id="fileTypeError" class="d-none field-error">The photo must be a JPG, PNG or WebP image. Please take it again.</p>
          <p id="fileMissing" class="d-none field-error">A photo is required.</p>
          <img id="previewImg" alt="Photo preview" class="d-none rounded-2 mt-3" style="max-height:11rem;">
        </fieldset>

        <fieldset class="step">
          <legend class="step-h"><span class="step-n">5</span>Privacy</legend>
          <label class="check-row">
            <input type="checkbox" name="hide_name" class="form-check-input">
            <span><strong>Hide my name</strong><span class="hint">Officials see the report as anonymous and it isn't linked to your account. Keep the tracking code to follow it on Check Status.</span></span>
          </label>
          <label class="check-row">
            <input type="checkbox" id="dataConsent" name="data_consent" class="form-check-input">
            <span class="hint">
              I agree to Barangay Alejal processing this information under the
              <a href="https://privacy.gov.ph/data-privacy-act/" target="_blank" rel="noopener">Data Privacy Act (RA 10173)</a>.
              @include('partials.photo-check-consent')
            </span>
          </label>
          <p id="consentError" class="d-none field-error">Tick the box to continue.</p>
        </fieldset>

        <div class="submit-bar">
          <span class="hint">Officials are notified as soon as you send this.</span>
          <button type="submit" class="btn btn-primary btn-lg">Send concern</button>
        </div>
      </form>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @include('partials.location-picker-script')
  <script>
    const $ = id => document.getElementById(id);

    document.querySelectorAll('input[name="category"]').forEach(radio =>
      radio.addEventListener('change', function () {
        $('hotlineWarning').classList.toggle('d-none', this.value !== 'Crime/Safety');
        $('disputeNote').classList.toggle('d-none', this.value !== 'Neighbor Dispute');
        $('catError').classList.add('d-none');
      })
    );
    $('description').addEventListener('input', function () { $('charCount').textContent = this.value.length; });

    // Location: see partials/location-picker-script (several GPS readings, draggable pin)

    // ---- Photo evidence: phones and tablets take it with the camera; computers choose a photo file (same as the Report page) ----
    const evidenceInput = $('evidenceUpload');
    const cameraPanel = $('cameraPanel'), cameraVideo = $('cameraVideo'), cameraCanvas = $('cameraCanvas'), cameraNote = $('cameraNote');
    // iPads report a desktop browser, so a touch screen with a coarse pointer also counts as a phone
    const isPhone = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent)
      || (navigator.maxTouchPoints > 1 && window.matchMedia('(pointer: coarse)').matches);
    const PHOTO_TEXT = isPhone
      ? { idle: 'Tap to take a photo', done: 'Photo taken. Tap to retake.' }
      : { idle: 'Click to choose a photo, or drop it here', done: 'Photo added. Click to choose another.' };
    if (!isPhone) {
      evidenceInput.removeAttribute('capture');
      $('evidenceDrop').querySelector('.ti-camera').className = 'ti ti-photo-up';
      $('fileLabel').textContent = 'Choose a photo';
      $('photoHint').textContent = 'Required. JPG, PNG or WebP, up to 10 MB. You can also drop it here.';
      $('fileError').textContent = 'That photo is over 10 MB. Please choose another.';
      $('fileTypeError').textContent = 'The photo must be a JPG, PNG or WebP image. Please choose another.';

      // Drag a photo from the computer onto the box
      ['dragenter', 'dragover'].forEach(type => $('evidenceDrop').addEventListener(type, e => {
        e.preventDefault();
        $('evidenceDrop').style.borderColor = 'var(--brand)';
      }));
      $('evidenceDrop').addEventListener('dragleave', () => { $('evidenceDrop').style.borderColor = ''; });
      $('evidenceDrop').addEventListener('drop', e => {
        e.preventDefault();
        $('evidenceDrop').style.borderColor = '';
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const transfer = new DataTransfer();
        transfer.items.add(file);
        evidenceInput.files = transfer.files;
        applyEvidence(file);
      });
    }
    let cameraStream = null;
    let cameraFlipped = false;         // never flipped unless the resident taps Flip
    let cameraFacing = 'environment';  // back camera first

    function stopTracks() {
      if (cameraStream) { cameraStream.getTracks().forEach(t => t.stop()); cameraStream = null; }
      cameraVideo.srcObject = null;
    }
    function stopCamera() { stopTracks(); cameraPanel.classList.add('d-none'); }

    // Checks the photo, then shows it and clears the error messages
    function applyEvidence(file) {
      const okType = ['image/jpeg', 'image/png', 'image/webp'].includes(file.type);
      const okSize = file.size <= 10 * 1024 * 1024;
      $('fileTypeError').classList.toggle('d-none', okType);
      $('fileError').classList.toggle('d-none', !okType || okSize);
      if (!okType || !okSize) {
        evidenceInput.value = '';
        $('previewImg').classList.add('d-none');
        $('fileLabel').textContent = PHOTO_TEXT.idle;
        return;
      }
      $('fileMissing').classList.add('d-none');
      $('evidenceDrop').classList.remove('is-invalid');
      $('fileLabel').textContent = PHOTO_TEXT.done;
      const reader = new FileReader();
      reader.onload = e => { $('previewImg').src = e.target.result; $('previewImg').classList.remove('d-none'); };
      reader.readAsDataURL(file);
    }

    // If the live camera can't start, phones use their own camera app instead.
    // (Computers never get here: they choose a photo file instead.)
    function cameraFallback(message) {
      if (/Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) { evidenceInput.click(); return; }
      cameraNote.textContent = message;
      cameraNote.classList.remove('d-none');
    }

    // Switch only shows on touch devices with two or more cameras
    async function updateSwitchButton() {
      let show = false;
      try {
        const isTouch = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent) || navigator.maxTouchPoints > 1;
        if (isTouch) show = (await navigator.mediaDevices.enumerateDevices()).filter(d => d.kind === 'videoinput').length > 1;
      } catch (err) {}
      $('cameraSwitchBtn').classList.toggle('d-none', !show);
    }

    async function startCamera() {
      cameraStream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: { ideal: cameraFacing }, width: { ideal: 1280 } }, audio: false
      });
      cameraVideo.srcObject = cameraStream;
      cameraVideo.style.transform = cameraFlipped ? 'scaleX(-1)' : 'none';
      cameraPanel.classList.remove('d-none');
      updateSwitchButton();
    }

    $('evidenceDrop').addEventListener('click', async function () {
      stopCamera();
      cameraNote.classList.add('d-none');
      // Computers: pick a photo file instead of using the webcam
      if (!isPhone) { evidenceInput.click(); return; }
      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        cameraFallback('The camera is not available here. Open this page over https on a device with a camera.');
        return;
      }
      try {
        await startCamera();
        cameraPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
      } catch (err) {
        cameraFallback('Could not open the camera. Allow camera access in your browser and try again.');
      }
    });

    $('cameraSwitchBtn').addEventListener('click', async function () {
      const previous = cameraFacing;
      cameraFacing = cameraFacing === 'environment' ? 'user' : 'environment';
      cameraFlipped = false;
      stopTracks();
      try { await startCamera(); }
      catch (err) {
        cameraFacing = previous;
        try { await startCamera(); } catch (e2) { stopCamera(); }
        cameraNote.textContent = 'Could not switch the camera.';
        cameraNote.classList.remove('d-none');
      }
    });

    $('shutterBtn').addEventListener('click', function () {
      const w = cameraVideo.videoWidth, h = cameraVideo.videoHeight;
      if (!w || !h) return;
      // Longest side at most 1600px keeps the file well under 5MB
      const scale = Math.min(1, 1600 / Math.max(w, h));
      cameraCanvas.width = Math.round(w * scale);
      cameraCanvas.height = Math.round(h * scale);
      const ctx = cameraCanvas.getContext('2d');
      if (cameraFlipped) { ctx.translate(cameraCanvas.width, 0); ctx.scale(-1, 1); }
      ctx.drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);
      cameraCanvas.toBlob(function (blob) {
        if (!blob) return;
        const file = new File([blob], 'evidence-' + Date.now() + '.jpg', { type: 'image/jpeg' });
        const transfer = new DataTransfer();
        transfer.items.add(file);
        evidenceInput.files = transfer.files;
        stopCamera();
        applyEvidence(file);
      }, 'image/jpeg', 0.85);
    });

    $('cameraFlipBtn').addEventListener('click', function () {
      cameraFlipped = !cameraFlipped;
      cameraVideo.style.transform = cameraFlipped ? 'scaleX(-1)' : 'none';
    });
    $('cameraCancelBtn').addEventListener('click', stopCamera);
    window.addEventListener('pagehide', stopCamera);

    // Only used when a phone falls back to its own camera app
    evidenceInput.addEventListener('change', function () { if (this.files[0]) applyEvidence(this.files[0]); });

    // Clear inline errors as the resident fixes each field
    [['title', 'titleError'], ['description', 'descError'], ['purok', 'purokError'], ['dataConsent', 'consentError']].forEach(([f, e]) => {
      $(f).addEventListener('input', () => { $(e).classList.add('d-none'); $(f).classList.remove('is-invalid'); });
      $(f).addEventListener('change', () => { $(e).classList.add('d-none'); $(f).classList.remove('is-invalid'); });
    });

    $('concernForm').addEventListener('submit', function (e) {
      e.preventDefault();
      if ($('website').value !== '') return; // honeypot: bot

      const cat = document.querySelector('input[name="category"]:checked');
      const checks = [
        [!cat, 'catError', document.querySelector('.cat-option')],
        [!$('title').value.trim(), 'titleError', $('title')],
        [!$('description').value.trim(), 'descError', $('description')],
        [!$('purok').value, 'purokError', $('purok')],
        [!($('latitudeInput').value && $('longitudeInput').value), 'locationMissing', $('locationDrop')],
        [!$('evidenceUpload').files.length, 'fileMissing', $('evidenceDrop')],
        [!$('dataConsent').checked, 'consentError', $('dataConsent')],
      ];
      let firstBad = null;
      checks.forEach(([bad, errId, el]) => {
        if (!bad) return;
        $(errId).classList.remove('d-none');
        if (el.classList.contains('drop')) el.classList.add('is-invalid');
        else if (el.tagName !== 'DIV') el.classList.add('is-invalid');
        firstBad = firstBad || el;
      });
      if (firstBad) {
        firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (firstBad.focus && firstBad.tagName !== 'DIV' && !firstBad.classList.contains('drop')) firstBad.focus({ preventScroll: true });
        return;
      }

      const form = this;
      const btn = form.querySelector('button[type="submit"]');
      const btnLabel = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Submitting...';

      // The server has one description field and no Neighbor Dispute category,
      // so the title goes in front of the description and disputes are filed as Other.
      const isDispute = cat.value === 'Neighbor Dispute';
      const title = $('title').value.trim();
      const text = (isDispute ? '[Neighbor dispute] ' : '') + title + ' - ' + $('description').value.trim();
      const hideName = document.querySelector('input[name="hide_name"]').checked;

      const data = new FormData(form);
      data.set('category', isDispute ? 'Other' : cat.value);
      data.set('description', text);
      data.delete('title');
      data.delete('hide_name');
      if (hideName) data.set('anonymous', '1');

      fetch(form.action, { method: 'POST', body: data, headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
        .then(async res => {
          const body = await res.json().catch(() => ({}));
          if (!res.ok) {
            if (res.status === 419) throw new Error('This page was open too long and expired. Reload the page and send your concern again.');
            if (res.status === 429) throw new Error('Too many reports were sent in a short time. Wait a minute, then try again.');
            throw new Error(body.errors
              ? Object.values(body.errors).flat().join('\n')
              : (body.message || 'Something went wrong. Please try again.'));
          }
          return body;
        })
        .then(body => {
          const code = body.tracking_code;

          // Anonymous reports are not linked to the account (Step 5), so show the code on Check Status
          window.location.href = hideName
            ? "{{ url('/check-status') }}?code=" + encodeURIComponent(code)
            : "{{ url('/my-reports') }}?filed=" + encodeURIComponent(code);
        })
        .catch(err => {
          // A TypeError means the request never reached the server (signal dropped mid-upload)
          alert(err instanceof TypeError
            ? @json(__('Your concern could not be sent because the connection was lost. Check your signal, then press Submit again.'))
            : err.message);
          btn.disabled = false;
          btn.textContent = btnLabel;
        });
    });
  </script>

</body>
</html>
