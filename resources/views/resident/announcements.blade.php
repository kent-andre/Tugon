<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Announcements'])
  <style>
    .post { padding: 20px 24px; display: flex; gap: 16px; align-items: flex-start; }
    .post-main { flex: 1; min-width: 0; }
    .post.d-none { display: none !important; }
    .post + .post { border-top: 1px solid var(--line); }
    .post-top { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .post-title { font-size: 17px; font-weight: 700; margin: 10px 0 4px; }
    .post-meta { font-size: 13px; color: var(--muted); }
    .post-body { font-size: 15px; color: var(--ink-2); margin: 10px 0 0; white-space: pre-line; max-width: 68ch; }
    .pinned { font-size: 13px; font-weight: 600; color: var(--muted); display: inline-flex; align-items: center; gap: 4px; margin-left: auto; }
    @media (max-width: 767.98px) { .post { padding: 18px 16px; } }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page page-mid">
      <header class="page-head">
        <div>
          <h1>Announcements</h1>
          <p class="lead">Notices and updates from Barangay Alejal.</p>
        </div>
      </header>

      {{-- Data: Resident\PortalController@announcements (pinned first, newest next). --}}
      <div class="seg mb-3" role="group" aria-label="Filter by category">
        <button type="button" class="active" data-filter="all" aria-pressed="true">All</button>
        @foreach ($categories as $key => $label)
          <button type="button" data-filter="{{ $key }}" aria-pressed="false">{{ ucwords(strtolower($label)) }}</button>
        @endforeach
      </div>

      <div class="panel">
        @foreach ($announcements as $a)
          @php [$aColor, $aIcon] = \App\Support\Look::announcement($a->category); @endphp
          <article class="post" data-category="{{ $a->category }}">
            <span class="glyph c-{{ $aColor }}"><i class="ti {{ $aIcon }}"></i></span>
            <div class="post-main">
              <div class="post-top">
                <span class="tag tag-{{ $a->category }}">{{ ucwords(strtolower($a->label())) }}</span>
                <span class="post-meta">{{ $a->created_at->format('F j, Y') }} · {{ $a->posted_by }}</span>
                @if ($a->pinned)<span class="pinned"><i class="ti ti-pin"></i>Pinned</span>@endif
              </div>
              <h2 class="post-title">{{ $a->title }}</h2>
              <p class="post-body">{{ $a->body }}</p>
            </div>
          </article>
        @endforeach

        <div id="emptyState" class="empty {{ $announcements->isEmpty() ? '' : 'd-none' }}">
          <strong>Nothing posted here yet</strong>
          New notices from the barangay will appear on this page.
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('[data-filter]').forEach(btn => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('[data-filter]').forEach(b => { b.classList.remove('active'); b.setAttribute('aria-pressed', 'false'); });
        this.classList.add('active');
        this.setAttribute('aria-pressed', 'true');
        const f = this.dataset.filter;
        let shown = 0;
        document.querySelectorAll('.post').forEach(post => {
          const match = f === 'all' || post.dataset.category === f;
          post.classList.toggle('d-none', !match);
          if (match) shown++;
        });
        document.getElementById('emptyState').classList.toggle('d-none', shown > 0);
      });
    });
  </script>
</body>
</html>
