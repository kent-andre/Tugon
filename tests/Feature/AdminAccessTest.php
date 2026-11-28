<?php

use App\Models\Admin;
use App\Models\Concern;
use App\Support\EmergencyTeam;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\DB;
use Illuminate\Testing\TestResponse;

uses(RefreshDatabase::class);

function signInAsOfficial(string $role, bool $isActive = true): Admin
{
    $admin = Admin::create([
        'name' => "Test {$role}",
        'position' => ucfirst($role),
        'email' => "{$role}@pabarang.test",
        'password' => 'Official12345',
        'role' => $role,
        'is_active' => $isActive,
    ]);
    session(['admin_logged_in' => true, 'admin' => $admin->sessionData()]);

    return $admin;
}

function makeConcern(array $overrides = []): Concern
{
    return Concern::create(array_merge([
        'tracking_code' => 'PB-2026-TEST1',
        'category' => 'Streetlights',
        'description' => 'Broken streetlight near the chapel',
        'purok' => 'Purok 3',
        'reporter_name' => 'Juan Dela Cruz',
        'contact' => '09171234567',
    ], $overrides));
}

test('staff cannot open captain and secretary pages', function (string $uri) {
    signInAsOfficial('staff');

    $this->get($uri)->assertForbidden();
})->with([
    '/admin/accounts', '/admin/audit-log', '/admin/documents',
    '/admin/announcements', '/admin/officials', '/admin/official-accounts',
]);

test('staff can open the pages every official uses', function (string $uri) {
    signInAsOfficial('staff');

    $this->get($uri)->assertOk();
})->with(['/admin/dashboard', '/admin/concerns', '/admin/map', '/admin/blotters', '/admin/calendar']);

test('secretary cannot manage official accounts', function () {
    signInAsOfficial('secretary');

    $this->get('/admin/official-accounts')->assertForbidden();
});

test('a disabled official is sent back to the login page', function () {
    signInAsOfficial('captain', isActive: false);

    $this->get('/admin/dashboard')->assertRedirect('/admin-login');
});

test('the emergency team status needs an active official', function () {
    signInAsOfficial('staff', isActive: false);

    $this->post('/admin/emergency-team', ['status' => array_key_first(EmergencyTeam::STATUSES)])
        ->assertRedirect('/admin-login');
});

test('staff cannot turn a concern into a blotter through the normal save', function () {
    signInAsOfficial('staff');
    makeConcern();

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'blotter', 'blotter_ref' => 'BLT-001'])
        ->assertUnprocessable();

    expect(Concern::first())->status->toBe('pending')->blotter_ref->toBeNull();
});

test('a concern that is already a blotter can still be saved', function () {
    signInAsOfficial('staff');
    makeConcern(['status' => 'blotter', 'blotter_ref' => 'BLT-001']);

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'blotter', 'internal_notes' => 'Called the complainant'])
        ->assertOk();

    expect(Concern::first())->blotter_ref->toBe('BLT-001');
});

test('changing a concern is written to the audit log', function () {
    signInAsOfficial('staff');
    makeConcern();

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'progress', 'assigned_to' => 'Tanod Cruz'])
        ->assertOk();

    $entry = DB::table('audit_logs')->where('category', 'Concerns')->value('action');
    expect($entry)->toContain('PB-2026-TEST1')
        ->toContain('status pending -> progress')
        ->toContain('assigned to none -> Tanod Cruz');
});

test('a concern can be rejected only with a reason for the resident', function () {
    signInAsOfficial('staff');
    makeConcern();

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'rejected'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('public_update');
    expect(Concern::first()->status)->toBe('pending');

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'rejected', 'public_update' => 'Duplicate of PB-2026-0001.'])
        ->assertOk();
    expect(Concern::first()->status)->toBe('rejected');

    $this->getJson('/concerns/status/PB-2026-TEST1')
        ->assertOk()
        ->assertJson(['status' => 'Rejected', 'note' => 'Duplicate of PB-2026-0001.']);
});

test('a concern recorded in the blotter cannot be rejected', function () {
    signInAsOfficial('staff');
    makeConcern(['status' => 'blotter', 'blotter_ref' => 'BR-00001']);

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'rejected', 'public_update' => 'Prank'])
        ->assertUnprocessable();

    expect(Concern::first()->status)->toBe('blotter');
});

test('a rejected concern cannot be recorded in the blotter', function () {
    signInAsOfficial('captain');
    makeConcern(['status' => 'rejected']);

    $this->postJson('/admin/concerns/PB-2026-TEST1/blotter', [
        'action' => 'record', 'type' => 'Other', 'complainant' => 'Juan Dela Cruz', 'respondent' => 'Pedro Reyes',
        'narrative' => 'Test', 'incident' => 'Nov 1, 2026, 10:00 AM', 'place' => 'Purok 3', 'recorded_by' => 'Secretary',
    ])->assertUnprocessable();

    expect(DB::table('blotters')->count())->toBe(0);
});

test('saving a concern without changes adds no audit entry', function () {
    signInAsOfficial('staff');
    makeConcern();

    $this->postJson('/admin/concerns/PB-2026-TEST1', ['status' => 'pending'])->assertOk();

    expect(DB::table('audit_logs')->where('category', 'Concerns')->count())->toBe(0);
});

