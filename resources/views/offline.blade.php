<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('No connection') }} | Tugon</title>
    <meta name="theme-color" content="#0B1530">
    <style>
        :root { color-scheme: dark; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; box-sizing: border-box;
            background: #0B1530; color: #E7EAF6; font-family: system-ui, 'Segoe UI', Arial, sans-serif; text-align: center; }
        main { max-width: 24rem; }
        img { width: 72px; height: 72px; border-radius: 16px; }
        h1 { font-size: 1.5rem; margin: 1.25rem 0 .5rem; }
        p { color: #9AA3C7; line-height: 1.6; margin: 0 0 1.25rem; }
        a, button { display: block; width: 100%; box-sizing: border-box; padding: .85rem 1rem; border-radius: .7rem; font: inherit; font-weight: 700;
            text-decoration: none; margin-top: .6rem; cursor: pointer; }
        button { border: 0; background: #7FB2FF; color: #14183A; }
        a { border: 1.5px solid rgba(255,255,255,.2); color: #E7EAF6; }
        a.sos { border-color: rgba(240,138,138,.5); color: #F08A8A; }
    </style>
</head>
<body>
<main>
    <img src="/icons/icon-192.png" alt="Tugon">
    <h1>{{ __("You're offline") }}</h1>
    <p>{{ __('Tugon needs an internet connection to send or check a report. Connect to mobile data or Wi-Fi and try again.') }}</p>
    <button type="button" onclick="location.reload()">{{ __('Try again') }}</button>
    {{-- Barangay emergency hotline (BARANGAY_HOTLINE), or 911 when none is set --}}
    <a class="sos" href="tel:{{ \App\Support\EmergencyTeam::dialNumber() }}">
        @if (\App\Support\EmergencyTeam::hotline())
            {{ __('Emergency? Call the barangay: :number', ['number' => \App\Support\EmergencyTeam::displayNumber()]) }}
        @else
            {{ __('Emergency? Call 911') }}
        @endif
    </a>
</main>
</body>
</html>
