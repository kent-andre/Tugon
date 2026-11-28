{{-- Welcome message from the Punong Barangay. Text: config/pabarang.php captain_message (per language). --}}
    {{-- ============ A MESSAGE FROM THE PUNONG BARANGAY ============ --}}
    @php
        // Self-contained: finds the Punong Barangay itself, so any public page can include it
        $captain = null;
        try { $captain = \App\Models\Official::where('group', 'council')->where('position', 'Punong Barangay')->first(); } catch (\Throwable $e) {}
        $captainInitials = collect(preg_split('/\s+/', trim(preg_replace('/^(Hon\.?|Kgd\.?)\s+/i', '', (string) ($captain->name ?? config('pabarang.captain_name'))))))
            ->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
        $msgs = config('pabarang.captain_message', []);
        $captainMsg = $msgs[app()->getLocale()] ?? null ?: ($msgs['en'] ?? null);
        $captainName = $captain->name ?? config('pabarang.captain_name');
    @endphp
    @if ($captainMsg)
        <section class="section-py captain-section" style="background:var(--ink);" aria-labelledby="captainTitle">
            <div class="container">
                <figure class="captain reveal">
                    <div class="captain-photo">
                        @if ($captain && $captain->photoUrl())
                            <img src="{{ $captain->photoUrl() }}" alt="{{ $captainName }}" loading="lazy">
                        @else
                            <span>{{ $captainInitials }}</span>
                        @endif
                    </div>
                    <div class="captain-body">
                        <div class="eyebrow" id="captainTitle">{{ __('A message from the Punong Barangay') }}</div>
                        <blockquote class="captain-quote"><p>{{ $captainMsg }}</p></blockquote>
                        <figcaption class="captain-sign">
                            <strong>{{ $captainName }}</strong>
                            <span>{{ __('Punong Barangay, Barangay Alejal') }}</span>
                        </figcaption>
                    </div>
                </figure>
            </div>
        </section>
    @endif

