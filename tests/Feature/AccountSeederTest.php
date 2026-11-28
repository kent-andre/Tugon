<?php

use App\Models\Admin;
use Database\Seeders\AccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('seeding without a captain email and password skips the captain instead of failing', function () {
    config(['pabarang.admin_email' => null, 'pabarang.admin_password' => null]);

    $this->seed(AccountSeeder::class);

    expect(Admin::where('role', 'captain')->exists())->toBeFalse()
        ->and(Admin::where('email', 'secretary@pabarang.test')->exists())->toBeTrue();
});

test('seeding creates the captain from the configured email and password', function () {
    config(['pabarang.admin_email' => 'Captain@Pabarang.test', 'pabarang.admin_password' => 'Barangay#Alejal1']);

    $this->seed(AccountSeeder::class);

    $captain = Admin::where('email', 'captain@pabarang.test')->first();
    expect($captain->role)->toBe('captain')
        ->and(Hash::check('Barangay#Alejal1', $captain->password))->toBeTrue();
});

test('seeding again keeps a changed password and a disabled account as they are', function () {
    config(['pabarang.admin_email' => 'captain@pabarang.test', 'pabarang.admin_password' => 'Barangay#Alejal1']);
    $this->seed(AccountSeeder::class);

    Admin::where('email', 'secretary@pabarang.test')->first()
        ->update(['password' => 'Changed#Pass99', 'is_active' => false]);

    $this->seed(AccountSeeder::class);

    $secretary = Admin::where('email', 'secretary@pabarang.test')->first();
    expect(Hash::check('Changed#Pass99', $secretary->password))->toBeTrue()
        ->and($secretary->is_active)->toBeFalse();
});
