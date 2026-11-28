<?php

use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function tourResident(array $overrides = []): Resident
{
    $resident = Resident::create(array_merge([
        'first_name' => 'Maria',
        'last_name' => 'Santos',
        'birthdate' => '1992-03-04',
        'gender' => 'Female',
        'civil_status' => 'Single',
        'email' => 'maria@example.com',
        'password' => 'Resident123',
        'purok' => 'Purok 1',
        'address' => 'Purok 1, Barangay Alejal',
        'contact' => '09171234500',
        'id_type' => 'PhilSys National ID',
        'status' => 'approved',
    ], $overrides));

    session([
        'resident_logged_in' => true,
        'resident' => [
            'id' => $resident->id,
            'email' => $resident->email,
            'first_name' => $resident->first_name,
            'full_name' => 'Maria Santos',
            'purok' => $resident->purok,
        ],
    ]);

    return $resident;
}

test('a resident who has not taken the tour sees it on home', function () {
    tourResident();

    $this->get('/home')
        ->assertOk()
        ->assertSee('js/tour.js', false)
        ->assertSee('Welcome to Tugon');
});

test('finishing the tour records it so home no longer shows it', function () {
    $resident = tourResident();

    $this->postJson('/tour/complete')->assertOk()->assertJson(['ok' => true]);

    expect($resident->fresh()->tour_completed_at)->not->toBeNull();
    $this->get('/home')->assertOk()->assertDontSee('js/tour.js', false);
});

test('completing again keeps the first completion time', function () {
    $resident = tourResident(['tour_completed_at' => now()->subWeek()]);
    $first = $resident->tour_completed_at->toDateTimeString();

    $this->postJson('/tour/complete')->assertOk();

    expect($resident->fresh()->tour_completed_at->toDateTimeString())->toBe($first);
});

test('the tour can be replayed from settings', function () {
    tourResident(['tour_completed_at' => now()]);

    $this->get('/settings')->assertOk()->assertSee('/home?tour=1', false);
    $this->get('/home?tour=1')->assertOk()->assertSee('js/tour.js', false);
});

test('guests cannot record a tour', function () {
    $this->postJson('/tour/complete')->assertUnauthorized();
});
