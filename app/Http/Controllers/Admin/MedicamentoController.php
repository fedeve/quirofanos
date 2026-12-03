<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        $medicamentos = Medicamento::orderBy('denominacion')->get();

        return view('admin.medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        return view('admin.medicamentos.edit');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'denominacion' => ['required', 'string', 'max:255'],
            'codigo' => ['nullable', 'string', 'max:255'],
            'notas' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        Medicamento::create($validated);

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.medicamentos.index');
    }

    public function edit(Medicamento $medicamento)
    {
        return view('admin.medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, Medicamento $medicamento)
    {
        $validated = $request->validate([
            'denominacion' => ['required', 'string', 'max:255'],
            'codigo' => ['nullable', 'string', 'max:255'],
            'notas' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $medicamento->update($validated);

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.medicamentos.index');
    }

    public function destroy(Medicamento $medicamento)
    {
        $medicamento->delete();

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.medicamentos.index');
    }
}
