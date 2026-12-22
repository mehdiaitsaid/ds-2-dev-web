<?php

test('the application redirects to tickets index', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('tickets.index'));
});
