<?php

use Inertia\Testing\AssertableInertia as Assert;

test('the welcome page is rendered through inertia', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('welcome'));
});
