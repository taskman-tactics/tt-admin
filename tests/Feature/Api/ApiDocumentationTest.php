<?php

it('exposes scramble openapi documentation for the public api', function () {
    $response = $this->getJson('/docs/api.json')
        ->assertOk()
        ->assertJsonPath('info.title', 'Taskman Tactics Public API')
        ->assertJsonPath('openapi', '3.1.2');

    $paths = array_keys($response->json('paths') ?? []);

    expect($paths)->toContain(
        '/activities',
        '/game-events',
        '/players',
        '/regions',
        '/tasks',
        '/teams',
        '/territories',
    );
});

it('serves the scramble documentation ui', function () {
    $this->get('/docs/api')
        ->assertOk();
});
