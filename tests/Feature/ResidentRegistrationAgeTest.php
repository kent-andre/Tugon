<?php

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

function registrationWithBirthdate(string $birthdate): array
{
    return [
        'first_name' => 'Juan',
        'last_name' => 'Reyes',
        'birthdate' => $birthdate,
        'gender' => 'Male',
        'civil_status' => 'Single',
        'email' => 'juan@example.com',
        'mobile_number' => '09171234567',
        'purok' => 'Purok 2',
        'address' => 'Purok 2, Barangay Alejal',
        'password' => 'Kalye#Tubig42',
        'password_confirmation' => 'Kalye#Tubig42',
        'id_type' => 'PhilSys National ID',
        'valid_id' => UploadedFile::fake()->image('id.jpg', 800, 500),
        'data_consent' => '1',
    ];
}

test('someone under 18 cannot create an account', function () {
    $this->post('/register', registrationWithBirthdate(now()->subYears(18)->addDay()->toDateString()))
        ->assertSessionHasErrors('birthdate');

    expect(Resident::where('email', 'juan@example.com')->exists())->toBeFalse();
});

test('someone who turns 18 today can create an account', function () {
    $this->post('/register', registrationWithBirthdate(now()->subYears(18)->toDateString()))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/register');

    expect(Resident::where('email', 'juan@example.com')->exists())->toBeTrue();
});
