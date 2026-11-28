<?php

use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

/**
 * @return array<string, string>
 */
function correctedDetails(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Juan',
        'middle_name' => '',
        'last_name' => 'Santos',
        'civil_status' => 'Married',
        'occupation' => 'Farmer',
        'email' => 'Juan.Santos@Example.com',
        'contact' => '09181234567',
        'emergency_contact' => 'Maria Santos, 09191234567',
        'purok' => 'Purok 4',
        'address' => 'Purok 4, Barangay Alejal',
    ], $overrides);
}

test('the profile page explains how to correct details instead of a form that saves nothing', function () {
    signInAsResident();

    $this->get('/profile')
        ->assertOk()
        ->assertSee('Need to correct something?')
        ->assertDontSee('Demo only')
        ->assertDontSee('changeRequestModal');
});

test('the captain can correct an approved resident\'s details', function () {
    $resident = signInAsResident();
    session()->forget(['resident_logged_in', 'resident']);
    signInAsCaptain();
    DB::table('resident_password_resets')->insert(['email' => 'juan@example.com', 'token_hash' => 'x', 'created_at' => now()]);

    $this->postJson("/admin/accounts/{$resident->id}/details", correctedDetails())
        ->assertOk()
        ->assertJsonPath('resident.name', 'Juan Santos')
        ->assertJsonPath('resident.email', 'juan.santos@example.com');

    expect($resident->fresh())
        ->last_name->toBe('Santos')
        ->civil_status->toBe('Married')
        ->purok->toBe('Purok 4');
    // A reset link sent to the old email stops working
    expect(DB::table('resident_password_resets')->where('email', 'juan@example.com')->exists())->toBeFalse();
    expect(DB::table('audit_logs')->where('action', 'like', 'Corrected resident account%')->exists())->toBeTrue();
});

test('a correction cannot take an email another account uses', function () {
    $resident = signInAsResident();
    Resident::create([
        'first_name' => 'Ana', 'last_name' => 'Reyes', 'email' => 'ana@example.com', 'password' => 'x',
        'purok' => 'Purok 1', 'address' => 'Purok 1', 'contact' => '09170000000', 'status' => 'approved',
    ]);
    signInAsCaptain();

    $this->postJson("/admin/accounts/{$resident->id}/details", correctedDetails(['email' => 'ANA@example.com']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('staff cannot correct resident details', function () {
    $resident = signInAsResident();
    signInAsOfficial('staff');

    $this->postJson("/admin/accounts/{$resident->id}/details", correctedDetails())->assertForbidden();
});

test('a signed-in resident sees a correction on their next page without logging in again', function () {
    $resident = signInAsResident();
    $resident->update(['first_name' => 'Johnny', 'last_name' => 'Santos']);

    $this->get('/home')->assertOk();

    expect(session('resident.full_name'))->toBe('Johnny Santos');
});
