{{-- <head> contents for every resident page: @include('partials.resident-head', ['title' => 'Calendar']) --}}
<meta charset="UTF-8">
@include('partials.favicon')
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title }} · Tugon</title>
<script>
  // Saved Settings choices go on <html> before anything is drawn, so a dark page never flashes white.
  (function () {
    var html = document.documentElement;
    function get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
    if (get('pabarang.largeText') === '1') html.classList.add('large-text');
    if (get('pabarang.reduceMotion') === '1') html.classList.add('reduce-motion');
    var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
    window.pbApplyTheme = function (choice) {
      choice = choice || get('pabarang.theme') || 'light';
      var dark = choice === 'dark' || (choice === 'system' && media && media.matches);
      html.setAttribute('data-theme', dark ? 'dark' : 'light');
      html.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
    };
    window.pbApplyTheme();
    if (media && media.addEventListener) media.addEventListener('change', function () { window.pbApplyTheme(); });
  })();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.51.0/dist/tabler-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/resident.css') }}?v={{ @filemtime(public_path('css/resident.css')) }}" rel="stylesheet">
