<?php

test('comprobar la existencia del controlador ContactoController', function () {
    expect(class_exists(\App\Http\Controllers\ContactoController::class))->toBeTrue();
});
