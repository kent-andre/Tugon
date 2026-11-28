<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Resident;
use Illuminate\Database\Seeder;

// Official accounts and sample residents for testing. Safe to run again: an account that
// already exists is left as it is, so a re-run never resets a password or re-enables an account.
// The Punong Barangay account uses ADMIN_EMAIL and ADMIN_PASSWORD from .env.
class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $captainEmail = strtolower(trim((string) config('pabarang.admin_email')));
        $captainPassword = (string) config('pabarang.admin_password');

        if ($captainEmail === '' || $captainPassword === '') {
            $this->command?->warn('ADMIN_EMAIL or ADMIN_PASSWORD is empty in .env, so no Punong Barangay account was created.');
        } else {
            Admin::firstOrCreate(['email' => $captainEmail], [
                'name' => config('pabarang.captain_name'),
                'position' => 'Punong Barangay',
                'password' => $captainPassword,
                'role' => 'captain',
                'is_active' => true,
            ]);
        }

        // Test accounts for the other two roles. Change or delete before the real use.
        Admin::firstOrCreate(['email' => 'secretary@pabarang.test'], [
            'name' => 'Ms. Maria L. Santos', 'position' => 'Barangay Secretary',
            'password' => 'Secretary123', 'role' => 'secretary', 'is_active' => true,
        ]);
        Admin::firstOrCreate(['email' => 'staff@pabarang.test'], [
            'name' => 'Mr. Federico L. Bautista', 'position' => 'Chief Barangay Tanod',
            'password' => 'Staff12345', 'role' => 'staff', 'is_active' => true,
        ]);

        // Approved sample resident (replaces the old config/residents.php login).
        Resident::firstOrCreate(['email' => 'kentandreaguilar@gmail.com'], [
            'first_name' => 'Kent Andre', 'last_name' => 'Aguilar', 'birthdate' => '2007-03-15',
            'gender' => 'Male', 'civil_status' => 'Single', 'purok' => 'Purok 1',
            'address' => 'Purok 1, Barangay Alejal', 'contact' => '09171234567',
            'id_type' => 'Student ID', 'password' => 'Resident123',
            'status' => 'approved', 'resident_no' => 'ALJ-2026-0001', 'approved_at' => now(),
        ]);

        // Pending sample, so the approve and reject buttons can be tested.
        Resident::firstOrCreate(['email' => 'juan.delacruz@example.com'], [
            'first_name' => 'Juan', 'middle_name' => 'Santos', 'last_name' => 'Dela Cruz',
            'birthdate' => '1990-06-02', 'gender' => 'Male', 'civil_status' => 'Married',
            'occupation' => 'Farmer', 'purok' => 'Purok 3', 'address' => 'Purok 3, Barangay Alejal',
            'contact' => '09181234567', 'emergency_contact' => 'Rosa Dela Cruz - 09191234567',
            'id_type' => 'PhilSys National ID', 'password' => 'Resident123', 'status' => 'pending',
        ]);
    }
}
