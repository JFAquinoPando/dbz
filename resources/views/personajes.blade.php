<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personajes DBZ</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <h1 class="text-3xl font-bold mb-6 text-center">Personajes Dragon Ball Z</h1>
        <div id="personajes" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
        </div>
    </div>
    <script>
        fetch('/personajes')
            .then(res => res.json())
            .then(data => {
                const cont = document.getElementById('personajes');
                cont.innerHTML = data.map(p => `
                    <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
                        <img src="${p.imagen}" alt="${p.nombre}" class="h-96 object-scale-down mb-4">
                        <h2 class="text-xl font-semibold mb-2">${p.nombre}</h2>
                        <p class="text-gray-600 mb-2">Raza: ${p.raza}</p>
                        <a href="/personaje-vista/${p.id}" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Ver detalles</a>
                    </div>
                `).join('');
            });
    </script>
</body>
</html>
