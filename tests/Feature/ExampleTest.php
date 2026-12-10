<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

// La portada consulta la tabla "products", asi que la prueba necesita las migraciones.
uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $this->withoutVite();

    $response = $this->get('/');

    $response->assertStatus(200);
});
