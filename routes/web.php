<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

//Rutas Aerolineas
Route::get('/api/ver_aerolineas', 'App\Http\Controllers\AerolineaController@index');
Route::post('/api/crear_aerolinea', 'App\Http\Controllers\AerolineaController@store');

//Rutas Vuelos
Route::get('/api/ver_vuelos/{fecha_salida}/{ciudad_salida}/{ciudad_destino}', 'App\Http\Controllers\VueloController@index');
Route::post('/api/crear_vuelo', 'App\Http\Controllers\VueloController@store');
Route::put('/api/modificar_vuelo', 'App\Http\Controllers\VueloController@update');
Route::delete('/api/eliminar_vuelo', 'App\Http\Controllers\VueloController@destroy');

//Ruta Reservar Vuelo
Route::post('/api/reservar_vuelo', 'App\Http\Controllers\ReservaVueloController@store');
Route::get('/api/ver_reservas_vuelo', 'App\Http\Controllers\ReservaVueloController@index');

//Ruta Hotel
Route::get('/api/ver_hoteles', 'App\Http\Controllers\HotelController@index');
Route::post('/api/crear_hotel', 'App\Http\Controllers\HotelController@store');

//Ruta Ver Habitacion
Route::get('/api/habitaciones/{hotel}', 'App\Http\Controllers\ReservaHabitacionController@index');

//Ruta listar habitaciones hotel
Route::get('/api/reservas_hotel/{hotel}', 'App\Http\Controllers\ReservaHabitacionController@ver_reservas');

//Ruta reservar habitacion
Route::post('/api/reservar_habitacion', 'App\Http\Controllers\ReservaHabitacionController@store');

//Ruta para filtrar habitaciones
Route::post('/api/filtrar_habitaciones/{hotel}', 'App\Http\Controllers\HabitacionController@filtro_habitaciones');

//Rutas para vistas
Route::get('/inicio', function (){
    return view('/inicio');
});
Route::get('/lista_vuelos', function (){
    return view('/lista_vuelos');
});
Route::get('/vuelos_reservados', function (){
    return view('/vuelos_reservados');
});

