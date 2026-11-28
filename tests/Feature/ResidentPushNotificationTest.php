<?php

use App\Jobs\SendResidentPush;
use App\Models\Admin;
use App\Models\Concern;
use App\Models\DocumentRequest;
use App\Models\PushSubscription;
use App\Models\Resident;
use GuzzleHttp\Psr7\Request as PsrRequest;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Minishlink\WebPush\MessageSentReport;
use Minishlink\WebPush\WebPush;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['services.webpush.public_key' => 'test-public-key']);
});

function pushResident(string $email = 'ana@example.com'): Resident
{
    return Resident::create([
        'first_name' => 'Ana', 'last_name' => 'Reyes', 'birthdate' => '1990-01-01',
        'email' => $email, 'password' => 'Resident123', 'purok' => 'Purok 1', 'status' => 'approved',
    ]);
}

function pushSignInResident(Resident $resident): void
{
    session(['resident_logged_in' => true, 'resident' => $resident->sessionData()]);
}

function pushSignInCaptain(): void
{
    $admin = Admin::create([
        'name' => 'Hon. Liza Adran', 'position' => 'Punong Barangay', 'email' => 'captain@pabarang.test',
        'password' => 'Captain12345', 'role' => 'captain', 'is_active' => true,
    ]);
    session(['admin_logged_in' => true, 'admin' => $admin->sessionData()]);
}

function pushDevice(Resident $resident, string $endpoint = 'https://fcm.googleapis.com/fcm/send/abc'): PushSubscription
{
    return PushSubscription::create([
        'resident_id' => $resident->id, 'endpoint' => $endpoint, 'public_key' => 'p256dh-key', 'auth_token' => 'auth-key',
    ]);
}

function pushSubscriptionPayload(string $endpoint = 'https://fcm.googleapis.com/fcm/send/abc'): array
{
    return ['endpoint' => $endpoint, 'keys' => ['p256dh' => 'p256dh-key', 'auth' => 'auth-key']];
}

test('a resident can turn on notifications for a phone', function () {
    $resident = pushResident();
    pushSignInResident($resident);

    $this->postJson('/push/subscribe', pushSubscriptionPayload())->assertOk();

    expect(PushSubscription::where('resident_id', $resident->id)->count())->toBe(1);
});

test('a shared phone moves to the resident who turned notifications on last', function () {
    $first = pushResident();
    $second = pushResident('ben@example.com');
    pushDevice($first);
    pushSignInResident($second);

    $this->postJson('/push/subscribe', pushSubscriptionPayload())->assertOk();

    expect(PushSubscription::sole()->resident_id)->toBe($second->id);
});

test('turning notifications off removes only that phone of the signed-in resident', function () {
    $resident = pushResident();
    $other = pushResident('ben@example.com');
    pushDevice($resident);
    pushDevice($other, 'https://fcm.googleapis.com/fcm/send/other');
    pushSignInResident($resident);

    $this->postJson('/push/unsubscribe', ['endpoint' => 'https://fcm.googleapis.com/fcm/send/other'])->assertOk();
    $this->postJson('/push/unsubscribe', ['endpoint' => 'https://fcm.googleapis.com/fcm/send/abc'])->assertOk();

    expect(PushSubscription::pluck('resident_id')->all())->toBe([$other->id]);
});

test('guests cannot save a subscription', function () {
    $this->postJson('/push/subscribe', pushSubscriptionPayload())->assertUnauthorized();

    expect(PushSubscription::count())->toBe(0);
});

test('a subscription must use an https endpoint', function () {
    pushSignInResident(pushResident());

    $this->postJson('/push/subscribe', pushSubscriptionPayload('http://evil.test/hook'))->assertJsonValidationErrors('endpoint');
});

test('settings shows the notifications switch only when push is set up', function () {
    pushSignInResident(pushResident());
    $this->get('/settings')->assertOk()->assertSee('Phone notifications');

    config(['services.webpush.public_key' => null]);
    $this->get('/settings')->assertOk()->assertDontSee('Phone notifications');
});

