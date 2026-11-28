<?php

use App\Models\Blotter;
use App\Models\Official;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeBlotter(array $overrides = []): Blotter
{
    return Blotter::create(array_merge([
        'type' => 'Boundary Dispute', 'zone' => 'Purok 3',
        'complainant' => 'Juan Dela Cruz', 'respondent' => 'Pedro Penduko',
        'narrative' => 'Fence moved', 'incident' => '2026-11-01 10:00', 'place' => 'Purok 3',
        'recorded_by' => 'Secretary', 'status' => 'filed',
    ], $overrides));
}

test('an escalated case prints its certification to file action', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'escalated', 'cfa_no' => 'CFA-2026-0001']);

    $this->get("/admin/blotters/{$blotter->id}/cfa")
        ->assertOk()
        ->assertSee('CERTIFICATION TO FILE ACTION')
        ->assertSee('CFA-2026-0001')
        ->assertSee('Juan Dela Cruz')
        ->assertSee('Pedro Penduko');
});

test('a case that was not escalated has no CFA to print', function () {
    signInAsCaptain();
    $blotter = makeBlotter();

    $this->get("/admin/blotters/{$blotter->id}/cfa")->assertStatus(422);
});

test('a CFA cannot be issued before any hearing is held', function (array $overrides) {
    signInAsCaptain();
    $blotter = makeBlotter($overrides);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'escalate'])
        ->assertStatus(422)
        ->assertJsonFragment(['message' => 'A CFA can only be issued after a hearing has been held. Schedule a hearing first.']);

    expect($blotter->fresh()->status)->toBe($overrides['status'] ?? 'filed')
        ->and($blotter->fresh()->cfa_no)->toBeNull();
})->with([
    'newly filed, no hearing' => [[]],
    'hearing still to come' => [['status' => 'hearing', 'hearing_at' => now()->addDays(3)]],
]);

test('a CFA is issued once the hearing date has passed', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'hearing', 'hearing_at' => now()->subDay(), 'served_at' => now()->subDays(3)]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'escalate', 'reason' => 'respondent_absent'])->assertOk();

    expect($blotter->fresh()->status)->toBe('escalated')
        ->and($blotter->fresh()->close_reason)->toBe('respondent_absent')
        ->and($blotter->fresh()->cfa_no)->toBe(sprintf('CFA-%d-0001', now()->year));
});

test('a CFA needs a reason', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'hearing', 'hearing_at' => now()->subDay()]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'escalate'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('reason');
});

test('a CFA for failed conciliation needs the Pangkat stage first', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'hearing', 'hearing_at' => now()->subDay()]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'escalate', 'reason' => 'no_settlement'])
        ->assertStatus(422);

    expect($blotter->fresh()->status)->toBe('hearing');
});

test('a CFA for non-appearance needs the officer\'s return', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'hearing', 'hearing_at' => now()->subDay()]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'escalate', 'reason' => 'respondent_absent'])
        ->assertStatus(422);

    expect($blotter->fresh()->cfa_no)->toBeNull();
});

test('the CFA wording follows the reason', function (string $reason, array $overrides, string $expected) {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'escalated', 'cfa_no' => 'CFA-2026-0001', 'close_reason' => $reason] + $overrides);

    $this->get("/admin/blotters/{$blotter->id}/cfa")->assertOk()->assertSee($expected);
})->with([
    'respondent absent' => ['respondent_absent', ['served_at' => '2026-11-02 09:00'], 'barred from filing any counterclaim'],
    'pangkat failed' => ['no_settlement', ['pangkat_members' => ['Ana Reyes', 'Ben Cruz', 'Carla Lim']], 'Pangkat Chairman'],
]);

test('closing a case resolves the concern it came from', function (string $action, array $overrides, array $payload) {
    signInAsCaptain();
    $concern = makeConcern(['status' => 'blotter', 'blotter_ref' => 'BR-00001']);
    $blotter = makeBlotter(['source_concern_code' => $concern->tracking_code] + $overrides);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => $action, 'settlement' => 'Both parties agreed.'] + $payload)
        ->assertOk();

    $concern->refresh();
    expect($concern->status)->toBe('resolved')
        ->and($concern->resolved_at)->not->toBeNull();
    $this->getJson("/concerns/status/{$concern->tracking_code}")->assertJsonFragment(['status' => 'Resolved']);
})->with([
    'settled' => ['settle', [], []],
    'dismissed' => ['dismiss', [], ['reason' => 'withdrawn']],
    'escalated' => ['escalate', ['status' => 'hearing', 'hearing_at' => now()->subDay(), 'served_at' => now()->subDays(3)], ['reason' => 'respondent_absent']],
]);

