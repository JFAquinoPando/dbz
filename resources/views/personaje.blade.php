<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Personaje</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <a href="/personajes-vista" class="text-blue-500 hover:underline mb-4 inline-block">&larr; Volver a personajes</a>
        <div id="personaje" class="max-w-xl mx-auto bg-white rounded-lg shadow p-6">
            <div class="flex flex-col items-center">
                    <img src="{{$personaje->imagen}}" alt="{{$personaje->nombre}}" class=" h-96 object-scale-down rounded-full mb-4">
                    <h1 class="text-2xl font-bold mb-2">{{$personaje->nombre}}</h1>
                    <p class="text-gray-700 mb-2">Raza: {{$personaje->raza}}</p>
                    <p class="text-gray-700 mb-2">Ki: <span class="font-semibold">{{$personaje->ki}}</span> / <span class="font-semibold">{{$personaje->max_ki}}</span></p>
                    <p class="text-gray-600 mt-4">{{$personaje->descripcion}}</p>
            </div>
        </div>
    </div>
</body>
</html>
