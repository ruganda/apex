<?php

it('shows guests the public welcome page and lets them reach sign-in', function () {
    $this->get('/')->assertOk();
    $this->get(route('login'))->assertOk()->assertSee('Sign in');
});
