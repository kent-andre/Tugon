<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Support\AuditLog;
use App\Support\StrongPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

// Official Accounts page (Punong Barangay only): add officials, change their
// role, disable them, or set a temporary password.
class OfficialAccountController extends Controller
{
    public function index()
    {
        return view('admin.official-accounts', [
            'admins' => Admin::orderByRaw("role = 'captain' desc")->orderBy('name')->get(),
            'roles' => Admin::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        // Emails are stored lowercase, so the unique check must compare lowercase too
        // Only a text value is cleaned; anything else is left for validation to refuse
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')],
            'role' => ['required', Rule::in(array_keys(Admin::ROLES))],
            'password' => $this->temporaryPasswordRules(true, [$request->input('name'), $request->input('email')]),
        ], StrongPassword::messages());
        $data['email'] = strtolower(trim($data['email']));

        $admin = Admin::create($data);
        AuditLog::record("Added official account for {$admin->name} ({$admin->position})", 'Accounts');

        return back()->with('ok', "Account created for {$admin->name}. Give them the temporary password and ask them to change it.");
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:120'],
            'role' => ['required', Rule::in(array_keys(Admin::ROLES))],
            'is_active' => ['required', 'boolean'],
            'password' => $this->temporaryPasswordRules(false, [$request->input('name'), $admin->email]),
        ], StrongPassword::messages());

        // You cannot lock yourself out.
        if ($admin->id === session('admin.id') && ($data['role'] !== 'captain' || ! $data['is_active'])) {
            return back()->withErrors(['account' => 'You cannot change your own role or disable your own account.']);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);
        AuditLog::record("Updated official account for {$admin->name}".(isset($data['password']) ? ', password reset' : ''), 'Accounts');

        return back()->with('ok', "Saved changes for {$admin->name}.");
    }

    /**
     * The same strong rule residents get, for the temporary password the Punong Barangay
     * types. Officials can see every resident's personal data, so their accounts need it most.
     * This form has no "confirm password" field, so that part of the rule is left out.
     *
     * @param  array<int, mixed>  $personal  name and email, which the password may not contain
     * @return array<int, mixed>
     */
    private function temporaryPasswordRules(bool $required, array $personal): array
    {
        $personal = array_map(
            fn ($value): string => is_string($value) ? preg_replace('/^(Hon\.|Kgd\.|Mr\.|Ms\.|Mrs\.)\s*/i', '', $value) : '',
            $personal
        );
        $rules = array_filter(
            StrongPassword::rules($personal),
            fn ($rule): bool => ! in_array($rule, ['required', 'confirmed'], true)
        );

        return [$required ? 'required' : 'nullable', ...array_values($rules)];
    }

    // Any official can change their own password.
    public function passwordForm()
    {
        return view('admin.password');
    }

    public function changePassword(Request $request)
    {
        $admin = Admin::findOrFail(session('admin.id'));

        // Same strong rule as residents: officials can see every resident's personal data
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => array_merge(
                StrongPassword::rules([preg_replace('/^(Hon\.|Kgd\.|Mr\.|Ms\.|Mrs\.)\s*/i', '', $admin->name), $admin->email]),
                ['different:current_password']
            ),
        ], [
            'password.different' => 'The new password must be different from the current one.',
        ] + StrongPassword::messages());

        if (! Hash::check($data['current_password'], $admin->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $admin->update(['password' => $data['password']]);
        AuditLog::record('Changed own password', 'Accounts');

        return back()->with('ok', 'Your password was changed.');
    }
}
