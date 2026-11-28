<?php

use App\Models\Official;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
});

test('demo officials replace the council and the real council comes back unchanged', function () {
    $real = Official::create(['group' => 'council', 'name' => 'Real Captain', 'position' => 'Punong Barangay', 'term' => '2023 - 2026']);
    $tanod = Official::create(['group' => 'tanod', 'name' => 'Real Tanod', 'position' => 'Barangay Tanod']);

    $this->artisan('officials:demo')->assertSuccessful();

    expect(Official::where('name', 'Real Captain')->exists())->toBeFalse()
        ->and(Official::where('group', 'council')->count())->toBe(10)
        ->and(Official::where('group', 'council')->whereNull('birthdate')->exists())->toBeFalse()
        ->and($tanod->fresh())->not->toBeNull();

    $this->artisan('officials:demo --restore')->assertSuccessful();

    expect(Official::where('group', 'council')->pluck('name')->all())->toBe(['Real Captain'])
        ->and(Official::find($real->id)->term)->toBe('2023 - 2026')
        ->and(Official::where('group', 'tanod')->count())->toBe(1);
});

test('demo officials cannot be swapped in twice, so the saved real council is never overwritten', function () {
    Official::create(['group' => 'council', 'name' => 'Real Captain', 'position' => 'Punong Barangay']);

    $this->artisan('officials:demo')->assertSuccessful();
    $this->artisan('officials:demo')->assertFailed();
    $this->artisan('officials:demo --restore')->assertSuccessful();

    expect(Official::where('group', 'council')->pluck('name')->all())->toBe(['Real Captain']);
});
