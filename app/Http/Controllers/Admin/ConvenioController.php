<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Convenio;
use App\Models\TipoConvenio;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ConvenioController extends Controller
{
    public function index()
    {
        $convenios = Convenio::all();

        return view('admin.convenios.index', compact('convenios'));
    }

    public function create()
    {
        $tipos_convenio = TipoConvenio::orderBy('denominacion')
            ->pluck('denominacion', 'id')
            ->all();
        $tipos_convenio = ['' => trans('message.select')] + $tipos_convenio;

        return view('admin.convenios.edit', compact('tipos_convenio'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_tipo_convenio' => ['nullable', 'exists:tipos_convenio,id'],
        ]);

        try {
            $convenio = new Convenio($request->all());


            $convenio->save();

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.convenios.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.convenios.index');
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
        $convenio = Convenio::findOrFail($id); 
        $tipos_convenio = TipoConvenio::orderBy('denominacion')
            ->pluck('denominacion', 'id')
            ->all();
        $tipos_convenio = ['' => trans('message.select')] + $tipos_convenio;

        return view('admin.convenios.edit', compact('convenio', 'tipos_convenio'));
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
        $request->validate([
            'id_tipo_convenio' => ['nullable', 'exists:tipos_convenio,id'],
        ]);

        try { 
            $convenio = Convenio::findOrFail($id); 
            
            $convenio->id_tipo_convenio = $request->id_tipo_convenio;
            $convenio->denominacion = ucwords(strtolower($request->denominacion)); 
            $convenio->denominacion_amigable = strtoupper(strtolower($request->denominacion_amigable));
            $convenio->cuit = $request->cuit;
            $convenio->telefono = $request->telefono;
            $convenio->direccion = (ucfirst($request->direccion));
            $convenio->fecha_presentacion_desde = $request->fecha_presentacion_desde;
            $convenio->fecha_presentacion_hasta = $request->fecha_presentacion_hasta;
            $convenio->periodo_informe = $request->periodo_informe;
           
            $cadenas =  explode(". ", $request->observacion);
            $convenio->observacion = null; //pongo la observacion en null para evitar repeticiones
            foreach ($cadenas as $cadena) {
                if ($convenio->observacion != null) //si ya tiene algun valor agrrego . espacio nueva oracion
                {
                    $convenio->observacion = $convenio->observacion . '. ' . ucfirst($cadena);
                } else { //si no tiene ningun valor solo nueva oracion (es la primer oracion)
                    $convenio->observacion = ucfirst($cadena);
                }
            }

            $convenio->save();

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.convenios.index');
        } catch (QueryException  $ex) {

            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.convenios.index');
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

            Convenio::destroy($id);

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.convenios.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.convenios.index');
        }
    }
}
