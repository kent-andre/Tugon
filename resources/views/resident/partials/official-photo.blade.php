{{-- An official's photo, or grey initials when there is none (or it fails to load). Needs: $o --}}
@if ($o->photoUrl())
  <img src="{{ $o->photoUrl() }}" class="person-photo" alt="Photo of {{ $o->name }}" loading="lazy"
       onerror="this.replaceWith(Object.assign(document.createElement('div'), {className: 'person-initials', textContent: @js($o->initials())}))">
@else
  <div class="person-initials" aria-hidden="true">{{ $o->initials() }}</div>
@endif
