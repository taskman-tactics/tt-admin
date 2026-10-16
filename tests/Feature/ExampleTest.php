<?php

it('redirects guests to the login page', function () {
    $this->get('/')
        ->assertRedirect(route('filament.admin.auth.login'));
});
