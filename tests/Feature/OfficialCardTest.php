<?php

use App\Models\Admin;
use App\Models\Official;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('an official card shows the saved details, with the age worked out from the birthdate', function () {
    $this->travelTo('2026-11-20');
    Official::create([
        'group' => 'council', 'name' => 'Juan Dela Cruz', 'position' => 'Barangay Kagawad',
        'committee' => 'Committee on Health', 'term' => '2023 - 2026',
        'birthdate' => '1980-05-14', 'bio' => 'Serving Purok 3 since 2018.', 'email' => 'juan.delacruz@example.com',
    ]);

    $this->get('/about')->assertOk()
        ->assertSee('juan.delacruz@example.com')
        ->assertSee('id="officialCard"', false)
        ->assertSee('Committee on Health')
        ->assertSee('May 14, 1980')
        ->assertSee('46 years old')
        ->assertSee('Serving Purok 3 since 2018.');
});

test('an official card leaves out details that were never entered', function () {
    Official::create(['group' => 'council', 'name' => 'Maria Santos', 'position' => 'Barangay Kagawad']);

    $this->get('/about')->assertOk()
        ->assertSee('Maria Santos')
        ->assertDontSee('years old');
});

test('the captain can save an official birthdate and about text', function () {
    $captain = Admin::create([
        'name' => 'Test Captain', 'position' => 'Captain', 'email' => 'captain@pabarang.test',
        'password' => 'Official12345', 'role' => 'captain', 'is_active' => true,
    ]);
    session(['admin_logged_in' => true, 'admin' => $captain->sessionData()]);
    $official = Official::create(['group' => 'council', 'name' => 'Juan Dela Cruz', 'position' => 'Barangay Kagawad']);

    $this->put(route('admin.officials.update', $official), [
        'group' => 'council', 'name' => 'Juan Dela Cruz', 'position' => 'Barangay Kagawad',
        'birthdate' => '1980-05-14', 'bio' => 'Serving Purok 3 since 2018.',
    ])->assertSessionHasNoErrors();

    expect($official->fresh()->birthdate->toDateString())->toBe('1980-05-14')
        ->and($official->fresh()->bio)->toBe('Serving Purok 3 since 2018.');
});
