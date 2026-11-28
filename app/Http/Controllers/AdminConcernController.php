<?php

namespace App\Http\Controllers;

use App\Jobs\SendResidentPush;
use App\Models\Concern;
use App\Models\Resident;
use App\Support\AuditLog;
use App\Support\ConcernStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminConcernController extends Controller
{
    private const ICONS = [
        'Crime/Safety' => ['ti-alert-triangle', 'var(--ref-red)'],
        'Environment' => ['ti-trash', '#92650C'],
        'Infrastructure' => ['ti-road', 'var(--ref-blue)'],
        'Water Supply' => ['ti-droplet', 'var(--ref-blue)'],
        'Streetlights' => ['ti-bulb', 'var(--ref-blue)'],
        'Noise' => ['ti-volume', 'var(--ref-blue)'],
        'Other' => ['ti-dots', 'var(--ref-blue)'],
    ];

    public function dashboard()
    {
        // Only what the dashboard shows is loaded: totals are counted in the database,
        // the map gets just the pin columns, and the lists get a few rows each.
        // Rejected reports (pranks, duplicates) are left off the map.
        $pins = Concern::whereNotNull('latitude')->whereNotNull('longitude')
            ->where('status', '!=', 'rejected')
            ->get(['tracking_code', 'category', 'purok', 'latitude', 'longitude'])
            ->map(fn (Concern $c) => [
                'lat' => (float) $c->latitude,
                'lng' => (float) $c->longitude,
                'label' => $c->tracking_code.' - '.$c->category.' ('.$c->purok.')',
            ])
            ->all();

        return view('admin.dashboard', [
            'counts' => $this->counts(),
            'recent' => array_map(fn ($c) => $this->present($c), ConcernStore::rows(Concern::query()->limit(4))),
            'pins' => $pins,
            'pendingAccounts' => Resident::where('status', 'pending')->count(),
            // Photo check tile: newest 3 flagged photos waiting for an official
            'photoQueue' => array_map(fn ($c) => $this->present($c),
                ConcernStore::rows(self::photoReviewQuery(Concern::query())->limit(3))),
        ]);
    }

    public function index()
    {
        $all = collect(ConcernStore::all());

        return view('admin.concerns', [
            'counts' => $this->counts(),
            'concerns' => $all->map(fn ($c) => $this->present($c))->values()->all(),
        ]);
    }

    // Concern Map page: only reports that have a saved location.
    public function map()
    {
        return view('admin.map', ['concerns' => $this->mapData()]);
    }

    // Old link /admin/map/3d: opens the Concern Map with the 3D view on.
    public function map3d()
    {
        return redirect('/admin/map?view=3d');
    }

    // Reports that have a saved location, shaped for the 2D and 3D maps.
    private function mapData(): array
    {
        $located = Concern::whereNotNull('latitude')->whereNotNull('longitude')
            ->where('status', '!=', 'rejected')
            ->select(['id', 'tracking_code', 'description', 'category', 'purok', 'status',
                'is_anonymous', 'reporter_name', 'latitude', 'longitude', 'created_at', 'updated_at']);

        return collect(ConcernStore::rows($located))
            ->map(fn ($c) => [
                'ref' => $c['tracking_code'],
                'title' => mb_strimwidth($c['description'], 0, 60, '...'),
                'category' => $c['category'],
                'zone' => $c['purok'],
                'status' => $c['status'] ?? 'pending',
                // Privacy: the real name is never sent for anonymous reports.
                'reporter' => $this->reporterName($c),
                'lat' => (float) $c['latitude'],
                'lng' => (float) $c['longitude'],
                'filed' => date('M j, Y', strtotime($c['created_at'])),
            ])
            ->values()
            ->all();
    }

    // One call saves everything in the modal: status, assignee, notes, public update.
    public function update(Request $request, string $code)
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::in(['pending', 'progress', 'resolved', 'rejected', 'blotter'])],
            'assigned_to' => ['nullable', 'string', 'max:120'],
            'internal_notes' => ['nullable', 'string', 'max:1000'],
            // A rejected report must say why: the resident sees it in My Reports and Check Status.
            'public_update' => ['nullable', 'string', 'max:500', 'required_if:status,rejected'],
        ], [
            'public_update.required_if' => 'Write the reason for rejecting this report in the Public Update, so the resident knows why.',
        ]);

        $current = Concern::where('tracking_code', $code)->first();
        abort_if($current === null, 404);

        // "Blotter" is set only by BlotterController::storeFromConcern (captain and secretary).
        // The modal may send it back unchanged for a concern that is already a blotter.
        if (($data['status'] ?? null) === 'blotter' && $current->status !== 'blotter') {
            return response()->json(['message' => 'Use "Record in blotter" to turn a concern into a blotter entry.'], 422);
        }
        // Once recorded in the blotter, a concern can only move on to Resolved; going back
        // to Pending or In Progress would hide that a blotter entry exists for it.
        if ($current->status === 'blotter' && in_array($data['status'] ?? 'blotter', ['pending', 'progress', 'rejected'], true)) {
            return response()->json(['message' => "This concern is recorded in the blotter ({$current->blotter_ref}). It can only be marked Resolved."], 422);
        }

        // Remember when a report became resolved ("fixed in N days" on the home page).
        // Moving it away from resolved also takes it off the home page.
        if (array_key_exists('status', $data)) {
            if ($data['status'] === 'resolved' && $current->status !== 'resolved') {
                $data['resolved_at'] = now();
            } elseif ($data['status'] !== 'resolved') {
                $data['resolved_at'] = null;
                $data['story_public'] = false;
            }
        }

        $before = $current->only(['status', 'assigned_to', 'internal_notes', 'public_update']);
        $concern = ConcernStore::update($code, $data);
        abort_if($concern === null, 404);

        $this->recordChanges($code, $before, $concern);
        $this->notifyReporter($current->resident_id, $code, $before, $concern);

        return response()->json(['ok' => true, 'concern' => $this->present($concern)]);
    }

    /**
     * Phone notification to the resident who filed the report, when it moves to
     * In Progress or Resolved, or a new public update is posted.
     *
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    private function notifyReporter(?int $residentId, string $code, array $before, array $after): void
    {
        $lines = [];
        $status = $after['status'] ?? null;
        if ($status !== ($before['status'] ?? null)) {
            if ($status === 'progress') {
                $lines[] = __('Your report :code is now being worked on.', ['code' => $code]);
            } elseif ($status === 'resolved') {
                $lines[] = __('Your report :code has been resolved.', ['code' => $code]);
            } elseif ($status === 'rejected') {
                $lines[] = __('Your report :code was not accepted.', ['code' => $code]);
            }
        }

        $update = trim((string) ($after['public_update'] ?? ''));
        if ($update !== '' && $update !== trim((string) ($before['public_update'] ?? ''))) {
            $update = mb_strimwidth($update, 0, 140, '...');
            $lines[] = $lines === [] ? __('New update on report :code: :update', ['code' => $code, 'update' => $update]) : $update;
        }

        if ($lines !== []) {
            SendResidentPush::toResident($residentId, __('Report update'), implode(' ', $lines), url('/my-reports'), 'concern-'.$code);
        }
    }

    /**
     * Writes one Audit Log line listing what an official changed on a concern.
     *
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    private function recordChanges(string $code, array $before, array $after): void
    {
        $labels = ['status' => 'status', 'assigned_to' => 'assigned to'];
        $changes = [];

        foreach ($labels as $field => $label) {
            $old = $before[$field] ?? null;
            $new = $after[$field] ?? null;
            if ((string) $old !== (string) $new) {
                $changes[] = "{$label} ".($old ?: 'none').' -> '.($new ?: 'none');
            }
        }
        foreach (['internal_notes' => 'internal notes', 'public_update' => 'public update'] as $field => $label) {
            if ((string) ($before[$field] ?? '') !== (string) ($after[$field] ?? '')) {
                $changes[] = "edited {$label}";
            }
        }

        if ($changes !== []) {
            AuditLog::record("Updated concern {$code}: ".implode(', ', $changes), 'Concerns');
        }
    }

    /**
     * Totals for the stat cards, counted in the database.
     *
     * @return array{total: int, pending: int, progress: int, resolved: int, rejected: int, photos_to_review: int}
     */
    private function counts(): array
    {
        return [
            'total' => Concern::count(),
            'pending' => Concern::where('status', 'pending')->count(),
            'progress' => Concern::whereIn('status', ['progress', 'blotter'])->count(),
            'resolved' => Concern::where('status', 'resolved')->count(),
            'rejected' => Concern::where('status', 'rejected')->count(),
            // Photo check (Step 8): flagged photos no official has decided on yet
            'photos_to_review' => self::photoReviewQuery(Concern::query())->count(),
        ];
    }

    /**
     * Same rule as photoNeedsReview(), as a database query.
     *
     * @param  Builder<Concern>  $query
     * @return Builder<Concern>
     */
    private static function photoReviewQuery(Builder $query): Builder
    {
        return $query->where('photo_check_status', 'flagged')
            ->where(fn (Builder $q) => $q->whereNull('photo_review')->orWhere('photo_review', ''));
    }

    private static function photoNeedsReview(array $c): bool
    {
        return ($c['photo_check_status'] ?? '') === 'flagged' && empty($c['photo_review']);
    }

    // Photo check result for the admin views (also used by Admin\PhotoReviewController).
    // Residents never see this.
    public static function photoFor(array $c): array
    {
        $flags = $c['photo_flags'] ?? [];
        if (is_string($flags)) {
            $flags = json_decode($flags, true) ?: [];
        }
        $reviewedAt = $c['photo_reviewed_at'] ?? null;

        return [
            'status' => $c['photo_check_status'] ?? 'pending', // pending | clear | flagged | error
            'flags' => array_values($flags),                  // [{code, label, severity, source, related?}]
            'source' => $c['photo_check_source'] ?? '',        // basic | basic+ai | basic+ai_failed
            'sensitive' => ! empty($c['photo_sensitive']),        // blur until clicked
            'review' => $c['photo_review'] ?? '',              // '' | ok | kept
            'reviewed_by' => $c['photo_reviewed_by'] ?? '',
            'reviewed_at' => $reviewedAt ? date('M j, Y g:i A', strtotime($reviewedAt)) : '',
            'needs_review' => self::photoNeedsReview($c),
        ];
    }

    private function reporterName(array $c): string
    {
        $anonymous = ! empty($c['is_anonymous']) || empty($c['reporter_name']);

        return $anonymous ? 'Anonymous' : $c['reporter_name'];
    }

    // Shapes a concern for the admin views. Names are never shown for anonymous reports.
    private function present(array $c): array
    {
        [$icon, $color] = self::ICONS[$c['category']] ?? self::ICONS['Other'];

        return [
            'ref' => $c['tracking_code'],
            'title' => mb_strimwidth($c['description'], 0, 60, '...'),
            'cat' => $c['category'],
            'zone' => $c['purok'],
            'reporter' => $this->reporterName($c),
            'contact' => $c['contact'] ?? '',
            'desc' => $c['description'],
            'filed' => date('M j, Y', strtotime($c['created_at'])),
            'status' => $c['status'] ?? 'pending',
            'assigned' => $c['assigned_to'] ?? '',
            'internal' => $c['internal_notes'] ?? '',
            'public' => $c['public_update'] ?? '',
            'blotter' => $c['blotter_ref'] ?? '',
            // Officials-only photo route, never a public /storage link
            'evidence' => ! empty($c['evidence_path']) ? url('/admin/concerns/'.rawurlencode($c['tracking_code']).'/photo') : '',
            'anonymous' => ! empty($c['is_anonymous']) || empty($c['reporter_name']),
            'photo' => self::photoFor($c),
            // "Fixed in Alejal" story on the home page (see Admin\StoryController)
            'story' => [
                'public' => ! empty($c['story_public']),
                'note' => $c['story_note'] ?? '',
                'photo' => ! empty($c['story_photo_path']) ? Storage::disk('public')->url($c['story_photo_path']) : '',
            ],
            'icon' => $icon,
            'color' => $color,
        ];
    }
}
