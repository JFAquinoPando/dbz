<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" 
    content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Mostrar mensaje si existe -->
    @if(session('mensaje'))
        <div style="background-color: #d4edda; color: green; padding: 10px; border: 1px solid green; margin-bottom: 20px;">
            {{ session('mensaje') }}
        </div>
    @endif
    <!-- "nombre", "ki", "max_ki", "raza", 
     "descripcion", "imagen" -->
    <form action="/guardar-personaje" method="post">
        <!-- div*6>label+input -->
         {{ @csrf_field() }}
        <div>
            <label for="">Nombre</label>
            <input type="text" placeholder="Granola" name="nombre">
        </div>
        <div>
            <label for="">Ki base: </label>
            <input type="text" name="ki" placeholder="1.000.0000">
        </div>
        <div>
            <label for="">Max Ki:</label>
            <input type="text" placeholder="10.000.000" name="max_ki">
        </div>
        <div>
            <label for="">Raza:</label>
            <input type="text" placeholder="Humano" name="raza">
        </div>
        <div>
            <label for="">Descripcion</label>
            <input type="text" name="descripcion" placeholder="Es una persona débil">
        </div>
        <div>
            <label for="">Imagen</label>
            <input type="text" placeholder="http://web.com/imagen.jpg" name="imagen">
        </div>
        <button>Guardar</button>
    </form>
</body>
</html>