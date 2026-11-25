<?php

namespace App\Http\Controllers;

use App\Models\Vuelo;
use Illuminate\Http\Request;

class VueloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($fecha_salida, $ciudad_salida, $ciudad_destino)
    {
        $vuelos = Vuelo::where([
            ['fecha_salida', '=', $fecha_salida],
            ['ciudad_salida', '=', $ciudad_salida],
            ['ciudad_destino', '=', $ciudad_destino]
        ])->join('aerolineas', 'aerolineas.id', 'vuelos.aerolinea')->select(
            'vuelos.id',
            'vuelos.codigo',
            'vuelos.hora_salida',
            'vuelos.hora_llegada',
            'aerolineas.id as id_aerolinea',
            'aerolineas.nombre as aerolinea',
            'vuelos.fecha_salida',
            'vuelos.ciudad_salida',
            'vuelos.ciudad_destino'
        )->get();

        return response()->json([
            'resultado' => $vuelos
        ]);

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
        $crear_vuelo = new Vuelo();
        $prefijo = 'CV';
        $ultimo_registro = Vuelo::orderBy('id', 'DESC')->first();
        if($ultimo_registro){
            $ultimo_registro = Vuelo::orderBy('id', 'DESC')->first();
            $crear_vuelo->codigo = $prefijo.$ultimo_registro['id']+1;
        }
        else{
            $ultimo_registro = 1;
            $crear_vuelo->codigo = $prefijo.$ultimo_registro;
        }
        $crear_vuelo->fecha_salida = $request->fecha_salida;
        $crear_vuelo->fecha_retorno = $request->fecha_retorno;
        $crear_vuelo->tiempo_vuelo = $request->tiempo_vuelo;
        $crear_vuelo->hora_salida = $request->hora_salida;
        $crear_vuelo->hora_llegada = $request->hora_llegada;
        $crear_vuelo->ciudad_salida = $request->ciudad_salida;
        $crear_vuelo->ciudad_destino = $request->ciudad_destino;
        $crear_vuelo->aerolinea = $request->aerolinea;
        $crear_vuelo->precio = $request->precio;
        $crear_vuelo->save();

        return $crear_vuelo;

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function show(Vuelo $vuelo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function edit(Vuelo $vuelo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Vuelo $vuelo)
    {
        $modificar_vuelo = Vuelo::findOrFail($request->id_vuelo);
        if($request->has('fecha_salida')){
            $modificar_vuelo->fecha_salida = $request->fecha_salida;
        }
        if($request->has('fecha_retorno')){
            $modificar_vuelo->fecha_retorno = $request->fecha_retorno;
        }
        if($request->has('tiempo_vuelo')){
            $modificar_vuelo->tiempo_vuelo = $request->tiempo_vuelo;
        }
        if($request->has('hora_llegada')){
            $modificar_vuelo->hora_llegada = $request->hora_llegada;
        }
        if($request->has('ciudad_salida')){
            $modificar_vuelo->ciudad_salida = $request->ciudad_salida;
        }
        if($request->has('ciudad_destino')){
            $modificar_vuelo->ciudad_destino = $request->ciudad_destino;
        }
        if($request->has('aerolinea')){
            $modificar_vuelo->aerolinea = $request->aerolinea;
        }
        if($request->has('precio')){
            $modificar_vuelo->precio = $request->precio;
        }
        $modificar_vuelo->save();

        return response()->json([
            'id' => $modificar_vuelo->id,
            'fecha_salida' => $modificar_vuelo->fecha_salida,
            'fecha_retorno' => $modificar_vuelo->fecha_retorno,
            'tiempo_vuelo' => $modificar_vuelo->tiempo_vuelo,
            'hora_llegada' => $modificar_vuelo->hora_llegada,
            'ciudad_salida' => $modificar_vuelo->ciudad_salida,
            'ciudad_destino' => $modificar_vuelo->ciudad_destino,
            'aerolinea' => $modificar_vuelo->aerolinea,
            'precio' => $modificar_vuelo->precio
        ]);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vuelo  $vuelo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vuelo $vuelo, Request $request)
    {
        $eliminar_vuelo = Vuelo::findOrFail($request->id_vuelo)->delete();
        return abort(404); 

    }
}
