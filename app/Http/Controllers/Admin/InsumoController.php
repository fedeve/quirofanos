<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insumo;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    public function index()
    {
        $insumos = Insumo::orderBy('denominacion')->get();

        return view('admin.insumos.index', compact('insumos'));
    }

    public function create()
    {
        return view('admin.insumos.edit');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'denominacion' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'notas' => ['nullable', 'string'],
            'descripcion' => ['nullable', 'string'],
        ]);

        Insumo::create($validated);

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.insumos.index');
    }

    public function edit(Insumo $insumo)
    {
        return view('admin.insumos.edit', compact('insumo'));
    }

    public function update(Request $request, Insumo $insumo)
    {
        $validated = $request->validate([
            'denominacion' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'notas' => ['nullable', 'string'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $insumo->update($validated);

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.insumos.index');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route('admin.insumos.index');
    }
}
