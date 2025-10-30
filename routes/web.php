<?php
use App\Models\Personaje;
use App\Models\Planeta;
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


Route::get("/personaje/{id}", function($id){
    $personaje = Personaje::find($id);
    return view("personaje-contenido", 
        ["dato" => $personaje]);
});


use Illuminate\Http\Request;
Route::post("/guardar-personaje", function(Request $peticion){
    //var_dump($peticion->all());
    $personaje = Personaje::create([
            "nombre" => $peticion->input("nombre"),
            "ki" => $peticion->input("ki"),
            "max_ki" => $peticion->input("max_ki"),
            "raza" => $peticion->input("raza"),
            "descripcion" => $peticion->input("descripcion"),
            "imagen" => $peticion->input("imagen"),
    ]);

     // Almacenar un mensaje en la sesión
    session()->flash('mensaje', "PERSONAJE {$personaje->nombre} CREADO");

    // Redirigir de nuevo al formulario
    return redirect()->back();
});


"php artisan make:model Personaje -m";


Route::get("/planetas", function(){
    return Planeta::all();
    /* return [
        "Tierra",
        "Veggetta",
        "De Bills",
        "Namekusei",
        "Kaio",
        "Yadorath"
    ]; */
});

Route::post("/planeta", function(Request $planeta){
    return Planeta::create([
        "nombre" => $planeta->input("planeta_nuevo")
    ]);
});

Route::get("/formulario-planeta", function(){
    return view("cargar-planetas");
});
