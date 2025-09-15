<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switch</title>
</head>
<body>

    <h1>El día de hoy es: 
        @switch($dia)
            @case(1)
                Lunes
                @break

            @case(2)
                Martes
                @break

            @case(3)
                Miércoles
                @break

            @case(4)
                Jueves
                @break

            @case(5)
                Viernes
                @break

            @case(6)
                Sábado
                @break

            @case(7)
                Domingo
                @break

            @default
                Día no válido
        @endswitch
    </h1>

</body>
</html>
