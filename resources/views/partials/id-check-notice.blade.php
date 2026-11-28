{{-- ID upload notice (registration and Request a document). Same idea as partials/photo-check-consent. --}}
@if (in_array(config('photo_check.driver'), ['ai', 'sightengine'], true))
    Your ID photo is checked automatically, including by an AI service ({{ config('photo_check.driver') === 'sightengine' ? 'Sightengine' : "Anthropic's Claude" }}), for signs it is AI-generated or edited. Anything flagged is only marked for an official to look at.
@else
    Your ID photo is checked automatically for signs it is AI-generated or edited. Anything flagged is only marked for an official to look at.
@endif