test('a document marked ready notifies the resident', function () {
    Queue::fake();
    $resident = pushResident();
    pushDevice($resident);
    $document = DocumentRequest::create([
        'ref' => 'DOC-2026-0001', 'resident_id' => $resident->id, 'type' => 'residency', 'status' => 'processing', 'summary' => 'Test', 'details' => [],
    ]);
    pushSignInCaptain();

    $this->postJson("/admin/documents/{$document->id}", ['status' => 'ready'])->assertOk();

    Queue::assertPushed(SendResidentPush::class, fn (SendResidentPush $job) => $job->residentId === $resident->id
        && str_contains($job->body, 'Certificate of Residency (DOC-2026-0001) is ready for pickup')
        && $job->tag === 'document-DOC-2026-0001');
});

test('a rejected document tells the resident the reason', function () {
    Queue::fake();
    $resident = pushResident();
    pushDevice($resident);
    $document = DocumentRequest::create([
        'ref' => 'DOC-2026-0002', 'resident_id' => $resident->id, 'type' => 'clearance', 'status' => 'pending', 'summary' => 'Test', 'details' => [],
    ]);
    pushSignInCaptain();

    $this->postJson("/admin/documents/{$document->id}", ['status' => 'rejected', 'note' => 'ID photo is blurry'])->assertOk();

    Queue::assertPushed(SendResidentPush::class, fn (SendResidentPush $job) => str_contains($job->body, 'was not approved: ID photo is blurry'));
});

test('no notification is queued for a resident without a subscribed phone', function () {
    Queue::fake();
    $document = DocumentRequest::create([
        'ref' => 'DOC-2026-0003', 'resident_id' => pushResident()->id, 'type' => 'clearance', 'status' => 'pending', 'summary' => 'Test', 'details' => [],
    ]);
    pushSignInCaptain();

    $this->postJson("/admin/documents/{$document->id}", ['status' => 'processing'])->assertOk();

    Queue::assertNotPushed(SendResidentPush::class);
});

test('a resolved report and a public update notify the reporter in one message', function () {
    Queue::fake();
    $resident = pushResident();
    pushDevice($resident);
    Concern::create([
        'tracking_code' => 'PB-2026-PUSH1', 'category' => 'Streetlights', 'description' => 'Broken streetlight',
        'purok' => 'Purok 1', 'reporter_name' => 'Ana Reyes', 'contact' => '09171234567', 'resident_id' => $resident->id,
    ]);
    pushSignInCaptain();

    $this->postJson('/admin/concerns/PB-2026-PUSH1', ['status' => 'resolved', 'public_update' => 'New bulb installed.'])->assertOk();

    Queue::assertPushed(SendResidentPush::class, 1);
    Queue::assertPushed(SendResidentPush::class, fn (SendResidentPush $job) => $job->body === 'Your report PB-2026-PUSH1 has been resolved. New bulb installed.'
        && $job->tag === 'concern-PB-2026-PUSH1');
});

test('internal-only concern changes do not notify the reporter', function () {
    Queue::fake();
    $resident = pushResident();
    pushDevice($resident);
    Concern::create([
        'tracking_code' => 'PB-2026-PUSH2', 'category' => 'Noise', 'description' => 'Loud karaoke',
        'purok' => 'Purok 1', 'reporter_name' => 'Ana Reyes', 'contact' => '09171234567', 'resident_id' => $resident->id,
    ]);
    pushSignInCaptain();

    $this->postJson('/admin/concerns/PB-2026-PUSH2', ['assigned_to' => 'Tanod Cruz', 'internal_notes' => 'Checked by tanod'])->assertOk();

    Queue::assertNotPushed(SendResidentPush::class);
});

test('the job sends to every phone and forgets expired ones', function () {
    $resident = pushResident();
    pushDevice($resident, 'https://push.example/live');
    pushDevice($resident, 'https://push.example/gone');

    $webPush = Mockery::mock(WebPush::class);
    $webPush->shouldReceive('queueNotification')->twice();
    $webPush->shouldReceive('flush')->once()->andReturnUsing(function () {
        yield new MessageSentReport(new PsrRequest('POST', 'https://push.example/live'), new PsrResponse(201));
        yield new MessageSentReport(new PsrRequest('POST', 'https://push.example/gone'), new PsrResponse(410), false);
    });

    (new SendResidentPush($resident->id, 'Report update', 'Resolved', '/my-reports', 'concern-X'))->handle($webPush);

    expect(PushSubscription::pluck('endpoint')->all())->toBe(['https://push.example/live']);
});
