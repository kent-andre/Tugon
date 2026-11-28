{{-- Home page interactions, kept separate from the layout so landing.blade.php stays as designed.
     Pointer motion: bento tiles tilt toward the cursor and the main hero button leans toward it. Mouse and trackpad only; off with reduced motion. --}}
@push('styles')
<style>
    /* Tilt and the leaning button ease back when the pointer leaves */
    .lp-tilt { transition: transform .45s cubic-bezier(.22,.68,0,1), border-color .2s, box-shadow .3s, color .2s; will-change: transform; }
    .lp-tilt.is-tilting { transition: transform .12s linear, border-color .2s, box-shadow .3s, color .2s; }
    .lp-magnet { transition: transform .35s cubic-bezier(.22,.68,0,1), background-color .2s, border-color .2s; }

    /* News cards and stories lift on hover */
    @media (hover: hover) and (pointer: fine) {
        .news-card { transition: transform .3s cubic-bezier(.22,.68,0,1), border-color .2s, box-shadow .3s; }
        .news-card:hover { transform: translateY(-2px); border-color: rgba(34,200,208,.35); }
        .story { transition: transform .3s cubic-bezier(.22,.68,0,1), border-color .2s; }
        .story:hover { transform: translateY(-2px); border-color: rgba(34,200,208,.35); }
    }
    @media (prefers-reduced-motion: reduce) {
        .lp-tilt, .lp-magnet, .news-card, .story { transition: none !important; transform: none !important; }
    }
</style>
@endpush

@push('scripts')
<script>
    // ---------- Pointer motion ----------
    (function () {
        var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!fine || calm) return;

        // Bento tiles tilt a little toward the cursor (kept small so text stays easy to read)
        document.querySelectorAll('.bt').forEach(function (tile) {
            tile.classList.add('lp-tilt');
            var frame = 0;
            tile.addEventListener('pointermove', function (e) {
                if (frame) return;
                frame = requestAnimationFrame(function () {
                    frame = 0;
                    var r = tile.getBoundingClientRect();
                    var x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
                    tile.classList.add('is-tilting');
                    tile.style.transform = 'perspective(900px) rotateX(' + (-y * 2).toFixed(2) + 'deg) rotateY(' + (x * 3).toFixed(2) + 'deg) translateY(-2px)';
                });
            });
            tile.addEventListener('pointerleave', function () {
                tile.classList.remove('is-tilting');
                tile.style.transform = '';
            });
        });

        // Main buttons lean toward the cursor
        document.querySelectorAll('.btn-hero, .cta-banner .btn-accent').forEach(function (btn) {
            btn.classList.add('lp-magnet');
            btn.addEventListener('pointermove', function (e) {
                var r = btn.getBoundingClientRect();
                var x = e.clientX - (r.left + r.width / 2), y = e.clientY - (r.top + r.height / 2);
                btn.style.transform = 'translate(' + (x * .06).toFixed(1) + 'px, ' + (y * .1).toFixed(1) + 'px)';
            });
            btn.addEventListener('pointerleave', function () { btn.style.transform = ''; });
        });
    })();
</script>
@endpush
