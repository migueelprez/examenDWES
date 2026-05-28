<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de contactos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        h1 { border-bottom: 2px solid #333; padding-bottom: 0.5rem; }
        ul { list-style: none; padding: 0; }
        li { padding: 0.75rem 1rem; margin-bottom: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        .apellidos { font-weight: bold; }
        .vacio { color: #888; font-style: italic; }
    </style>
</head>
<body>
    <h1>Listado de contactos</h1>
    <p>Orden alfabetico descendente por apellidos.</p>

    @if($contactos->isEmpty())
        <p class="vacio">No hay contactos registrados.</p>
    @else
        <ul>
            @foreach($contactos as $contacto)
                <li>
                    <span class="apellidos">{{ $contacto->apellidos }}</span>, {{ $contacto->nombre }}
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
