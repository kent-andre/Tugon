<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('each form has its own rate limit, so using one form never locks another', function () {
    // Checking report status uses up more than the 5 tries the official login allows...
    foreach (range(1, 6) as $i) {
        $this->getJson('/concerns/status/PB-2026-NOPE00')->assertNotFound();
    }
    // ...and the official login still answers instead of "Too many requests".
    $this->post('/admin-login', ['email' => 'nobody@example.com', 'password' => 'wrong'])
        ->assertSessionHasErrors('login');
});

test('a form is still limited on its own', function () {
    foreach (range(1, 3) as $i) {
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertRedirect();
    }

    $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertTooManyRequests();
});
