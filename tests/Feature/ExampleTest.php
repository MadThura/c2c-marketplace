<?php

test('the application returns a successful welcome response', function () {
    $this->get(route('home'))->assertOk();
});
