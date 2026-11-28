<?php

use App\Mail\RegistrationDecision;
use App\Models\Admin;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();

    $admin = Admin::create([
        'name' => 'Hon. Liza Bugais Adran',
        'position' => 'Punong Barangay',
        'email' => 'captain@pabarang.test',
        'password' => 'Captain12345',
        'role' => 'captain',
        'is_active' => true,
    ]);
    session(['admin_logged_in' => true, 'admin' => $admin->sessionData()]);

    $this->resident = Resident::create([
        'first_name' => 'Maria',
        'last_name' => 'Santos',
        'birthdate' => '1995-03-08',
        'gender' => 'Female',
        'civil_status' => 'Single',
        'email' => 'maria@example.com',
        'password' => 'Resident123',
        'purok' => 'Purok 3',
        'address' => 'Purok 3, Barangay Alejal',
        'contact' => '09181234567',
        'id_type' => 'PhilSys National ID',
        'status' => 'pending',
    ]);
});

test('approving a registration emails the resident their Resident ID', function () {
    $response = $this->postJson("/admin/accounts/{$this->resident->id}/approve")->assertOk();

    Mail::assertQueued(RegistrationDecision::class, fn (RegistrationDecision $mail) => $mail->hasTo('maria@example.com')
        && $mail->approved
        && $mail->residentNo === $response->json('resident_id'));
});

test('rejecting a registration emails the resident the reason', function () {
    $this->postJson("/admin/accounts/{$this->resident->id}/reject", ['reason' => 'The ID photo is blurry.'])->assertOk();

    Mail::assertQueued(RegistrationDecision::class, fn (RegistrationDecision $mail) => $mail->hasTo('maria@example.com')
        && ! $mail->approved
        && $mail->reason === 'The ID photo is blurry.');
});

test('the decision email shows the Resident ID or the reason', function () {
    expect((new RegistrationDecision('Maria', true, residentNo: 'ALJ-2026-0007'))->render())
        ->toContain('Your account is approved')
        ->toContain('ALJ-2026-0007');

    expect((new RegistrationDecision('Maria', false, reason: 'The ID photo is blurry.'))->render())
        ->toContain('not approved')
        ->toContain('The ID photo is blurry.');
});

test('a mail problem never undoes the decision', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('Queue table missing'));

    $this->postJson("/admin/accounts/{$this->resident->id}/approve")->assertOk();

    expect($this->resident->fresh()->status)->toBe('approved');
});
