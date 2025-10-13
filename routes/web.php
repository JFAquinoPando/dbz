<?php
use App\Models\Personaje;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::get('/traer-personajes', function () {
    $resultado = Http::get("https://dragonball-api.com/api/characters");
    $datos = $resultado->json();
    $datos_usar = $datos["items"];
    foreach ($datos_usar as $personaje) {
        Personaje::create([
            "nombre" => $personaje["name"],
            "ki" => $personaje["ki"],
            "max_ki" => $personaje["maxKi"],
            "raza" => $personaje["race"],
            "descripcion" => $personaje["description"],
            "imagen" => $personaje["image"],
        ]);
    }
    return [
        "mensaje" => "Personajes guardados"
    ];
});

Route::get("/personaje/{id}", function(string $id){
    return Personaje::findOrFail($id);
});

Route::get("/personaje-vista/{id}", function(string $id){
    return view("personaje", ["personaje" => Personaje::findOrFail($id)]);
});

Route::get("/personajes-vista", function(){
    return view("personajes", ["personajes" => Personaje::all()]);
});


Route::get('/', function () {
    return view('welcome');
});

Route::get('/personajes', function () {
    return Personaje::all();
});

Route::get("/crear-personaje", function(){
    return view("formulario-personajes");
});


"php artisan make:model Personaje -m";