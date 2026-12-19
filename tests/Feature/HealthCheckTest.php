<?php

test('the laravel health route reports that the application is up', function () {
    $this->get('/up')->assertOk();
});

test('the health endpoint reports application database and redis status', function () {
    $this->getJson('/health')
        ->assertOk()
        ->assertJsonPath('status', 'ok')
        ->assertJsonPath('checks.app.ok', true)
        ->assertJsonPath('checks.database.ok', true)
        ->assertJsonPath('checks.redis.ok', true);
});
