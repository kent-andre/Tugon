<?php

use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeDocumentRequest(string $type, array $details, string $status = 'ready'): DocumentRequest
{
    $resident = Resident::create([
        'first_name' => 'Maria', 'middle_name' => 'Santos', 'last_name' => 'Reyes',
        'birthdate' => '1980-03-15', 'civil_status' => 'Married',
        'email' => 'maria@example.com', 'password' => 'Resident123',
        'purok' => 'Purok 4', 'status' => 'approved',
    ]);

    $document = DocumentRequest::create([
        'ref' => 'DOC-2026-0001', 'resident_id' => $resident->id, 'type' => $type,
        'status' => $status, 'summary' => 'Test', 'details' => $details,
    ]);
    $document->logs()->create(['status' => 'pending']);
    $document->logs()->create(['status' => $status]);

    return $document;
}

test('each ready document prints as its own form', function (string $type, array $details, array $expected) {
    signInAsCaptain();
    $document = makeDocumentRequest($type, $details);

    $response = $this->get("/admin/documents/{$document->id}/print")->assertOk();
    foreach ($expected as $text) {
        $response->assertSee($text);
    }
})->with([
    'clearance' => ['clearance', ['Purpose' => 'Employment', 'Copies' => '1'], ['BARANGAY CLEARANCE', 'MARIA S. REYES', 'Employment', 'Valid until']],
    'residency' => ['residency', ['Purpose' => 'Travel', 'Years of residency' => '12'], ['CERTIFICATE OF RESIDENCY', 'for 12 years']],
    'indigency' => ['indigency', ['Purpose' => 'Medical Assistance'], ['CERTIFICATE OF INDIGENCY', 'Free of charge']],
    'business' => ['business', ['Business name' => 'Reyes Sari-Sari Store', 'Business address' => 'Purok 4', 'Type of business' => 'Retail'], ['BARANGAY BUSINESS CLEARANCE', 'Reyes Sari-Sari Store']],
    'vaccination' => ['vaccination', ['For' => 'Myself', 'Vaccine' => 'Flu (Influenza)', 'Preferred date' => 'Dec 1, 2026'], ['VACCINATION APPOINTMENT SLIP', 'Flu (Influenza)', 'Dec 1, 2026']],
    'senior ID' => ['id', ['ID type' => 'Senior Citizen ID', 'Full name' => 'Maria Santos Reyes', 'Birthdate' => 'Mar 15, 1960'], ['BARANGAY CERTIFICATION', 'Senior Citizen ID', 'OSCA']],
    'PWD ID' => ['id', ['ID type' => 'PWD ID', 'Full name' => 'Maria Santos Reyes', 'Birthdate' => 'Mar 15, 1980', 'Disability' => 'Visual'], ['PWD', 'Visual', 'PDAO']],
]);

test('a purpose typed in under "Other" prints without the "Other:" label', function () {
    signInAsCaptain();
    $document = makeDocumentRequest('clearance', ['Purpose' => 'Other: Enrollment', 'Copies' => '1']);

    $this->get("/admin/documents/{$document->id}/print")
        ->assertOk()
        ->assertSee('<strong>Enrollment</strong>', false)
        ->assertDontSee('Other:');
});

test('a clearance prints one page per requested copy', function () {
    signInAsCaptain();
    $document = makeDocumentRequest('clearance', ['Purpose' => 'Employment', 'Copies' => '3']);

    $html = $this->get("/admin/documents/{$document->id}/print")->assertOk()->getContent();

    expect(substr_count($html, '<div class="page">'))->toBe(3);
});

test('a request that is not ready cannot be printed', function (string $status) {
    signInAsCaptain();
    $document = makeDocumentRequest('clearance', ['Purpose' => 'Employment', 'Copies' => '1'], $status);

    $this->get("/admin/documents/{$document->id}/print")->assertStatus(422);
})->with(['pending', 'processing', 'rejected']);

test('staff cannot print documents', function () {
    signInAsOfficial('staff');
    $document = makeDocumentRequest('clearance', ['Purpose' => 'Employment', 'Copies' => '1']);

    $this->get("/admin/documents/{$document->id}/print")->assertForbidden();
});
