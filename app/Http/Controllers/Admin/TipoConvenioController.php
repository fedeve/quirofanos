<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipoConvenio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoConvenioController extends Controller
{
    public function index()
    {
        $tipos_convenio = TipoConvenio::withCount('Convenios')
            ->orderBy('denominacion')
            ->get();

        return view('admin.tipos_convenio.index', compact('tipos_convenio'));
    }

    public function create()
    {
        return view('admin.tipos_convenio.edit');
    }

    public function store(Request $request)
    {
        $denominacion = $request->input('denominacion');
        if (is_string($denominacion)) {
            $request->merge(['denominacion' => strtoupper(trim($denominacion))]);
        }

        $validated = $request->validate([
            'denominacion' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tipos_convenio', 'denominacion'),
            ],
        ]);

        TipoConvenio::create([
            'denominacion' => $validated['denominacion'],
        ]);

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.tipos_convenio.index');
    }

    public function edit($id)
    {
        $tipo_convenio = TipoConvenio::findOrFail($id);

        return view('admin.tipos_convenio.edit', compact('tipo_convenio'));
    }

    public function update(Request $request, $id)
    {
        $tipo_convenio = TipoConvenio::findOrFail($id);
        $denominacion = $request->input('denominacion');
        if (is_string($denominacion)) {
            $request->merge(['denominacion' => strtoupper(trim($denominacion))]);
        }

        $validated = $request->validate([
            'denominacion' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tipos_convenio', 'denominacion')->ignore($tipo_convenio->id),
            ],
        ]);

        $tipo_convenio->denominacion = $validated['denominacion'];
        $tipo_convenio->save();

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.tipos_convenio.index');
    }

    public function destroy($id)
    {
        $tipo_convenio = TipoConvenio::findOrFail($id);

        if ($tipo_convenio->Convenios()->exists()) {
            session()->flash('alert-danger', 'No se puede eliminar el tipo porque está asignado a uno o más convenios.');

            return redirect()->route('admin.tipos_convenio.index');
        }

        $tipo_convenio->delete();

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.tipos_convenio.index');
    }
}
