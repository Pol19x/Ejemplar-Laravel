<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
</head>
<body>
    <h1>Lista de usuarios</h1>

    @if ($usuarios->isEmpty())
        <p>No hay usuarios disponibles.</p>
    @else
        <ul>
            @foreach ($usuarios as $usuario)
                <li>
                    {{ $loop->iteration }}.
                    {{ $usuario->name }}
                    ({{ $usuario->age }} años):

                    @switch(true)
                        @case($usuario->age < 18)
                            menor de edad.
                            @break
                        @case($usuario->age <= 65)
                            adulto.
                            @break
                        @default
                            jubilado.
                    @endswitch
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
</html>