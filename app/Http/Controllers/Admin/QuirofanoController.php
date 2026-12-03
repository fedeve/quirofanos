<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quirofano;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class QuirofanoController extends Controller
{
    public function index()
    {
        //$this->insert_servicios();
        $quirofanos = Quirofano::all();

        return view('admin.quirofanos.index', compact('quirofanos'));
    }

    public function create()
    {
        return view('admin.quirofanos.edit');
    }

    public function store(Request $request)
    {

        try {
            $quirofano = new Quirofano($request->all());

            $quirofano->nombre = ucwords(strtolower($request->nombre));
            $quirofano->direccion = (ucfirst($request->direccion));
            $cadenas =  explode(". ", $request->observacion);
            $quirofano->observacion = null; //pongo la observacion en null para evitar repeticiones
            foreach ($cadenas as $cadena) {
                if ($quirofano->observacion != null) //si ya tiene algun valor agrrego . espacio nueva oracion
                {
                    $quirofano->observacion = $quirofano->observacion . '. ' . ucfirst($cadena);
                } else { //si no tiene ningun valor solo nueva oracion (es la primer oracion)
                    $quirofano->observacion = ucfirst($cadena);
                }
            }


            $quirofano->save();

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.quirofanos.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.quirofanos.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $quirofano = Quirofano::findOrFail($id);

        return view('admin.quirofanos.edit', compact('quirofano'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $quirofano = Quirofano::findOrFail($id);


            $quirofano->nombre = ucwords(strtolower($request->nombre));
            $quirofano->telefono = $request->telefono;
            $quirofano->cuit = $request->cuit;
            $quirofano->color = $request->color; 
            $quirofano->mail = $request->mail;

            $quirofano->direccion = (ucfirst($request->direccion));
            $cadenas =  explode(". ", $request->observacion);
            $quirofano->observacion = null; //pongo la observacion en null para evitar repeticiones
            foreach ($cadenas as $cadena) {
                if ($quirofano->observacion != null) //si ya tiene algun valor agrrego . espacio nueva oracion
                {
                    $quirofano->observacion = $quirofano->observacion . '. ' . ucfirst($cadena);
                } else { //si no tiene ningun valor solo nueva oracion (es la primer oracion)
                    $quirofano->observacion = ucfirst($cadena);
                }
            }


            $quirofano->save();
 
            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.quirofanos.index');
        } catch (QueryException  $ex) {

            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.quirofanos.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        try {

            Quirofano::destroy($id);

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.quirofanos.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.quirofanos.index');
        }
    }
}
