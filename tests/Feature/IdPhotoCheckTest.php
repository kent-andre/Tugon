<?php

use App\Jobs\CheckUploadedIdPhoto;
use App\Models\DocumentRequest;
use App\Models\Resident;
use App\Support\PhotoCheck\UploadPhotoCheckService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('local');
    // Fake images are tiny solid colors; don't let the size check decide these tests
    config(['photo_check.min_bytes' => 0, 'photo_check.min_dimension' => 0, 'photo_check.driver' => 'basic']);
});

function idCheckResident(array $overrides = []): Resident
{
    static $n = 0;
    $n++;

    return Resident::create(array_merge([
        'first_name' => 'Maria',
        'last_name' => 'Santos',
        'birthdate' => '1992-03-04',
        'gender' => 'Female',
        'civil_status' => 'Single',
        'email' => "maria{$n}@example.com",
        'password' => 'Resident123',
        'purok' => 'Purok 1',
        'address' => 'Purok 1, Barangay Alejal',
        'contact' => '09171234500',
        'id_type' => 'PhilSys National ID',
        'status' => 'pending',
    ], $overrides));
}

function storedIdPhoto(string $name = 'id.jpg', int $width = 800, int $height = 500): string
{
    return UploadedFile::fake()->image($name, $width, $height)->store('valid-ids', 'local');
}

/** Claude API reply that calls the document check tool with these answers. */
function fakeDocumentAnswer(array $answers): void
{
    Http::fake(['api.anthropic.com/*' => Http::response(['content' => [[
        'type' => 'tool_use',
        'name' => 'report_document_check',
        'input' => array_merge([
            'ai_generated' => 'unlikely', 'ai_generated_reason' => 'Ordinary photo.',
            'digitally_edited' => 'unlikely', 'edited_reason' => 'No signs.',
            'is_expected_document' => 'yes', 'document_reason' => 'Looks like an ID.',
            'image_kind' => 'photo_of_document', 'image_kind_reason' => 'Camera photo.',
        ], $answers),
    ]]])]);
}

test('registering queues a check of the uploaded ID', function () {
    Bus::fake();

    $this->post('/register', [
        'first_name' => 'Juan',
        'last_name' => 'Reyes',
        'birthdate' => '1990-01-01',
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
    ])->assertRedirect('/register');

    $resident = Resident::where('email', 'juan@example.com')->firstOrFail();

    Bus::assertDispatched(CheckUploadedIdPhoto::class,
        fn (CheckUploadedIdPhoto $job) => $job->kind === CheckUploadedIdPhoto::RESIDENT && $job->id === $resident->id);
});

test('an ID that the AI says looks generated is flagged with the reason', function () {
    config(['photo_check.driver' => 'ai', 'photo_check.ai.api_key' => 'test-key']);
    fakeDocumentAnswer(['ai_generated' => 'likely', 'ai_generated_reason' => 'The seal is warped and the text is garbled.']);
    $resident = idCheckResident(['valid_id_path' => storedIdPhoto()]);

    $status = app(UploadPhotoCheckService::class)->checkResidentId($resident);

    expect($status)->toBe('flagged')
        ->and($resident->fresh()->id_check['source'])->toBe('basic+ai')
        ->and(collect($resident->fresh()->id_check['flags'])->pluck('label')->all())
        ->toContain('Looks AI-generated: The seal is warped and the text is garbled.');
});

test('an ID that looks real is marked clear', function () {
    config(['photo_check.driver' => 'ai', 'photo_check.ai.api_key' => 'test-key']);
    fakeDocumentAnswer([]);
    $resident = idCheckResident(['valid_id_path' => storedIdPhoto()]);

    expect(app(UploadPhotoCheckService::class)->checkResidentId($resident))->toBe('clear');
});

