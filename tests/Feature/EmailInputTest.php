<?php

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('registering with a list instead of an email shows a validation error, not a server error', function () {
    Storage::fake('local');
    Bus::fake();

    $this->post('/register', ['email' => ['juan@example.com']] + registrationWithBirthdate('1990-01-01'))
        ->assertRedirect()
        ->assertSessionHasErrors('email');
});

test('adding an official with a list instead of an email shows a validation error', function () {
    signInAsOfficial('captain');

    $this->post('/admin/official-accounts', [
        'name' => 'Kgd. Pedro Reyes', 'position' => 'Kagawad', 'role' => 'staff',
        'email' => ['pedro@example.com'], 'password' => 'Tanod#Bantay24',
    ])->assertRedirect()->assertSessionHasErrors('email');

    expect(Admin::where('role', 'staff')->exists())->toBeFalse();
});
