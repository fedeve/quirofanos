<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insumo;
use App\Models\Medicamento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MovimientoInventarioController extends Controller
{
    public function medicamento(Request $request, Medicamento $medicamento)
    {
        return $this->registrar(
            $request,
            $medicamento,
            'cirugia_medicamentos',
            'id_medicamento',
            'admin.medicamentos.index'
        );
    }

    public function insumo(Request $request, Insumo $insumo)
    {
        return $this->registrar(
            $request,
            $insumo,
            'cirugia_insumos',
            'id_insumo',
            'admin.insumos.index'
        );
    }

    private function registrar(
        Request $request,
        Model $articulo,
        string $tabla,
        string $foreignKey,
        string $rutaIndex
    ) {
        $validated = $request->validate([
            'tipo_movimiento' => ['required', Rule::in(['ingreso', 'egreso'])],
            'cantidad' => ['required', 'integer', 'min:1'],
            'notas' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($articulo, $tabla, $foreignKey, $validated) {
            $articuloBloqueado = $articulo->newQuery()
                ->whereKey($articulo->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['tipo_movimiento'] === 'egreso' && $articuloBloqueado->stock < $validated['cantidad']) {
                throw ValidationException::withMessages([
                    'cantidad' => "No hay stock suficiente. Disponible: {$articuloBloqueado->stock}.",
                ]);
            }

            $diferenciaStock = $validated['tipo_movimiento'] === 'ingreso'
                ? $validated['cantidad']
                : -$validated['cantidad'];

            $articuloBloqueado->stock += $diferenciaStock;
            $articuloBloqueado->save();

            $ahora = now();
            DB::table($tabla)->insert([
                'id_cirugia' => null,
                $foreignKey => $articuloBloqueado->getKey(),
                'id_paciente' => null,
                'cantidad' => $validated['cantidad'],
                'tipo_movimiento' => $validated['tipo_movimiento'],
                'notas' => $validated['notas'] ?? null,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        });

        session()->flash('alert-success', trans('message.successaction'));

        return redirect()->route($rutaIndex);
    }
}
