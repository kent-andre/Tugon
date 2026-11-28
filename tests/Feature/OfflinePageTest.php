<?php

test('the offline page offers the barangay hotline when one is set', function () {
    config(['pabarang.hotline' => '0912 555 0101']);

    $this->get('/offline')
        ->assertOk()
        ->assertSee('tel:09125550101', false)
        ->assertSee('0912 555 0101')
        ->assertDontSee('Call 911');
});

test('the offline page falls back to 911 without a hotline', function () {
    config(['pabarang.hotline' => null]);

    $this->get('/offline')
        ->assertOk()
        ->assertSee('tel:911', false)
        ->assertSee('Call 911');
});
