<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipoCirugia;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException; 

class TipoCirugiaController extends Controller
{
    public function index()
    {
        
        $tipos_cirugia = TipoCirugia::all();

        return view('admin.tipos_cirugia.index', compact('tipos_cirugia'));
    }

    public function create()
    {
            return view('admin.tipos_cirugia.edit');
    }

    public function store(Request $request)
    {

        try {
            $tipos_cirugia = new TipoCirugia($request->all());


            $tipos_cirugia->save();

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.tipos_cirugia.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.tipos_cirugia.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $tipos_cirugia = TipoCirugia::findOrFail($id);
        
        return view('admin.tipos_cirugia.edit', compact('tipos_cirugia'));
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
            $tipos_cirugia = TipoCirugia::findOrFail($id);


            $tipos_cirugia->denominacion = strtoupper( strtolower($request->denominacion));
            $tipos_cirugia->color = $request->color;
            $tipos_cirugia->alerta = $request->alerta;
            

            $tipos_cirugia->save();

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.tipos_cirugia.index');
        } catch (QueryException  $ex) {

            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.tipos_cirugia.index');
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
           
            TipoCirugia::destroy($id);

            session()->flash('alert-success', trans('message.successaction'));
            return redirect()->route('admin.tipos_cirugia.index');
        } catch (QueryException  $ex) {
            session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.tipos_cirugia.index');
        }
    }
   
}