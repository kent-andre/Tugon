<?php

use App\Models\Concern;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
    Bus::fake();
});

function registrationInPurok(string $purok): array
{
    return [
        'first_name' => 'Juan',
        'last_name' => 'Reyes',
        'birthdate' => '1990-01-01',
        'gender' => 'Male',
        'civil_status' => 'Single',
        'email' => 'juan@example.com',
        'mobile_number' => '09171234567',
        'purok' => $purok,
        'address' => 'Barangay Alejal',
        'password' => 'Kalye#Tubig42',
        'password_confirmation' => 'Kalye#Tubig42',
        'id_type' => 'PhilSys National ID',
        'valid_id' => UploadedFile::fake()->image('id.jpg', 800, 500),
        'data_consent' => '1',
    ];
}

test('registration accepts the lettered puroks', function (string $purok) {
    $this->post('/register', registrationInPurok($purok))->assertSessionHasNoErrors();

    expect(Resident::first()->purok)->toBe($purok);
})->with(['Purok 1A', 'Purok 7B', 'Purok 9C']);

test('registration refuses a purok that is not on the list', function () {
    $this->post('/register', registrationInPurok('Purok 10'))->assertSessionHasErrors('purok');

    expect(Resident::count())->toBe(0);
});

test('a concern can be reported from a lettered purok', function () {
    $this->postJson('/concerns', [
        'category' => 'Streetlights',
        'description' => 'Streetlight is out',
        'purok' => 'Purok 7A',
        'contact' => '09171234567',
        'evidence' => UploadedFile::fake()->image('photo.jpg'),
        'data_consent' => '1',
    ])->assertCreated();

    expect(Concern::first()->purok)->toBe('Purok 7A');
});
