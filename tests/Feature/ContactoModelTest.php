<?php

test('comprobar la existencia del modelo Contacto', function () {
    expect(class_exists(\App\Models\Contacto::class))->toBeTrue();
});
