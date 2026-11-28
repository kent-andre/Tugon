@php
  // Same shape the calendar uses, so a click opens the same details window.
  $upcomingJson = $upcoming->map->toCalendarArray(false)->values();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.resident-head', ['title' => 'Calendar'])
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
  <style>
    .cal-grid { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 20px; align-items: start; }
    .cal-panel { padding: 18px 20px; }
    .cal-panel .legend { margin-top: 14px; }
    /* Narrow screens: the month calendar first, Coming up underneath */
    @media (max-width: 1099.98px) {
      .cal-grid { grid-template-columns: minmax(0, 1fr); gap: 16px; }
    }
    /* Phones: the whole month fits on screen. Events are colored dots (tap one for details);
       the titles are in Coming up below. */
    @media (max-width: 767.98px) {
      .cal-panel { padding: 16px; }
      .fc .fc-toolbar.fc-header-toolbar { flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
      .fc .fc-toolbar-title { font-size: 1.15rem; }
      .fc .fc-col-header-cell-cushion { font-size: 12px; padding: 4px 0; }
      .fc .fc-daygrid-day-frame { min-height: 52px; }
      .fc .fc-daygrid-day-number { font-size: 13px; padding: 4px; }
      .fc .fc-daygrid-day-events { display: flex; flex-wrap: wrap; justify-content: center; gap: 2px; margin: 0 2px 4px; }
      .fc .fc-daygrid-event-harness { margin: 0 !important; }
      .fc .fc-daygrid-dot-event { padding: 4px; }
      .fc .fc-daygrid-dot-event .fc-event-title, .fc .fc-daygrid-dot-event .fc-event-time { display: none; }
      .fc .fc-daygrid-event-dot { margin: 0; border-width: 4px; }
      .fc .fc-daygrid-day-bottom { width: 100%; font-size: 11px; text-align: center; }
    }
  </style>
</head>
<body>
  @include('partials.resident-sidebar')

  <main class="main">
    <div class="page">
      <header class="page-head">
        <div>
          <h1>Calendar</h1>
          <p class="lead">Barangay events, sessions and office closures. Select an event for details.</p>
        </div>
      </header>

      <div class="cal-grid">
        <div class="panel cal-panel">
          <div id="calendar"></div>
          <div class="legend">
            @foreach ($categories as $c)
              <span><i class="dot" style="background:{{ $c['color'] }}"></i>{{ $c['label'] }}</span>
            @endforeach
          </div>
        </div>

        <aside class="panel">
          <div class="panel-head"><h2>Coming up</h2></div>
          @forelse ($upcoming as $i => $e)
            <div class="ev" role="button" tabindex="0" data-index="{{ $i }}">
              <div class="ev-date" aria-hidden="true">
                <div class="m" style="background: {{ $e->color() }};">{{ $e->starts_at->format('M') }}</div>
                <div class="d">{{ $e->starts_at->format('j') }}</div>
              </div>
              <div class="min-w-0">
                <div class="ev-title">{{ $e->title }}</div>
                <div class="ev-meta">{{ $e->all_day ? 'Whole day' : $e->starts_at->format('g:i A') }}@if ($e->location) · {{ $e->location }}@endif</div>
                @if ($e->canPreregister())<div class="ev-flag"><i class="ti ti-circle-check"></i> Pre-registration open</div>@endif
              </div>
            </div>
          @empty
            <div class="empty">No events scheduled.</div>
          @endforelse
        </aside>
      </div>
    </div>
  </main>

  <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="evTitle">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <div>
            <h5 class="modal-title" id="evTitle"></h5>
            <div class="legend mt-1"><span><i class="dot" id="evDot"></i><span id="evBadge"></span></span></div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <dl class="summary" id="evDetails"></dl>
          <div class="notice notice-ok mt-3 d-none" id="evPrereg">
            <i class="ti ti-info-circle"></i>
            <span>This event takes pre-registration. The health center confirms your slot, and you can follow it in My reports.</span>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-quiet" data-bs-dismiss="modal">Close</button>
          <a class="btn btn-primary d-none" id="evPreregBtn" href="#">Pre-register</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const UPCOMING = @json($upcomingJson);
    const $ = id => document.getElementById(id);
    const modal = new bootstrap.Modal($('eventModal'));

    // Works for both a FullCalendar event and an item from the upcoming list.
    function showEvent(title, color, p) {
      $('evTitle').textContent = title;
      $('evBadge').textContent = p.categoryLabel || '';
      $('evDot').style.background = color;
      const dl = $('evDetails');
      dl.replaceChildren();
      [['When', p.when], ['Place', p.location], ['Details', p.description]].filter(r => r[1]).forEach(([k, v]) => {
        const row = document.createElement('div');
        const dt = document.createElement('dt'); dt.textContent = k;
        const dd = document.createElement('dd'); dd.textContent = v;
        row.append(dt, dd); dl.append(row);
      });
      const canPrereg = !!p.preregUrl;
      $('evPrereg').classList.toggle('d-none', !canPrereg);
      $('evPreregBtn').classList.toggle('d-none', !canPrereg);
      if (canPrereg) $('evPreregBtn').href = p.preregUrl;
      modal.show();
    }

    const isPhone = window.innerWidth < 768;
    const calendar = new FullCalendar.Calendar($('calendar'), {
      initialView: 'dayGridMonth',
      headerToolbar: { left: 'title', right: 'today prev,next dayGridMonth,listMonth' },
      buttonText: { today: 'Today', month: 'Month', list: 'List' },
      buttonHints: { prev: 'Previous month', next: 'Next month' },
      height: 'auto',
      dayMaxEvents: 3,
      eventDisplay: isPhone ? 'list-item' : 'block',
      displayEventTime: false,
      fixedWeekCount: false,
      noEventsContent: 'No events this month.',
      events: { url: @json(route('resident.calendar.feed')) },
      eventClick(info) {
        info.jsEvent.preventDefault();
        showEvent(info.event.title, info.event.backgroundColor, info.event.extendedProps);
      },
    });
    calendar.render();

    document.querySelectorAll('.ev').forEach(el => {
      const open = () => { const e = UPCOMING[el.dataset.index]; showEvent(e.title, e.backgroundColor, e.extendedProps); };
      el.addEventListener('click', open);
      el.addEventListener('keydown', ev => { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); open(); } });
    });
  </script>
</body>
</html>