test('a dismissal needs a reason', function () {
    signInAsCaptain();
    $blotter = makeBlotter();

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'dismiss'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('reason');
});

test('a case is dismissed for the complainant\'s absence only after the hearing', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'hearing', 'hearing_at' => now()->addDays(2)]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'dismiss', 'reason' => 'complainant_absent'])
        ->assertStatus(422);

    expect($blotter->fresh()->status)->toBe('hearing');
});

test('the Pangkat is formed from three Lupon members after the first hearing', function () {
    signInAsCaptain();
    foreach (['Ana Reyes', 'Ben Cruz', 'Carla Lim'] as $name) {
        Official::create(['group' => 'lupon', 'name' => $name, 'position' => 'Lupon Member']);
    }
    $blotter = makeBlotter(['status' => 'hearing', 'hearing_at' => now()->subDay()]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'pangkat', 'members' => ['Ana Reyes', 'Ben Cruz', 'Carla Lim']])
        ->assertOk();

    $blotter->refresh();
    expect($blotter->status)->toBe('pangkat')
        ->and($blotter->pangkat_members)->toBe(['Ana Reyes', 'Ben Cruz', 'Carla Lim'])
        ->and($blotter->mediator)->toBe('Ana Reyes')
        ->and($blotter->hearing_at)->toBeNull();
});

test('the Pangkat cannot be formed before the first hearing or with non-Lupon members', function (array $overrides, array $members) {
    signInAsCaptain();
    foreach (['Ana Reyes', 'Ben Cruz', 'Carla Lim'] as $name) {
        Official::create(['group' => 'lupon', 'name' => $name, 'position' => 'Lupon Member']);
    }
    $blotter = makeBlotter($overrides);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'pangkat', 'members' => $members])
        ->assertStatus(422);

    expect($blotter->fresh()->status)->not->toBe('pangkat');
})->with([
    'hearing still to come' => [['status' => 'hearing', 'hearing_at' => now()->addDays(2)], ['Ana Reyes', 'Ben Cruz', 'Carla Lim']],
    'not a Lupon member' => [['status' => 'hearing', 'hearing_at' => now()->subDay()], ['Ana Reyes', 'Ben Cruz', 'Someone Else']],
    'same member twice' => [['status' => 'hearing', 'hearing_at' => now()->subDay()], ['Ana Reyes', 'Ana Reyes', 'Ben Cruz']],
]);

test('a CFA for failed conciliation is issued after a Pangkat hearing', function () {
    signInAsCaptain();
    $blotter = makeBlotter([
        'status' => 'pangkat', 'pangkat_members' => ['Ana Reyes', 'Ben Cruz', 'Carla Lim'],
        'pangkat_at' => now()->subDays(10), 'hearing_at' => now()->subDay(),
    ]);

    $this->postJson("/admin/blotters/{$blotter->id}", ['action' => 'escalate', 'reason' => 'no_settlement'])->assertOk();

    expect($blotter->fresh()->status)->toBe('escalated');
});

test('a hearing scheduled during the Pangkat stage keeps the case in that stage', function () {
    signInAsCaptain();
    $blotter = makeBlotter(['status' => 'pangkat', 'pangkat_members' => ['Ana Reyes', 'Ben Cruz', 'Carla Lim']]);
    $nextMonday = now()->next('Monday')->setTime(9, 0);

    $this->postJson("/admin/blotters/{$blotter->id}", [
        'action' => 'schedule', 'hearing_at' => $nextMonday->format('Y-m-d H:i'), 'mediator' => 'Ana Reyes',
    ])->assertOk();

    expect($blotter->fresh()->status)->toBe('pangkat');
});

test('scheduling a hearing leaves the concern in the blotter', function () {
    signInAsCaptain();
    $concern = makeConcern(['status' => 'blotter', 'blotter_ref' => 'BR-00001']);
    $blotter = makeBlotter(['source_concern_code' => $concern->tracking_code]);
    $nextMonday = now()->next('Monday')->setTime(9, 0);

    $this->postJson("/admin/blotters/{$blotter->id}", [
        'action' => 'schedule', 'hearing_at' => $nextMonday->format('Y-m-d H:i'), 'mediator' => 'Lupon Chairman',
    ])->assertOk();

    expect($concern->fresh()->status)->toBe('blotter');
});

test('staff cannot print a CFA', function () {
    signInAsOfficial('staff');
    $blotter = makeBlotter(['status' => 'escalated', 'cfa_no' => 'CFA-2026-0001']);

    $this->get("/admin/blotters/{$blotter->id}/cfa")->assertForbidden();
});
