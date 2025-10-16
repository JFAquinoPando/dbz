<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar planetas</title>
</head>
<body>
    <form action="/planeta" method="post">
        {{ csrf_field() }}
        <input type="text" placeholder="Ej: Tierra" name="planeta_nuevo">
        <button>Cargar</button>
    </form>
</body>
</html>