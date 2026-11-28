<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendResidentPush;
use App\Models\DocumentRequest;
use App\Support\Audit;
use App\Support\Current;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentRequestController extends Controller
{
    public function index()
    {
        $docTypes = collect(config('pabarang.doc_types'))
            ->map(fn ($t) => ['name' => $t['name'], 'icon' => $t['icon']]);

        $requests = DocumentRequest::with(['resident', 'logs'])->latest()->get()
            ->map->toAdminArray()->values();

        return view('admin.documents', compact('docTypes', 'requests'));
    }

    /** Status change from the drawer (AJAX). Returns the updated request. */
    public function update(Request $request, DocumentRequest $document)
    {
        $data = $request->validate([
            'status' => 'required|in:processing,ready,completed,rejected',
            'note' => 'nullable|string|max:1000',
            'assessed' => 'nullable|boolean',
        ]);

        $from = $document->status;
        $to = $data['status'];
        $note = trim((string) ($data['note'] ?? ''));

        if (! in_array($to, DocumentRequest::NEXT[$from] ?? [], true)) {
            return response()->json(['message' => "A {$from} request can't be moved to {$to}. Refresh the page."], 422);
        }
        if ($to === 'rejected' && $note === '') {
            return response()->json(['message' => 'Add a reason so the resident knows what to fix.'], 422);
        }
        if ($document->type === 'indigency' && in_array($from, ['pending', 'processing'], true) && array_key_exists('assessed', $data)) {
            $document->assessed = (bool) $data['assessed'];
        }
        if ($to === 'ready' && $document->type === 'indigency' && ! $document->assessed) {
            return response()->json(['message' => 'Complete the social worker assessment first.'], 422);
        }

        DB::transaction(function () use ($document, $to, $note) {
            $document->status = $to;
            $document->note = $note !== '' ? $note : null;
            $document->handled_by = Current::adminId();
            $document->save();
            $document->logs()->create(['status' => $to, 'admin_id' => Current::adminId()]);
        });

        Audit::log("Document request: {$from} -> {$to}", $document->ref, array_filter([
            'type' => $document->type,
            'note' => $note ?: null,
        ]));

        $this->notifyResident($document, $to, $note);

        return response()->json(['request' => $document->fresh(['resident', 'logs'])->toAdminArray()]);
    }

    /** Phone notification to the resident about the new status of their request. */
    private function notifyResident(DocumentRequest $document, string $status, string $note): void
    {
        $replace = ['type' => $document->typeName(), 'ref' => $document->ref];
        $body = match ($status) {
            'processing' => __('Your :type request (:ref) is now being processed.', $replace),
            'ready' => __('Your :type (:ref) is ready for pickup at the barangay hall.', $replace),
            'completed' => __('Your :type (:ref) has been released. Thank you!', $replace),
            'rejected' => __('Your :type request (:ref) was not approved: :reason', $replace + ['reason' => mb_strimwidth($note, 0, 140, '...')]),
            default => null,
        };

        if ($body !== null) {
            SendResidentPush::toResident($document->resident_id, __('Document request update'), $body, url('/my-reports'), 'document-'.$document->ref);
        }
    }

    /**
     * Printable copy of the requested document (certificate, clearance, appointment slip),
     * once it is ready for pickup. Uses the date it was marked ready, so reprints match.
     */
    public function printDocument(DocumentRequest $document): View
    {
        abort_unless(in_array($document->status, ['ready', 'completed'], true), 422, 'Only requests that are ready for pickup can be printed.');

        $document->loadMissing(['resident', 'logs']);
        $resident = $document->resident;
        // "Other: Enrollment" is stored so admins see it was typed in; the paper shows just "Enrollment".
        $details = collect($document->details ?? [])
            ->map(fn ($value) => preg_replace('/^Other:\s*/', '', (string) $value))
            ->all();
        $readyLog = $document->logs->firstWhere('status', 'ready');
        $issued = $readyLog ? $readyLog->created_at : now();

        $fullName = $resident
            ? trim(collect([
                $resident->first_name,
                $resident->middle_name ? mb_substr($resident->middle_name, 0, 1).'.' : null,
                $resident->last_name,
            ])->filter()->implode(' '))
            : $document->residentName();

        $barangay = config('pabarang.barangay_name');
        $address = collect([$resident?->purok, $barangay, config('pabarang.barangay_address')])->filter()->implode(', ');

        Audit::log('Printed document', $document->ref, ['type' => $document->type]);

        return view('admin.document-print', [
            'doc' => [
                'ref' => $document->ref,
                'type' => $document->type,
                'name' => $fullName,
                'age' => $resident?->birthdate?->age,
                'civil_status' => (string) ($resident?->civil_status ?? ''),
                'address' => $address,
                'details' => $details,
                'purpose' => (string) ($details['Purpose'] ?? ''),
                'copies' => max(1, min(10, (int) ($details['Copies'] ?? 1))),
                'issued' => $issued->format('jS \d\a\y \o\f F, Y'),
                'issued_short' => $issued->format('F j, Y'),
                'valid_until' => $issued->copy()->addMonths(6)->format('F j, Y'),
                'year_end' => $issued->copy()->endOfYear()->format('F j, Y'),
                'barangay' => $barangay,
                'barangay_address' => config('pabarang.barangay_address'),
                'captain' => config('pabarang.captain_name'),
            ],
        ]);
    }

    /** Uploaded ID / medical certificate. Private disk, admins only. */
    public function file(DocumentRequest $document, int $index)
    {
        $file = ($document->files ?? [])[$index] ?? null;
        abort_unless($file && Storage::disk('local')->exists($file['path']), 404);

        Audit::log('Viewed document request file', $document->ref, ['file' => $file['label'] ?? 'file']);

        return Storage::disk('local')->response($file['path'], $file['name'] ?? null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
