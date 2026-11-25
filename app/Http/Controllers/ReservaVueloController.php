<?php

namespace App\Http\Controllers;

use App\Models\ReservaVuelo;
use Illuminate\Http\Request;

class ReservaVueloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reservas = ReservaVuelo::All();
        return $reservas;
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
        $reservar_vuelo = new ReservaVuelo();
        if($request->tipo_vuelo == 'Ida' || $request->tipo_vuelo == 'Ida y Retorno'){
            $reservar_vuelo->tipo_vuelo = $request->tipo_vuelo;
        }
        $reservar_vuelo->fecha_salida = $request->fecha_salida;
        $reservar_vuelo->hora_salida = $request->hora_salida;
        if($request->tipo_vuelo == 'Ida y Retorno'){
            $reservar_vuelo->fecha_regreso = $request->fecha_regreso;
            $reservar_vuelo->hora_regreso = $request->hora_regreso;
        }
        $reservar_vuelo->ciudad_salida = $request->ciudad_salida;
        $reservar_vuelo->ciudad_destino = $request->ciudad_destino;
        if($request->clase_vuelo == 'Turista' || $request->clase_vuelo == 'Primera Clase'){
            $reservar_vuelo->clase_vuelo = $request->clase_vuelo;
        }
        $reservar_vuelo->total_adultos = $request->total_adultos;
        $reservar_vuelo->total_niños = $request->total_niños;
        $reservar_vuelo->save();
        
        return $reservar_vuelo;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ReservaVuelo  $reservaVuelo
     * @return \Illuminate\Http\Response
     */
    public function show(ReservaVuelo $reservaVuelo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ReservaVuelo  $reservaVuelo
     * @return \Illuminate\Http\Response
     */
    public function edit(ReservaVuelo $reservaVuelo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ReservaVuelo  $reservaVuelo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ReservaVuelo $reservaVuelo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ReservaVuelo  $reservaVuelo
     * @return \Illuminate\Http\Response
     */
    public function destroy(ReservaVuelo $reservaVuelo)
    {
        //
    }
}
