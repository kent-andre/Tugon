{{--
  "Find your way around Alejal": satellite/street map with the places listed in
  config/pabarang.php map_places. Leaflet loads only when the section is near the screen.
--}}
@php
    $places = collect(config('pabarang.map_places', []))
        ->filter(fn ($p) => isset($p['lat'], $p['lng'], $p['name']))->values();
    $center = config('pabarang.map_center', ['lat' => 7.3850, 'lng' => 125.6582]);
    $placeIcons = ['hall' => 'ti-building-community', 'health' => 'ti-first-aid-kit', 'school' => 'ti-school',
                   'evacuation' => 'ti-home-shield', 'church' => 'ti-building-church', 'court' => 'ti-ball-basketball', 'other' => 'ti-map-pin'];
    $placeTypes = ['hall' => __('Barangay office'), 'health' => __('Health'), 'school' => __('School'), 'evacuation' => __('Evacuation area'),
                   'church' => __('Church'), 'court' => __('Covered court'), 'other' => __('Landmark')];
    $directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination='.$center['lat'].','.$center['lng'];
    $openUrl = 'https://www.google.com/maps/search/?api=1&query='.$center['lat'].','.$center['lng'];
    $mapText = ['satellite' => __('Satellite'), 'street' => __('Street'), 'recenter' => __('Back to Alejal'),
                'activate' => __('Click the map to zoom and move around')];
