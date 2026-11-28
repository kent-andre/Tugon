<?php

use App\Models\Admin;
use App\Models\Concern;
use App\Models\Official;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function signInAsCaptain(): Admin
{
    $admin = Admin::create([
        'name' => 'Hon. Liza Bugais Adran',
        'position' => 'Punong Barangay',
        'email' => 'captain@pabarang.test',
        'password' => 'Captain12345',
        'role' => 'captain',
        'is_active' => true,
    ]);
    session(['admin_logged_in' => true, 'admin' => $admin->sessionData()]);

    return $admin;
}

function signInAsResident(): Resident
{
    $resident = Resident::create([
        'first_name' => 'Juan',
        'last_name' => 'Dela Cruz',
        'birthdate' => '1990-05-12',
        'gender' => 'Male',
        'civil_status' => 'Single',
        'email' => 'juan@example.com',
        'password' => 'Resident123',
        'purok' => 'Purok 2',
        'address' => 'Purok 2, Barangay Alejal',
        'contact' => '09171234567',
        'id_type' => 'PhilSys National ID',
        'status' => 'approved',
    ]);
    session([
        'resident_logged_in' => true,
        'resident' => [
            'id' => $resident->id,
            'email' => $resident->email,
            'first_name' => $resident->first_name,
            'full_name' => 'Juan Dela Cruz',
            'purok' => $resident->purok,
        ],
    ]);

    return $resident;
}

test('public pages load', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/', '/check-status', '/login', '/admin-login', '/register', '/forgot-password',
    '/faq', '/services', '/emergency-hotlines',
]);

test('transparency link sends everyone to the landing page section', function () {
    $this->get('/transparency')->assertRedirect('/about#transparency');
});

test('3d map link opens the map in 3d view', function () {
    signInAsCaptain();

    $this->get('/admin/map/3d')->assertRedirect('/admin/map?view=3d');
});

test('admin pages load for the captain', function (string $uri) {
    signInAsCaptain();

    $this->get($uri)->assertOk();
})->with([
    '/admin/dashboard', '/admin/concerns', '/admin/map', '/admin/blotters',
    '/admin/password', '/admin/accounts', '/admin/announcements', '/admin/audit-log',
    '/admin/calendar', '/admin/documents', '/admin/official-accounts', '/admin/officials',
]);

test('resident pages load for an approved resident', function (string $uri) {
    signInAsResident();

    $this->get($uri)->assertOk();
})->with([
    '/home', '/announcements', '/request-document', '/my-reports', '/profile',
    '/settings', '/submit-concern', '/calendar', '/officials',
]);

test('profile shows the signed-in resident\'s own record', function () {
    signInAsResident();

    $this->get('/profile')
        ->assertOk()
        ->assertSee('Juan Dela Cruz')
        ->assertSee('Purok 2, Barangay Alejal')
        ->assertSee('09171234567')
        ->assertDontSee('Mabini Street')
        ->assertDontSee('ALJ-2026-0042')
        ->assertDontSee('Eddie Aguilar');
});

test('blotter report sends residents to the concern form', function () {
    signInAsResident();

    $this->get('/blotter-report')->assertRedirect('/submit-concern');
});

test('no page still loads the Lato font', function (string $uri) {
    signInAsCaptain();

    $this->get($uri)->assertOk()->assertDontSee('family=Lato', false);
})->with(['/admin/dashboard', '/admin/concerns', '/admin/accounts']);

test('an expired resident session never sends the resident back to a form post after login', function () {
    $this->post('/settings/password', ['current_password' => 'x'])->assertRedirect('/login');

    expect(session('intended_url'))->toBeNull();
});

test('a rejected resident without a saved reason gets a clean message', function () {
    $resident = signInAsResident();
    $resident->update(['status' => 'rejected', 'reject_reason' => null]);
    session()->flush();

    $this->from('/login')->post('/login', ['email' => 'juan@example.com', 'password' => 'Resident123'])
        ->assertSessionHasErrors(['login' => 'Your registration was not approved. Please visit the barangay hall.']);
});

test('signed-in residents see their portal link instead of Log in on public pages', function () {
    signInAsResident();

    $this->get('/about')->assertOk()
        ->assertSee('My account')
        ->assertDontSee('href="'.url('/login').'" class="btn btn-accent btn-login', false);
});

test('my reports only confirms a tracking code that belongs to the resident', function () {
    signInAsResident();

    $this->get('/my-reports?filed=PB-2026-FAKE99')
        ->assertOk()
        ->assertDontSee('Your tracking code is');
});

test('a concern recorded in the blotter cannot be moved back to pending', function () {
    signInAsCaptain();
    Concern::create([
        'tracking_code' => 'PB-2026-BLT001', 'category' => 'Noise', 'description' => 'Loud karaoke',
        'purok' => 'Purok 1', 'reporter_name' => 'Ana', 'contact' => '09171234567',
        'status' => 'blotter', 'blotter_ref' => 'BR-00001',
    ]);

    $this->postJson('/admin/concerns/PB-2026-BLT001', ['status' => 'pending'])->assertStatus(422);
    $this->postJson('/admin/concerns/PB-2026-BLT001', ['status' => 'resolved'])->assertOk();
});

test('the assign-to list shows real officials, not sample names', function () {
    signInAsCaptain();
    Official::create(['group' => 'tanod', 'name' => 'Renato P. Custodio', 'position' => 'Barangay Tanod', 'sort_order' => 1]);

    $this->get('/admin/concerns')
        ->assertOk()
        ->assertSee('Renato P. Custodio (Barangay Tanod)')
        ->assertDontSee('Elena P. Santos');
});
