<?php

it('redirects to generator', function () {
    $response = $this->get('/');

    $response->assertRedirect('/prestashop-generator');
});
