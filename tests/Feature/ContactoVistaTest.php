<?php

use App\Models\Contacto;

test('la vista devuelve los contactos en orden alfabetico descendente por apellidos', function () {
    // Creamos 3 contactos con apellidos en distinto orden alfabetico
    Contacto::factory()->create(['nombre' => 'Ana',    'apellidos' => 'Aaaaa']);
    Contacto::factory()->create(['nombre' => 'Manuel', 'apellidos' => 'Mmmmm']);
    Contacto::factory()->create(['nombre' => 'Zoe',    'apellidos' => 'Zzzzz']);

    $response = $this->get(route('contactos.index'));

    $response->assertStatus(200);
    // Comprobamos que aparecen en orden DESCENDENTE por apellidos: Zzzzz, Mmmmm, Aaaaa
    $response->assertSeeInOrder(['Zzzzz', 'Mmmmm', 'Aaaaa']);
});
