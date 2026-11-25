<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Hotel;
use App\Models\ImagenHotel;
use Faker\Provider\Image;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hoteles = Hotel::All();
        return $hoteles;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $crear_hotel = new Hotel();
        $crear_hotel->nombre = $request->nombre;
        $crear_hotel->ciudad = $request->ciudad;
        $crear_hotel->descripcion = $request->descripcion;
        $crear_hotel->save();

        if($request->has('habitacion')){
            for($i = 0; $i < count($request->habitacion); $i++){
                $asignar_habitacion = new Habitacion();
                $asignar_habitacion->nombre = $request->habitacion[$i]['nombre'];
                $asignar_habitacion->capacidad = $request->habitacion[$i]['capacidad'];
                $asignar_habitacion->precio = $request->habitacion[$i]['precio'];
                $asignar_habitacion->hotel = $crear_hotel->id;
                $asignar_habitacion->save();
            }            
        }

        if($request->has('imagen')){
            for($a = 0; $a < count($request->imagen); $a++){
                $asignar_imagen = new ImagenHotel();
                $asignar_imagen->url = $request->imagen[$a]['url'];
                $asignar_imagen->hotel = $crear_hotel->id;
                $asignar_imagen->save();
            }
        }

        $resultado = Hotel::where('id', $crear_hotel->id)->with('habitaciones')->with('imagenes')->get();

        return response()->json([
            'resultado' => $resultado
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function show(Hotel $hotel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function edit(Hotel $hotel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Hotel $hotel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function destroy(Hotel $hotel)
    {
        //
    }
}
