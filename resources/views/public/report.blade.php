{{-- Report a Concern: the public form (no login). Layout: layouts/public. --}}
@extends('layouts.public')

@section('title', 'Report a Concern')
@section('description', 'Report a concern or incident to Barangay Alejal. No account needed; you get a tracking code to follow it.')

@section('content')
    @php
        // Barangay emergency team: hotline plus the status officials set on the admin dashboard
        $team = \App\Support\EmergencyTeam::current();
    @endphp

    <section class="hero-bg page-hero position-relative overflow-hidden">
        <div class="container position-relative hero-inner">
            <div class="hero-copy">
                <h1>{{ __('Report a concern') }}</h1>
                <p class="hero-lede mb-0">
                    {{ __('Tell the barangay what happened and where. Officials are notified right away, and you get a tracking code to follow your report. No account needed.') }}
                </p>
                <div class="page-jump">
                    <a href="{{ url('/check-status') }}"><i class="ti ti-file-search" aria-hidden="true"></i> {{ __('Already reported? Check status') }}</a>
                    <a href="tel:{{ \App\Support\EmergencyTeam::dialNumber() }}"><i class="ti ti-phone-call" aria-hidden="true"></i> {{ __('Emergency') }}: {{ \App\Support\EmergencyTeam::displayNumber() }}</a>
                </div>
            </div>
        </div>
    </section>

        <section id="report" class="pt-4 pb-5 section-py-bottom position-relative" style="background:var(--ink);">
        <div class="container position-relative">
            <div class="row g-4">
                {{-- form --}}
                <div class="col-lg-8">
                    <form action="{{ route('concerns.store') }}" method="POST" enctype="multipart/form-data" id="concernForm" novalidate
                          class="card-flat shadow-soft p-4 p-sm-5 position-relative">
                        @csrf

                        {{-- Honeypot spam trap --}}
                        <input type="text" name="website" id="website" autocomplete="off" tabindex="-1"
                               class="position-absolute" style="left:-9999px;width:1px;height:1px;opacity:0;" aria-hidden="true">

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-white">{{ __('Category') }}</label>
                            <div class="row g-2 category-pill">
                                @foreach (['Crime/Safety' => 'ti-shield', 'Environment' => 'ti-leaf', 'Infrastructure' => 'ti-building', 'Water Supply' => 'ti-droplet', 'Streetlights' => 'ti-bulb', 'Noise' => 'ti-volume-off', 'Other' => 'ti-map-pin'] as $cat => $icon)
                                    <div class="col-6 col-sm-3">
                                        <input type="radio" class="btn-check" name="category" id="cat-{{ Str::slug($cat) }}" value="{{ $cat }}" required autocomplete="off">
                                        <label class="btn btn-pill d-flex align-items-center justify-content-center gap-2 mb-0" for="cat-{{ Str::slug($cat) }}">
                                            <i class="ti {{ $icon }} fs-6" aria-hidden="true"></i> {{ __($cat) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <p id="categoryError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('Please choose a category.') }}</p>
                        </div>

                        {{-- Shown only when Crime/Safety is selected --}}
                        <div id="hotlineWarning" class="d-none mb-4 alert alert-danger d-flex gap-2 rounded-3 mb-0">
                            <span class="fs-5">⚠️</span>
                            <span>{{ __("If this is happening right now or you're in danger,") }} @include('partials.emergency-call'){{ __('. This form notifies barangay officials but is not a substitute for emergency response.') }}</span>
                        </div>

                        <div class="mb-4 mt-4">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-semibold mb-0 text-white" for="description">{{ __('Description') }}</label>
                                <span class="fs-xs" style="color:var(--txt-dim);"><span id="charCount">0</span>/1000</span>
                            </div>
                            <textarea id="description" name="description" rows="4" required maxlength="1000" placeholder="{{ __('Describe what happened: what, where, when, who is involved…') }}"
                                      class="form-control field"></textarea>
                            <p id="descriptionError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('Please describe what happened.') }}</p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-white" for="purok">{{ __('Zone / Purok') }}</label>
                            <select id="purok" name="purok" required class="form-select field">
                                <option value="" selected disabled style="background:var(--ink-2);">{{ __('Select your zone/purok') }}</option>
                                @foreach (config('pabarang.puroks') as $p)
                                    <option style="background:var(--ink-2);color:var(--txt);">{{ $p }}</option>
                                @endforeach
                            </select>
                            <p id="purokError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('Please select your zone/purok.') }}</p>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-white" for="reporterName">{{ __('Full Name') }} <span style="color:var(--txt-dim);font-weight:400;">{{ __('(optional)') }}</span></label>
                                <input type="text" id="reporterName" name="reporter_name" placeholder="{{ __('Leave blank to hide your name') }}" class="form-control field">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold text-white" for="contact">{{ __('Email or Phone Number') }} <span id="contactStar" style="color:#E57373;">*</span><span id="contactOptional" class="d-none" style="color:var(--txt-dim);font-weight:400;">{{ __('(optional)') }}</span></label>
                                <input type="text" id="contact" name="contact" autocomplete="off" placeholder="e.g. juan@gmail.com or 09171234567" class="form-control field">
                                <p id="contactHint" class="fs-xs mt-2 mb-0" style="color:var(--txt-dim);">{{ __('Only barangay officials see this.') }}</p>
                                <p id="contactError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('Enter a valid email address or a Philippine mobile number (like 09171234567).') }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-white">{{ __('Incident Location') }}</label>
                            <div class="border rounded-xl p-3 fs-sm" style="border-style: dashed !important; background:var(--ink-3);border-color:var(--line) !important;color:var(--txt-dim);">
                                <button type="button" id="useLocationBtn"
                                        class="btn btn-outline-light btn-sm rounded-3 fw-semibold mb-2">
                                    <i class="ti ti-map-pin"></i> {{ __('Use my current location') }}
                                </button>
                                <div id="locationText" class="fs-xs" aria-live="polite">{{ __('No location captured yet.') }}</div>
                                {{-- Shown after the location is found: drag the pin to the exact spot --}}
                                <div id="locationMap" class="d-none mt-3 location-map"></div>
                            </div>
                            <input type="hidden" name="latitude" id="latitudeInput">
                            <input type="hidden" name="longitude" id="longitudeInput">
                            <input type="hidden" name="location_accuracy" id="accuracyInput">
                            <input type="hidden" name="location_adjusted" id="adjustedInput" value="0">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-white" for="evidenceDrop">{{ __('Photo Evidence') }} <span style="color:#E57373;">*</span> <span id="photoHint" style="color:var(--txt-dim);font-weight:400;">{{ __('(taken with your camera, max 10MB)') }}</span></label>
                            <button type="button" id="evidenceDrop" class="d-flex align-items-center gap-3 rounded-xl px-3 py-3 w-100 text-start" style="border:2px dashed var(--line);background:var(--ink-3);cursor:pointer;">
                                <i class="ti ti-camera fs-4" style="color:var(--txt-dim);"></i>
                                <span id="fileLabel" class="fs-sm" style="color:var(--txt-dim);">{{ __('Tap to capture a photo') }}</span>
                            </button>
                            <input type="file" id="evidenceUpload" name="evidence" accept="image/jpeg,image/png,image/webp" capture="environment"
                                   class="position-absolute opacity-0" style="width:1px;height:1px;pointer-events:none;" tabindex="-1">
                            <div id="cameraPanel" class="d-none rounded-xl overflow-hidden mt-3" style="background:#000;border:1px solid var(--line);">
                                <video id="cameraVideo" autoplay playsinline muted class="w-100 d-block" style="max-height:22rem;object-fit:cover;"></video>
                                @include('partials.camera-controls')
                            </div>
                            <canvas id="cameraCanvas" class="d-none"></canvas>
                            <p id="cameraNote" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;"></p>
                            <p id="fileError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('That photo is too large (over 10MB). Please retake it.') }}</p>
                            <p id="fileTypeError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('The photo must be a JPG, PNG or WebP image. Please retake it.') }}</p>
                            <p id="fileMissing" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('A photo is required. Please capture a photo of the concern.') }}</p>
                            <img id="idPreviewImg" alt="{{ __('Evidence preview') }}" class="d-none rounded-xl mt-3 shadow-soft" style="max-height:11rem;">
                        </div>

                        <div class="mb-4">
                            <label class="d-flex align-items-start gap-2 rounded-xl px-3 py-3 mb-0" style="cursor:pointer;background:var(--ink-3);border:1px solid var(--line);">
                                <input type="checkbox" id="dataConsent" name="data_consent" required class="form-check-input mt-1">
                                <span class="fs-xs" style="color:var(--txt-dim);">
                                    {{ __('I agree to the processing of this information by Barangay Alejal under the') }}
                                    <a href="https://privacy.gov.ph/data-privacy-act/" target="_blank" class="text-accent fw-semibold">{{ __('Data Privacy Act (RA 10173)') }}</a>.
                                    @include('partials.photo-check-consent')
                                </span>
                            </label>
                            <p id="consentError" class="d-none fs-xs mt-2 mb-0" style="color:#E57373;">{{ __('Please tick this box to agree before sending.') }}</p>
                        </div>

                        <button type="submit" class="btn btn-accent w-100 rounded-xl py-3 font-display fw-bold">
                            {{ __('Submit Concern') }}
                        </button>
                        <p class="fs-xs mt-3 text-center mb-0" style="color:var(--txt-dim);">
                            {{ __('Want all your reports and document requests in one place?') }} <a href="{{ url('/register') }}" class="text-accent fw-semibold">{{ __('Create a free account') }}</a> {{ __('(optional).') }}
                        </p>
                    </form>

                    {{-- Shown after a successful submit --}}
                    <div id="trackingConfirm" class="d-none mx-auto mt-4 card-flat shadow-soft border-top border-4 p-4 p-sm-5 text-center" style="max-width:32rem;border-top-color:var(--accent) !important;">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:3.5rem;height:3.5rem;background:rgba(34,200,208,.15);color:var(--accent);">
                            <i class="ti ti-check fs-3"></i>
                        </div>
                        <div class="font-display fw-bold fs-4 mb-1 text-white">{{ __('Concern Submitted') }}</div>
                        <p class="fs-sm mb-3" style="color:var(--txt-dim);">{{ __("Save this tracking code. You'll need it to check your report's status later.") }}</p>
                        <div id="trackingCodeText" class="d-inline-block rounded-xl px-4 py-2 font-monospace fw-bold text-accent" style="background:var(--ink-3);border:2px dashed var(--accent);letter-spacing:.1em;"></div>
                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                            <button type="button" id="copyCodeBtn" class="btn btn-sm btn-outline-light rounded-xl">
                                <i class="ti ti-copy"></i> <span>{{ __('Copy code') }}</span>
                            </button>
                            <button type="button" id="copyLinkBtn" class="btn btn-sm btn-outline-light rounded-xl">
                                <i class="ti ti-link"></i> <span>{{ __('Copy link') }}</span>
                            </button>
                        </div>
                        <p class="fs-xs mt-3 mb-3" style="color:var(--txt-dim);">
                            {{ __('Copy the link to bookmark it, or send it to yourself on Messenger or Viber.') }}
                        </p>
                        <a id="trackLink" href="{{ url('/check-status') }}" class="btn btn-brand btn-sm rounded-xl px-4">{{ __('Check status now') }}</a>
                        <p class="fs-xs mt-3 mb-0" style="color:var(--txt-dim);">
                            {{ __('This report is also saved on this device. Open') }} <a href="{{ url('/check-status') }}" class="text-accent fw-semibold">{{ __('Check Status') }}</a> {{ __('any time to see it.') }}
                        </p>
                    </div>
                </div>

                {{-- side panel --}}
                <div class="col-lg-4">
                    <aside class="d-flex flex-column gap-3" style="position:sticky;top:6rem;">
                        <div class="card-flat text-white rounded-2xl p-4 shadow-soft keep-dark" style="background:#021519;">
                            <div class="text-accent font-display fw-bold mb-2">{{ __('Emergency?') }}</div>
                            <p class="fs-sm mb-3" style="color:var(--txt-dim);">{{ __("For crimes in progress or life-threatening situations, don't wait for the form.") }}</p>
                            <div class="d-flex flex-column gap-2">
                                @if (\App\Support\EmergencyTeam::hotline())
                                    <a href="tel:{{ \App\Support\EmergencyTeam::dialNumber() }}" class="d-flex align-items-center justify-content-between gap-2 rounded-xl px-3 py-2 text-decoration-none text-white" style="background:rgba(255,255,255,.12);">
                                        <span class="fw-bold">{{ \App\Support\EmergencyTeam::displayNumber() }}</span>
                                        <span class="fs-xs text-end" style="color:var(--txt-dim);">{{ __('Barangay team') }}<br><span data-team-text>{{ __($team['public']) }}</span></span>
                                    </a>
                                @endif
                                <a href="tel:911" class="d-flex align-items-center justify-content-between rounded-xl px-3 py-2 text-decoration-none text-white" style="background:rgba(255,255,255,.07);">
                                    <span class="fw-bold">911</span><span class="fs-xs" style="color:var(--txt-dim);">{{ __('National Emergency') }}</span>
                                </a>
                                <a href="tel:117" class="d-flex align-items-center justify-content-between rounded-xl px-3 py-2 text-decoration-none text-white" style="background:rgba(255,255,255,.07);">
                                    <span class="fw-bold">117</span><span class="fs-xs" style="color:var(--txt-dim);">{{ __('PNP Hotline') }}</span>
                                </a>
                            </div>
                        </div>

                        <div class="card-flat rounded-2xl p-4 shadow-soft">
                            <div class="font-display fw-bold mb-2 text-white">{{ __('What happens next?') }}</div>
                            <ol class="list-unstyled fs-sm d-flex flex-column gap-2 mb-0" style="color:var(--txt-dim);">
                                <li class="d-flex gap-2"><span class="flex-shrink-0 rounded-circle fw-bold d-flex align-items-center justify-content-center fs-2xs" style="width:1.25rem;height:1.25rem;background:rgba(0,184,220,.15);color:var(--blue-soft);">1</span>{{ __('Your concern is queued for review by barangay officials.') }}</li>
                                <li class="d-flex gap-2"><span class="flex-shrink-0 rounded-circle fw-bold d-flex align-items-center justify-content-center fs-2xs" style="width:1.25rem;height:1.25rem;background:rgba(0,184,220,.15);color:var(--blue-soft);">2</span>{{ __('You receive a tracking code (shown after submit).') }}</li>
                                <li class="d-flex gap-2"><span class="flex-shrink-0 rounded-circle fw-bold d-flex align-items-center justify-content-center fs-2xs" style="width:1.25rem;height:1.25rem;background:rgba(0,184,220,.15);color:var(--blue-soft);">3</span>{{ __('Check status anytime. No login needed for the tracking code.') }}</li>
                            </ol>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
