{{--
  Camera buttons under the live preview, laid out like a phone camera app:
      [ Cancel ]      ( shutter )      [ Switch ] [ Flip ]
  Used by public/report and resident/submit-concern. The ids are what their camera scripts use.
  Self-contained: own styles, same look on both pages (always dark, like a camera).
--}}
<div class="cam-bar">
    <div class="cam-side">
        <button type="button" id="cameraCancelBtn" class="cam-tool">
            <i class="ti ti-x" aria-hidden="true"></i><span>{{ __('Cancel') }}</span>
        </button>
    </div>
    <button type="button" id="shutterBtn" class="cam-shutter" aria-label="{{ __('Take photo') }}" title="{{ __('Take photo') }}">
        <span aria-hidden="true"></span>
    </button>
    <div class="cam-side cam-side-end">
        <button type="button" id="cameraSwitchBtn" class="cam-tool d-none" title="{{ __('Switch between the front and back camera') }}">
            <i class="ti ti-camera-rotate" aria-hidden="true"></i><span>{{ __('Switch') }}</span>
        </button>
        <button type="button" id="cameraFlipBtn" class="cam-tool" title="{{ __('Flip the image left to right') }}">
            <i class="ti ti-flip-horizontal" aria-hidden="true"></i><span>{{ __('Flip') }}</span>
        </button>
    </div>
</div>

@once
<style>
    .cam-bar { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 8px; padding: 16px; background: #000; }
    .cam-side { display: flex; gap: 8px; }
    .cam-side-end { justify-content: flex-end; }
    .cam-tool { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px;
        min-width: 56px; min-height: 56px; padding: 4px 8px; border: 0; border-radius: 12px; background: transparent;
        color: #fff; font: inherit; font-size: 12px; font-weight: 600; line-height: 1; cursor: pointer;
        transition: transform .2s cubic-bezier(.2,.8,.2,1), opacity .2s cubic-bezier(.2,.8,.2,1); }
    .cam-tool i { font-size: 24px; }
    .cam-tool:hover { opacity: .8; }
    .cam-tool:active { transform: scale(.94); }
    .cam-tool:focus-visible, .cam-shutter:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

    /* Round shutter: white ring, white center that shrinks a little when pressed */
    .cam-shutter { width: 72px; height: 72px; padding: 0; border-radius: 50%; border: 4px solid #fff; background: transparent;
        display: grid; place-items: center; cursor: pointer; }
    .cam-shutter span { width: 56px; height: 56px; border-radius: 50%; background: #fff;
        transition: transform .2s cubic-bezier(.2,.8,.2,1); }
    .cam-shutter:active span { transform: scale(.88); }
    .cam-shutter:disabled { opacity: .5; cursor: default; }

    @media (max-width: 359.98px) {
        .cam-tool { min-width: 48px; padding: 4px; }
        .cam-shutter { width: 64px; height: 64px; }
        .cam-shutter span { width: 48px; height: 48px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .cam-tool, .cam-shutter span { transition: none; }
    }
</style>
@endonce
