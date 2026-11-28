<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationDecision;
use App\Models\Resident;
use App\Support\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

// Admin Resident Accounts page: review registrations, approve or reject them.
class ResidentAccountController extends Controller
{
    public function index()
    {
        $residents = Resident::orderByRaw("status = 'pending' desc")
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Resident $r) => $this->present($r))
            ->all();

        return view('admin.accounts', ['residents' => $residents]);
    }

    public function approve(Resident $resident)
    {
        abort_unless($resident->status === 'pending', 422, 'Only pending registrations can be approved.');

        // Resident ID like ALJ-2026-0001, numbered per year.
        $no = DB::transaction(function () use ($resident) {
            $year = now()->year;
            $last = Resident::where('resident_no', 'like', "ALJ-{$year}-%")->lockForUpdate()->max('resident_no');
            $next = $last ? ((int) substr($last, -4)) + 1 : 1;
            $no = sprintf('ALJ-%d-%04d', $year, $next);

            $resident->update(['status' => 'approved', 'resident_no' => $no, 'approved_at' => now(), 'reject_reason' => null]);

            return $no;
        });

        AuditLog::record("Approved resident account {$no}", 'Accounts');
        $this->notifyResident($resident, new RegistrationDecision($resident->first_name, true, residentNo: $no));

        return response()->json(['ok' => true, 'resident_id' => $no]);
    }

    public function reject(Request $request, Resident $resident)
    {
        abort_unless($resident->status === 'pending', 422, 'Only pending registrations can be rejected.');
        $data = $request->validate(['reason' => ['required', 'string', 'max:300']]);

        $resident->update(['status' => 'rejected', 'reject_reason' => $data['reason']]);
        AuditLog::record("Rejected resident registration #{$resident->id}", 'Accounts');
        $this->notifyResident($resident, new RegistrationDecision($resident->first_name, false, reason: $data['reason']));

        return response()->json(['ok' => true]);
    }

    /**
     * Corrects an approved resident's details after they show proof at the barangay hall
     * (residents cannot edit their own record). Birthdate, gender and the ID stay as registered.
     */
    public function updateDetails(Request $request, Resident $resident)
    {
        abort_unless($resident->status === 'approved', 422, 'Only approved accounts can be corrected.');
        // Emails are stored lowercase, so the unique check must compare lowercase too
        // Only a text value is cleaned; anything else is left for validation to refuse
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'civil_status' => ['required', Rule::in(['Single', 'Married', 'Widowed', 'Separated'])],
            'occupation' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('residents', 'email')->ignore($resident->id)],
            'contact' => ['required', 'regex:/^09\d{9}$/'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
            'purok' => ['required', Rule::in(config('pabarang.puroks'))],
            'address' => ['required', 'string', 'max:255'],
        ], [
            'email.unique' => 'Another account already uses this email.',
            'contact.regex' => 'Enter the mobile number as 09XXXXXXXXX.',
        ]);
        $oldEmail = $resident->email;

        $resident->fill($data);
        $changed = array_keys($resident->getDirty());
        $resident->save();

        if ($oldEmail !== $resident->email) {
            // A reset link sent to the old address stops working
            DB::table('resident_password_resets')->where('email', $oldEmail)->delete();
        }
        if ($changed !== []) {
            $fields = implode(', ', array_map(fn ($f) => str_replace('_', ' ', $f), $changed));
            AuditLog::record("Corrected resident account {$resident->resident_no}: {$fields}", 'Accounts');
        }

        return response()->json(['ok' => true, 'resident' => $this->present($resident->fresh())]);
    }

    /**
     * Queues the decision email. A mail or queue problem never undoes the decision;
     * the resident still sees it when they try to log in.
     */
    private function notifyResident(Resident $resident, RegistrationDecision $mail): void
    {
        if (! $resident->email) {
            return;
        }

        try {
            Mail::to($resident->email)->queue($mail);
        } catch (Throwable $e) {
            report($e);
        }
    }

    // The ID photo is private, so it is only sent to a logged-in official.
    public function idPhoto(Resident $resident)
    {
        abort_unless($resident->valid_id_path && Storage::disk('local')->exists($resident->valid_id_path), 404);

        return Storage::disk('local')->response($resident->valid_id_path);
    }

    // Keys match what the Resident Accounts page reads.
    private function present(Resident $r): array
    {
        return [
            'id' => $r->id,
            'name' => trim("{$r->first_name} {$r->last_name}"),
            'fullName' => $r->fullName(),
            'status' => $r->status,
            'zone' => $r->purok ?? '',
            'contact' => $r->contact ?? '',
            'registered' => $r->created_at->format('M j, Y'),
            'residentId' => $r->resident_no,
            'approvedOn' => $r->approved_at?->format('M j, Y'),
            'birthdateLabel' => $r->birthdate?->format('F j, Y') ?? 'Not provided',
            'age' => $r->birthdate?->age ?? '',
            'gender' => $r->gender ?? '',
            'civil_status' => $r->civil_status ?? '',
            'occupation' => $r->occupation,
            'email' => $r->email,
            'emergency' => $r->emergency_contact,
            'address' => $r->address ?? '',
            'idType' => $r->id_type ?: 'Valid ID',
            'idUrl' => $r->valid_id_path ? url("/admin/accounts/{$r->id}/id") : '',
            // Photo check of the ID (CheckUploadedIdPhoto). Null until it has run.
            'idCheck' => $r->id_check,
            'reason' => $r->reject_reason ?? '',
            // Saved values for the Edit details form
            'edit' => $r->only(['first_name', 'middle_name', 'last_name', 'civil_status', 'occupation', 'email', 'contact', 'emergency_contact', 'purok', 'address']),
        ];
    }
}
