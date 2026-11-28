<?php

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @param  array{title?: string, body?: string, category?: string, pinned?: bool}  $attributes
 */
function postAnnouncement(array $attributes = []): Announcement
{
    return Announcement::create($attributes + [
        'category' => 'advisory',
        'title' => 'Water interruption in Purok 3',
        'body' => 'Water service will be off from 8 AM to 2 PM on Saturday for pipe repairs.',
        'pinned' => false,
        'posted_by' => 'Barangay Secretary',
    ]);
}

test('news section shows the latest announcements from the office', function () {
    postAnnouncement(['title' => 'Barangay assembly on Sunday']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Barangay assembly on Sunday')
        ->assertSee('ADVISORY')
        ->assertSee('Water service will be off');
});

test('news section shows at most three announcements', function () {
    foreach (range(1, 4) as $n) {
        postAnnouncement(['title' => "Notice number {$n}"]);
    }

    $response = $this->get('/')->assertOk();

    $shown = collect(range(1, 4))->filter(fn (int $n): bool => str_contains($response->getContent(), "Notice number {$n}"));
    expect($shown)->toHaveCount(3);
});

test('guests are pointed to log in instead of a link that bounces them', function () {
    postAnnouncement();

    $this->get('/')
        ->assertOk()
        ->assertSee('Residents can read every notice after they')
        ->assertDontSee('See all announcements');
});

test('news section has an empty state when nothing is posted', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('No announcements yet.');
});

test('report categories use icons instead of emoji', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('ti-shield', false)
        ->assertDontSee('🛡', false);
});

test('without a configured hotline residents are pointed to 911, never a made-up number', function () {
    config(['pabarang.hotline' => null]);

    $this->get('/')
        ->assertOk()
        ->assertSee('tel:911', false)
        ->assertDontSee('0917 123 4567')
        ->assertDontSee('Emergency team:');
});

test('the configured barangay hotline is shown to residents', function () {
    config(['pabarang.hotline' => '0912 555 0101']);

    $this->get('/')
        ->assertOk()
        ->assertSee('0912 555 0101')
        ->assertSee('tel:09125550101', false)
        ->assertSee('Emergency team: 0912 555 0101');
});

test('footer shows only contact details that are configured', function () {
    config(['pabarang.office_phone' => null, 'pabarang.office_email' => 'alejal@carmen.gov.ph', 'pabarang.office_hours' => null]);

    $this->get('/')
        ->assertOk()
        ->assertSee('alejal@carmen.gov.ph')
        ->assertDontSee('+63 900 000 0000')
        ->assertDontSee('example.gov.ph');
});

test('home skips the motion module to stay light, other public pages keep it', function () {
    $script = 'js/tugon-motion.js";';

    $this->get('/')
        ->assertOk()
        ->assertDontSee($script, false);

    $this->get('/report')
        ->assertOk()
        ->assertSee($script, false);
});

test('the hero shows the emergency team once, as a pill', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect(substr_count($html, 'class="lp-pill"'))->toBe(1)
        ->and($html)->not->toContain('<aside class="board"')
        ->and($html)->not->toContain('class="pulse-item pulse-team"');
});

test('every public page ends with the same footer', function (string $uri) {
    $this->get($uri)->assertOk()
        ->assertSee('id="contact-footer" class="sf"', false)
        ->assertSee('Data Privacy Act (RA 10173)');
})->with(['/', '/report', '/services', '/about', '/check-status']);

test('the footer skips its contact column on About, which has its own contact section', function () {
    $this->get('/about')->assertOk()->assertSee('sf-grid sf-grid-3', false);
    $this->get('/')->assertOk()->assertDontSee('sf-grid sf-grid-3', false);
});

test('the home headline and its typed words follow the chosen language', function () {
    $this->withSession(['locale' => 'fil'])->get('/')->assertOk()
        ->assertSee('Ang mas mabuting barangay ay nagsisimula sa iyong')
        ->assertSee('ulat.')
        ->assertDontSee('A better barangay starts with your');
});

test('home has no feature showcase or captain welcome message', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('id="showcase"', false)
        ->assertDontSee('class="captain', false);
});