@endphp
<section id="map" class="section-py" style="background:var(--ink-2);" aria-labelledby="mapTitle">
    <div class="container">
        <div class="section-head mb-4 reveal">
            <div class="eyebrow">{{ __('Map') }}</div>
            <h2 id="mapTitle" class="font-display fw-bold mb-2 text-white">{{ __('Find your way around Alejal') }}</h2>
            <p class="mb-0" style="color:var(--txt-dim);">{{ __('Where the barangay offices and important places are.') }}</p>
        </div>

        <div class="amap reveal">
            <div class="amap-list">
                {{-- Where Alejal is, with quick links to directions --}}
                <div class="amap-home">
                    <div class="d-flex align-items-center gap-3">
                        <span class="svc-icon"><i class="ti ti-map-pin" aria-hidden="true"></i></span>
                        <span class="min-w-0">
                            <span class="amap-name">{{ __('Barangay Alejal') }}</span>
                            <span class="amap-type">{{ __('Carmen, Davao del Norte') }}</span>
                        </span>
                    </div>
                    <div class="amap-actions">
                        <a href="{{ $directionsUrl }}" target="_blank" rel="noopener" class="btn btn-brand btn-sm rounded-pill">
                            <i class="ti ti-route" aria-hidden="true"></i> {{ __('Get directions') }}
                        </a>
                        <a href="{{ $openUrl }}" target="_blank" rel="noopener" class="btn btn-sm rounded-pill amap-ghost">
                            <i class="ti ti-external-link" aria-hidden="true"></i> {{ __('Google Maps') }}
                        </a>
                    </div>
                </div>

                @if ($places->isNotEmpty())
                    <div class="amap-label">{{ __('Places') }}</div>
                    <ul class="list-unstyled mb-0 d-grid gap-2">
                        @foreach ($places as $i => $p)
                            <li>
                                <button type="button" class="amap-place" data-i="{{ $i }}">
                                    <span class="svc-icon {{ ($p['type'] ?? '') === 'evacuation' ? 'is-evac' : '' }}"><i class="ti {{ $placeIcons[$p['type'] ?? 'other'] ?? 'ti-map-pin' }}" aria-hidden="true"></i></span>
                                    <span class="min-w-0">
                                        <span class="amap-name">{{ $p['name'] }}</span>
                                        <span class="amap-type">{{ $placeTypes[$p['type'] ?? 'other'] ?? __('Landmark') }}@if (!empty($p['note'])) &middot; {{ $p['note'] }}@endif</span>
                                    </span>
                                    <i class="ti ti-chevron-right amap-go" aria-hidden="true"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @else
                    {{-- No places yet: show what is coming instead of an empty column --}}
                    <div class="amap-label">{{ __('Coming to the map') }}</div>
                    <ul class="amap-soon-list list-unstyled mb-0">
                        @foreach (['hall' => 'Barangay hall', 'health' => 'Health center', 'evacuation' => 'Evacuation areas', 'school' => 'Schools'] as $type => $label)
                            <li><i class="ti {{ $placeIcons[$type] }}" aria-hidden="true"></i> {{ __($label) }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="amap-map" id="alejalMap" role="region" aria-label="{{ __('Map of Barangay Alejal') }}">
                <span class="amap-loading"><i class="ti ti-loader-2" aria-hidden="true"></i> {{ __('Loading map…') }}</span>
            </div>
            <p class="amap-hint d-lg-none">{{ __('Tap the map once to move around it.') }}</p>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (function () {
        var box = document.getElementById('alejalMap');
        if (!box) return;
        var places = @json($places);
        var center = @json($center);
        var icons = @json($placeIcons);
        var text = @json($mapText);
        var map = null, markers = [], home = null;

        function load(cb) {
            if (window.L) return cb();
            var css = document.createElement('link');
            css.rel = 'stylesheet'; css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
            var js = document.createElement('script');
            js.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            js.onload = cb;
            js.onerror = function () { box.querySelector('.amap-loading').textContent = @json(__('The map could not load. Check your connection.')); };
            document.head.appendChild(js);
        }
        function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }

        // Round pin with an icon inside; the Barangay Alejal pin also pulses
        function pin(icon, pulse) {
            return L.divIcon({
                className: 'amap-pin' + (pulse ? ' is-pulse' : ''),
                html: '<span><i class="ti ' + icon + '"></i></span>',
                iconSize: [34, 34], iconAnchor: [17, 17], popupAnchor: [0, -18]
            });
        }

        function draw() {
            box.innerHTML = '';
            // On phones a one-finger swipe should scroll the page, not pan the map,
            // so dragging stays off until the map is tapped once.
            var touch = L.Browser.mobile || L.Browser.touch && window.matchMedia('(pointer: coarse)').matches;
            map = L.map(box, { scrollWheelZoom: false, dragging: !touch, tap: false, attributionControl: true, zoomControl: false });
            L.control.zoom({ position: 'bottomright' }).addTo(map);

            var satellite = L.layerGroup([
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19, maxNativeZoom: 18, attribution: 'Imagery &copy; Esri'
                }),
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19, maxNativeZoom: 18
                })
            ]).addTo(map);
            var street = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
            });

            if (places.length) {
                places.forEach(function (p) {
                    var m = L.marker([p.lat, p.lng], { icon: pin(icons[p.type] || 'ti-map-pin', false) }).addTo(map)
                        .bindPopup('<strong>' + esc(p.name) + '</strong>' + (p.note ? '<br>' + esc(p.note) : ''));
                    markers.push(m);
                });
                home = L.featureGroup(markers).getBounds().pad(0.25);
                map.fitBounds(home, { maxZoom: 17 });
            } else {
                map.setView([center.lat, center.lng], 16);
                L.marker([center.lat, center.lng], { icon: pin('ti-map-pin', true) }).addTo(map)
                    .bindTooltip('Barangay Alejal', { permanent: true, direction: 'top', offset: [0, -18], className: 'amap-tip' });
            }

            // Top-right buttons: Satellite / Street, and back to Alejal
            var Bar = L.Control.extend({
                options: { position: 'topright' },
                onAdd: function () {
                    var el = L.DomUtil.create('div', 'amap-bar');
                    el.innerHTML =
                        '<div class="amap-switch">' +
                            '<button type="button" data-layer="satellite" class="is-on">' + esc(text.satellite) + '</button>' +
                            '<button type="button" data-layer="street">' + esc(text.street) + '</button>' +
                        '</div>' +
                        '<button type="button" class="amap-recenter" title="' + esc(text.recenter) + '" aria-label="' + esc(text.recenter) + '"><i class="ti ti-focus-centered"></i></button>';
                    L.DomEvent.disableClickPropagation(el);
                    el.querySelectorAll('[data-layer]').forEach(function (b) {
                        b.addEventListener('click', function () {
                            var toStreet = b.dataset.layer === 'street';
                            map.removeLayer(toStreet ? satellite : street);
                            (toStreet ? street : satellite).addTo(map);
                            el.querySelectorAll('[data-layer]').forEach(function (x) { x.classList.toggle('is-on', x === b); });
                        });
                    });
                    el.querySelector('.amap-recenter').addEventListener('click', function () {
                        if (home) { map.flyToBounds(home, { maxZoom: 17, duration: 0.8 }); }
                        else { map.flyTo([center.lat, center.lng], 16, { duration: 0.8 }); }
                    });
                    return el;
                }
            });
            map.addControl(new Bar());

            // Desktop hint until the map is clicked (scroll-wheel zoom stays off so the page scrolls normally)
            if (!touch) {
                var hint = L.DomUtil.create('div', 'amap-activate', box);
                hint.innerHTML = '<i class="ti ti-hand-click"></i> ' + esc(text.activate);
            }
            map.once('focus click', function () { map.scrollWheelZoom.enable(); map.dragging.enable(); box.classList.add('is-active'); });
        }

        document.querySelectorAll('.amap-place[data-i]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var i = +btn.dataset.i, p = places[i];
                if (!map || !p) return;
                document.querySelectorAll('.amap-place.is-on').forEach(function (b) { b.classList.remove('is-on'); });
                btn.classList.add('is-on');
                map.flyTo([p.lat, p.lng], 18, { duration: 0.8 });
                markers[i].openPopup();
                if (window.innerWidth < 992) box.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (e) {
                if (e[0].isIntersecting) { io.disconnect(); load(draw); }
            }, { rootMargin: '300px 0px' });
            io.observe(box);
        } else { load(draw); }
    })();
</script>
@endpush