<style>
    .section-py-bottom { padding-bottom: 6rem !important; }
    @media (max-width: 575.98px) { .section-py-bottom { padding-bottom: 3.75rem !important; } }
</style>
@endpush

@push('scripts')
    @include('partials.location-picker-script')
    <script>
        // ---- Report a Concern form (public, no login) ----
        function isValidContact(value) {
            const v = value.trim();
            if (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return true;
            return /^(09\d{9}|\+639\d{9}|639\d{9})$/.test(v.replace(/[\s()-]/g, ''));
        }
        document.getElementById('contact').addEventListener('input', function () {
            document.getElementById('contactError').classList.add('d-none');
            this.classList.remove('is-invalid');
        });

        // A blank name means an anonymous report: contact becomes optional (Step 8).
        function isAnonymousReport() {
            return document.getElementById('reporterName').value.trim() === '';
        }
        function updateContactHint() {
            const anon = isAnonymousReport();
            document.getElementById('contactStar').classList.toggle('d-none', anon);
            document.getElementById('contactOptional').classList.toggle('d-none', !anon);
            document.getElementById('contactHint').textContent = anon
                ? @json(__('Optional for anonymous reports. Only barangay officials see it, and it is the only way they can reach you. Without it, use your tracking code to follow up.'))
                : @json(__('Only barangay officials see this.'));
        }
        document.getElementById('reporterName').addEventListener('input', updateContactHint);
        updateContactHint();

        document.querySelectorAll('input[name="category"]').forEach(radio =>
            radio.addEventListener('change', function () {
                document.getElementById('hotlineWarning').classList.toggle('d-none', this.value !== 'Crime/Safety');
            })
        );

        document.getElementById('description').addEventListener('input', function () {
            document.getElementById('charCount').textContent = this.value.length;
        });

        // Clear a field's warning as soon as it is answered
        function clearWarning(errorId, field) {
            document.getElementById(errorId).classList.add('d-none');
            if (field) field.classList.remove('is-invalid');
        }
        document.querySelectorAll('input[name="category"]').forEach(radio =>
            radio.addEventListener('change', () => clearWarning('categoryError'))
        );
        document.getElementById('description').addEventListener('input', function () { clearWarning('descriptionError', this); });
        document.getElementById('purok').addEventListener('change', function () { clearWarning('purokError', this); });
        document.getElementById('dataConsent').addEventListener('change', () => clearWarning('consentError'));

        // Location: see partials/location-picker-script (several GPS readings, draggable pin)

        // ---- Photo evidence: phones and tablets take it with the camera; computers choose a photo file ----
        const evidenceInput = document.getElementById('evidenceUpload');
        const evidenceDrop  = document.getElementById('evidenceDrop');
        const cameraPanel   = document.getElementById('cameraPanel');
        const cameraVideo   = document.getElementById('cameraVideo');
        const cameraCanvas  = document.getElementById('cameraCanvas');
        const cameraNote    = document.getElementById('cameraNote');
        // iPads report a desktop browser, so a touch screen with a coarse pointer also counts as a phone
        const isPhone = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent)
            || (navigator.maxTouchPoints > 1 && window.matchMedia('(pointer: coarse)').matches);
        const PHOTO_TEXT = isPhone
            ? { idle: @json(__('Tap to capture a photo')), done: @json(__('Photo captured. Tap to retake.')) }
            : { idle: @json(__('Click to choose a photo, or drop it here')), done: @json(__('Photo added. Click to choose another.')) };
        if (!isPhone) {
            evidenceInput.removeAttribute('capture');
            evidenceDrop.querySelector('.ti-camera').className = 'ti ti-photo-up fs-4';
            document.getElementById('fileLabel').textContent = PHOTO_TEXT.idle;
            document.getElementById('photoHint').textContent = @json(__('(JPG, PNG or WebP, max 10MB)'));
            document.getElementById('fileError').textContent = @json(__('That photo is too large (over 10MB). Please choose another.'));
            document.getElementById('fileTypeError').textContent = @json(__('The photo must be a JPG, PNG or WebP image. Please choose another.'));
            document.getElementById('fileMissing').textContent = @json(__('A photo is required. Please add a photo of the concern.'));

            // Drag a photo from the computer onto the box
            ['dragenter', 'dragover'].forEach(type => evidenceDrop.addEventListener(type, e => {
                e.preventDefault();
                evidenceDrop.style.borderColor = 'var(--accent)';
            }));
            evidenceDrop.addEventListener('dragleave', () => { evidenceDrop.style.borderColor = ''; });
            evidenceDrop.addEventListener('drop', e => {
                e.preventDefault();
                evidenceDrop.style.borderColor = '';
                const file = e.dataTransfer.files[0];
                if (!file) return;
                const transfer = new DataTransfer();
                transfer.items.add(file);
                evidenceInput.files = transfer.files;
                applyEvidence(file);
            });
        }
        let cameraStream = null;
        let cameraFlipped = false; // never flipped unless the person taps Flip
        let cameraFacing = 'environment'; // back camera first

        function stopTracks() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(t => t.stop());
                cameraStream = null;
            }
            cameraVideo.srcObject = null;
        }

        function stopCamera() {
            stopTracks();
            cameraPanel.classList.add('d-none');
        }

        function resetEvidence() {
            stopCamera();
            evidenceInput.value = '';
            document.getElementById('idPreviewImg').classList.add('d-none');
            document.getElementById('fileLabel').textContent = PHOTO_TEXT.idle;
            cameraNote.classList.add('d-none');
        }

        // Shows the captured photo and clears the error messages.
        function applyEvidence(file) {
            const img = document.getElementById('idPreviewImg');
            const fileError = document.getElementById('fileError');
            const fileLabel = document.getElementById('fileLabel');
            const typeError = document.getElementById('fileTypeError');

            // Same types the server accepts (no SVG, no HEIC)
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                typeError.classList.remove('d-none');
                fileError.classList.add('d-none');
                img.classList.add('d-none');
                evidenceInput.value = '';
                fileLabel.textContent = PHOTO_TEXT.idle;
                return;
            }
            typeError.classList.add('d-none');

            if (file.size > 10 * 1024 * 1024) {
                fileError.classList.remove('d-none');
                img.classList.add('d-none');
                evidenceInput.value = '';
                fileLabel.textContent = PHOTO_TEXT.idle;
                return;
            }
            fileError.classList.add('d-none');
            document.getElementById('fileMissing').classList.add('d-none');
            evidenceDrop.style.borderColor = '';
            fileLabel.textContent = PHOTO_TEXT.done;

            const reader = new FileReader();
            reader.onload = e => { img.src = e.target.result; img.classList.remove('d-none'); };
            reader.readAsDataURL(file);
        }

        // If the live camera cannot start, phones fall back to their own camera app.
        // (Computers never get here: they choose a photo file instead.)
        function cameraFallback(message) {
            if (/Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
                evidenceInput.click();
                return;
            }
            cameraNote.textContent = message;
            cameraNote.classList.remove('d-none');
        }

        // The Switch button only shows on touch devices that report two or more cameras,
        // so a normal laptop never sees it.
        async function updateSwitchButton() {
            const switchBtn = document.getElementById('cameraSwitchBtn');
            let show = false;
            try {
                const isTouch = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent) || navigator.maxTouchPoints > 1;
                if (isTouch) {
                    const devices = await navigator.mediaDevices.enumerateDevices();
                    show = devices.filter(d => d.kind === 'videoinput').length > 1;
                }
            } catch (err) {}
            switchBtn.classList.toggle('d-none', !show);
        }

        async function startCamera() {
            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: cameraFacing }, width: { ideal: 1280 } },
                audio: false
            });
            cameraVideo.srcObject = cameraStream;
            cameraVideo.style.transform = cameraFlipped ? 'scaleX(-1)' : 'none';
            cameraPanel.classList.remove('d-none');
            updateSwitchButton();
        }

        evidenceDrop.addEventListener('click', async function () {
            stopCamera();
            cameraNote.classList.add('d-none');

            // Computers: pick a photo file instead of using the webcam
            if (!isPhone) {
                evidenceInput.click();
                return;
            }

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                cameraFallback(@json(__('The camera is not available in this browser. Open this page over https on a device with a camera.')));
                return;
            }
            try {
                await startCamera();
                cameraPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (err) {
                cameraFallback(@json(__('Could not open the camera. Please allow camera access in your browser and try again.')));
            }
        });

        document.getElementById('cameraSwitchBtn').addEventListener('click', async function () {
            const previous = cameraFacing;
            cameraFacing = cameraFacing === 'environment' ? 'user' : 'environment';
            cameraFlipped = false; // the other camera starts unflipped
            stopTracks();
            try {
                await startCamera();
            } catch (err) {
                // Could not open the other camera, go back to the one that worked
                cameraFacing = previous;
                try { await startCamera(); } catch (e2) { stopCamera(); }
                cameraNote.textContent = @json(__('Could not switch the camera.'));
                cameraNote.classList.remove('d-none');
            }
        });

        document.getElementById('shutterBtn').addEventListener('click', function () {
            const w = cameraVideo.videoWidth;
            const h = cameraVideo.videoHeight;
            if (!w || !h) return;

            // Keep the longest side at 1600px so the file stays well under 5MB
            const scale = Math.min(1, 1600 / Math.max(w, h));
            cameraCanvas.width = Math.round(w * scale);
            cameraCanvas.height = Math.round(h * scale);
            const ctx = cameraCanvas.getContext('2d');
            if (cameraFlipped) {
                ctx.translate(cameraCanvas.width, 0);
                ctx.scale(-1, 1);
            }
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

        document.getElementById('cameraFlipBtn').addEventListener('click', function () {
            cameraFlipped = !cameraFlipped;
            cameraVideo.style.transform = cameraFlipped ? 'scaleX(-1)' : 'none';
        });

        document.getElementById('cameraCancelBtn').addEventListener('click', stopCamera);
        window.addEventListener('pagehide', stopCamera);

        // A photo file chosen on a computer, or a phone's own camera app (fallback)
        evidenceInput.addEventListener('change', function () {
            if (this.files[0]) applyEvidence(this.files[0]);
        });

        document.getElementById('concernForm').addEventListener('submit', function (e) {
            e.preventDefault();

            if (document.getElementById('website').value !== '') return;

            const form = this;
            const contactField = document.getElementById('contact');
            const photoInput = document.getElementById('evidenceUpload');
            let firstBad = null;

            // Required fields, checked in page order so the first problem is the one scrolled to
            if (!form.querySelector('input[name="category"]:checked')) {
                document.getElementById('categoryError').classList.remove('d-none');
                firstBad = firstBad || document.querySelector('.category-pill');
            }
            const descriptionField = document.getElementById('description');
            if (descriptionField.value.trim() === '') {
                document.getElementById('descriptionError').classList.remove('d-none');
                descriptionField.classList.add('is-invalid');
                firstBad = firstBad || descriptionField;
            }
            const purokField = document.getElementById('purok');
            if (!purokField.value) {
                document.getElementById('purokError').classList.remove('d-none');
                purokField.classList.add('is-invalid');
                firstBad = firstBad || purokField;
            }

            const anonymous = isAnonymousReport();
            const contactGiven = contactField.value.trim() !== '';
            // Named reports need a valid contact; anonymous ones only if they typed one
            if ((!anonymous || contactGiven) && !isValidContact(contactField.value)) {
                document.getElementById('contactError').classList.remove('d-none');
                contactField.classList.add('is-invalid');
                firstBad = firstBad || contactField;
            }
            if (!photoInput.files || photoInput.files.length === 0) {
                document.getElementById('fileMissing').classList.remove('d-none');
                firstBad = firstBad || document.getElementById('evidenceDrop');
            }
            if (!document.getElementById('dataConsent').checked) {
                document.getElementById('consentError').classList.remove('d-none');
                firstBad = firstBad || document.getElementById('dataConsent');
            }
            if (firstBad) {
                firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (['description', 'purok', 'contact'].includes(firstBad.id)) firstBad.focus({ preventScroll: true });
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const btnLabel = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = @json(__('Submitting…'));

            const payload = new FormData(form);
            if (anonymous) payload.set('anonymous', '1');

            fetch(form.action, {
                method: 'POST',
                body: payload,
                headers: { 'Accept': 'application/json' }
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    // Plain words for the two errors people hit most on slow phones
                    if (res.status === 419) throw new Error(@json(__('This page was open too long and expired. Reload the page and send your report again.')));
                    if (res.status === 429) throw new Error(@json(__('Too many reports were sent from this device in a short time. Wait a minute, then try again.')));
                    const msg = data.errors
                        ? Object.values(data.errors).flat().join('\n')
                        : (data.message || @json(__('Something went wrong. Please try again.')));
                    throw new Error(msg);
                }
                return data;
            })
            .then(data => {
                const code = data.tracking_code;
                document.getElementById('trackingCodeText').textContent = code;
                document.getElementById('trackLink').href = "{{ url('/check-status') }}?code=" + encodeURIComponent(code);
                resetCopyButton(document.getElementById('copyCodeBtn'), @json(__('Copy code')), 'ti-copy');
                resetCopyButton(document.getElementById('copyLinkBtn'), @json(__('Copy link')), 'ti-link');

                try {
                    const mine = JSON.parse(localStorage.getItem('pb_my_codes') || '[]');
                    localStorage.setItem('pb_my_codes', JSON.stringify([code, ...mine.filter(c => c !== code)].slice(0, 10)));
                } catch (err) {}

                const confirmBox = document.getElementById('trackingConfirm');
                confirmBox.classList.remove('d-none');
                confirmBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                // Optional polish from js/tugon-motion.js; skipped if it did not load
                window.tugonMotion?.revealCard(confirmBox);
                window.tugonMotion?.typeIn(document.getElementById('trackingCodeText'));

                form.reset();
                document.getElementById('hotlineWarning').classList.add('d-none');
                document.getElementById('idPreviewImg').classList.add('d-none');
                if (window.tugonLocationReset) window.tugonLocationReset();
                document.getElementById('charCount').textContent = '0';
                resetEvidence();
                document.getElementById('fileMissing').classList.add('d-none');
                document.getElementById('contactError').classList.add('d-none');
                updateContactHint();
            })
            // A TypeError means the request never reached the server (signal dropped mid-upload)
            .catch(err => alert(err instanceof TypeError
                ? @json(__('Your report could not be sent because the connection was lost. Check your signal, then press Submit again.'))
                : err.message))
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = btnLabel;
            });
        });

        function resetCopyButton(btn, text, iconClass) {
            btn.querySelector('span').textContent = text;
            btn.querySelector('i').className = 'ti ' + iconClass;
        }
        function copyText(text, btn) {
            const label = btn.querySelector('span');
            const icon = btn.querySelector('i');
            const done = () => {
                label.textContent = @json(__('Copied'));
                icon.className = 'ti ti-check';
                window.tugonMotion?.swapIcon(icon);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done, done);
            } else {
                const t = document.createElement('textarea');
                t.value = text; document.body.appendChild(t); t.select();
                try { document.execCommand('copy'); } catch (err) {}
                t.remove(); done();
            }
        }
        document.getElementById('copyCodeBtn').addEventListener('click', function () {
            const codeEl = document.getElementById('trackingCodeText');
            copyText(codeEl.getAttribute('aria-label') || codeEl.textContent, this);
        });
        document.getElementById('copyLinkBtn').addEventListener('click', function () {
            copyText(document.getElementById('trackLink').href, this);
        });

    </script>
@endpush