test('logging out needs a POST request', function (string $uri) {
    $this->get($uri)->assertMethodNotAllowed();
})->with(['/logout', '/admin/logout']);

test('an official can log out', function () {
    signInAsOfficial('captain');

    $this->post('/admin/logout')->assertRedirect('/admin-login');
    $this->get('/admin/dashboard')->assertRedirect('/admin-login');
});

test('a resident who logs out lands on the login page', function () {
    session(['resident_logged_in' => true]);

    $this->post('/logout')->assertRedirect(route('login'));
});

test('the login page confirms the logout', function (string $uri, string $loginPage) {
    signInAsOfficial('captain');
    session(['resident_logged_in' => true]);

    $this->post($uri)->assertSessionHas('status', 'You have logged out successfully.');
    $this->get($loginPage)->assertSee('You have logged out successfully.');
})->with([
    'resident' => ['/logout', '/login'],
    'official' => ['/admin/logout', '/admin-login'],
]);

test('the login page shows no logout message on a normal visit', function () {
    $this->get('/login')->assertDontSee('You have logged out successfully.');
});

// Tests skip the CSRF check, so the expired-token error is handed to the exception handler directly.
test('logging out with an expired session goes to the login page, not a 419 error', function (string $uri, string $target) {
    $response = app(ExceptionHandler::class)->render(Request::create($uri, 'POST'), new TokenMismatchException);

    TestResponse::fromBaseResponse($response)->assertRedirect($target);
})->with([
    'resident' => ['/logout', '/login'],
    'official' => ['/admin/logout', '/admin-login'],
]);

test('an expired session on any other form still shows the 419 page', function () {
    $response = app(ExceptionHandler::class)->render(Request::create('/concerns', 'POST'), new TokenMismatchException);

    expect($response->getStatusCode())->toBe(419);
});

test('an official account needs a strong temporary password', function (string $password) {
    signInAsOfficial('captain');

    $this->post('/admin/official-accounts', [
        'name' => 'Kgd. Pedro Reyes', 'position' => 'Kagawad', 'role' => 'staff',
        'email' => 'pedro.reyes@example.com', 'password' => $password,
    ])->assertSessionHasErrors('password');

    expect(Admin::where('email', 'pedro.reyes@example.com')->exists())->toBeFalse();
})->with([
    'only 8 letters and digits' => ['barangay1'],
    'contains their name' => ['Pedro#2026x'],
]);

test('an official account is created with a strong temporary password', function () {
    signInAsOfficial('captain');

    $this->post('/admin/official-accounts', [
        'name' => 'Kgd. Pedro Reyes', 'position' => 'Kagawad', 'role' => 'staff',
        'email' => 'pedro.reyes@example.com', 'password' => 'Tanod#Bantay24',
    ])->assertSessionHasNoErrors();

    expect(Admin::where('email', 'pedro.reyes@example.com')->exists())->toBeTrue();
});

test('resetting an official password to a weak one is refused', function () {
    signInAsOfficial('captain');
    $staff = Admin::create([
        'name' => 'Mr. Ramon Cruz', 'position' => 'Tanod', 'email' => 'ramon@example.com',
        'password' => 'Tanod#Bantay24', 'role' => 'staff', 'is_active' => true,
    ]);

    $this->post("/admin/official-accounts/{$staff->id}", [
        'name' => 'Mr. Ramon Cruz', 'position' => 'Tanod', 'role' => 'staff', 'is_active' => '1', 'password' => 'password1',
    ])->assertSessionHasErrors('password');
});

test('dashboard totals are counted correctly', function () {
    signInAsOfficial('captain');
    makeConcern();
    makeConcern(['tracking_code' => 'PB-2026-TEST2', 'status' => 'resolved']);
    makeConcern(['tracking_code' => 'PB-2026-TEST3', 'status' => 'blotter']);
    makeConcern(['tracking_code' => 'PB-2026-TEST4', 'status' => 'rejected']);

    $this->get('/admin/dashboard')
        ->assertOk()
        ->assertViewHas('counts', fn (array $counts) => $counts['total'] === 4
            && $counts['pending'] === 1
            && $counts['progress'] === 1
            && $counts['resolved'] === 1
            && $counts['rejected'] === 1);
});

test('an official\'s new password must meet the same strong rule as residents', function () {
    signInAsOfficial('secretary');

    $this->post('/admin/password', ['current_password' => 'Official12345', 'password' => 'password1', 'password_confirmation' => 'password1'])
        ->assertSessionHasErrors('password');

    $this->post('/admin/password', ['current_password' => 'Official12345', 'password' => 'Tg!x93kQpz', 'password_confirmation' => 'Tg!x93kQpz'])
        ->assertSessionHasNoErrors();
});

test('calendar changes are filed under Calendar in the audit log', function () {
    signInAsOfficial('captain');

    $this->postJson('/admin/calendar/events', ['title' => 'Assembly', 'category' => 'assembly', 'starts_at' => now()->addDay()->format('Y-m-d\TH:i')])
        ->assertOk();

    $this->get('/admin/audit-log')->assertOk()->assertSee('cat-badge cat-calendar', false);
});