test('the AI being down falls back to the basic check instead of failing', function () {
    config(['photo_check.driver' => 'ai', 'photo_check.ai.api_key' => 'test-key']);
    Http::fake(['api.anthropic.com/*' => Http::response('overloaded', 529)]);
    $resident = idCheckResident(['valid_id_path' => storedIdPhoto()]);

    app(UploadPhotoCheckService::class)->checkResidentId($resident);

    expect($resident->fresh()->id_check)
        ->status->toBe('clear')
        ->source->toBe('basic+ai_failed');
});

test('with the sightengine driver a high AI score flags the ID', function () {
    config(['photo_check.driver' => 'sightengine', 'photo_check.sightengine.api_user' => 'u', 'photo_check.sightengine.api_secret' => 's']);
    Http::fake(['api.sightengine.com/*' => Http::response(['status' => 'success', 'type' => ['ai_generated' => 0.99]])]);
    $resident = idCheckResident(['valid_id_path' => storedIdPhoto()]);

    expect(app(UploadPhotoCheckService::class)->checkResidentId($resident))->toBe('flagged')
        ->and(collect($resident->fresh()->id_check['flags'])->pluck('label')->all())
        ->toContain('Looks AI-generated (99% likely, Sightengine)');
    Http::assertSent(fn ($request) => str_contains($request->url(), 'api.sightengine.com/1.0/check.json'));
});

test('with the sightengine driver a low AI score stays clear', function () {
    config(['photo_check.driver' => 'sightengine', 'photo_check.sightengine.api_user' => 'u', 'photo_check.sightengine.api_secret' => 's']);
    Http::fake(['api.sightengine.com/*' => Http::response(['status' => 'success', 'type' => ['ai_generated' => 0.03]])]);
    $resident = idCheckResident(['valid_id_path' => storedIdPhoto()]);

    expect(app(UploadPhotoCheckService::class)->checkResidentId($resident))->toBe('clear')
        ->and($resident->fresh()->id_check['source'])->toBe('basic+ai');
});

test('a sightengine error falls back to the basic check', function () {
    config(['photo_check.driver' => 'sightengine', 'photo_check.sightengine.api_user' => 'u', 'photo_check.sightengine.api_secret' => 's']);
    Http::fake(['api.sightengine.com/*' => Http::response(['status' => 'failure', 'error' => ['message' => 'Incorrect API secret']], 401)]);
    $resident = idCheckResident(['valid_id_path' => storedIdPhoto()]);

    app(UploadPhotoCheckService::class)->checkResidentId($resident);

    expect($resident->fresh()->id_check['source'])->toBe('basic+ai_failed');
});

test('the same ID photo on a second account is flagged', function () {
    $path = storedIdPhoto();
    $first = idCheckResident(['valid_id_path' => $path]);
    app(UploadPhotoCheckService::class)->checkResidentId($first);

    $copy = 'valid-ids/copy.jpg';
    Storage::disk('local')->put($copy, Storage::disk('local')->get($path));
    $second = idCheckResident(['valid_id_path' => $copy, 'first_name' => 'Pedro']);

    expect(app(UploadPhotoCheckService::class)->checkResidentId($second))->toBe('flagged')
        ->and(collect($second->fresh()->id_check['flags'])->pluck('label')->all())
        ->toContain('Same ID photo as another account');
});

test('document request uploads are checked per file and PDFs are skipped', function () {
    $resident = idCheckResident(['status' => 'approved']);
    Storage::disk('local')->put('document-requests/1/cert.pdf', '%PDF-1.4 fake');
    $document = DocumentRequest::create([
        'ref' => 'DOC-2026-0001',
        'resident_id' => $resident->id,
        'type' => 'id',
        'status' => 'pending',
        'summary' => 'PWD ID',
        'details' => [],
        'files' => [
            ['label' => 'Valid ID', 'name' => 'id.jpg', 'path' => storedIdPhoto()],
            ['label' => 'Medical certificate', 'name' => 'cert.pdf', 'path' => 'document-requests/1/cert.pdf'],
        ],
    ]);

    app(UploadPhotoCheckService::class)->checkDocumentRequest($document);

    $files = $document->fresh()->files;
    expect($files[0]['check']['status'])->toBe('clear')
        ->and($files[1])->not->toHaveKey('check');
});
