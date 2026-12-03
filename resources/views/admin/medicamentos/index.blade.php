@extends('adminlte::page')

@section('title', 'Medicamentos')

@section('content_header')
    <h1>Medicamentos</h1>
@stop

@section('content')
    <div class="card">
        <a href="{{ route('admin.medicamentos.create') }}" title="Crear medicamento"
            style="position:fixed; width:60px; height:60px; top:57px; right:40px;
            background-color:#FFF; color:#25d366; border-radius:50px; text-align:center;
            font-size:30px; box-shadow:2px 2px 3px #999; z-index:100;"
            onMouseOver="this.style.color='#FFF'; this.style.background='#25d366'"
            onMouseOut="this.style.color='#25d366'; this.style.background='#fff'">
            <i class="fa fa-plus" style="margin-top:16px"></i>
        </a>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Id</th>
                            <th>Denominación</th>
                            <th>Código</th>
                            <th>Notas</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($medicamentos as $medicamento)
                            <tr>
                                <td>{{ $medicamento->id }}</td>
                                <td>{{ $medicamento->denominacion }}</td>
                                <td>{{ $medicamento->codigo }}</td>
                                <td>{{ $medicamento->notas }}</td>
                                <td>{{ $medicamento->stock }}</td>
                                <td>
                                    <div class="d-flex">
                                        <button type="button" class="btn btn-outline-success mr-2"
                                            title="Registrar ingreso o egreso"
                                            data-toggle="modal"
                                            data-target="#movimiento-medicamento-{{ $medicamento->id }}">
                                            <i class="fa fa-exchange-alt"></i>
                                        </button>
                                        <form method="post"
                                            action="{{ route('admin.medicamentos.destroy', $medicamento->id) }}">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger mr-2"
                                                title="Eliminar medicamento">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                        <a class="btn btn-outline-primary"
                                            href="{{ route('admin.medicamentos.edit', $medicamento->id) }}"
                                            title="Editar medicamento">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay medicamentos registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @foreach ($medicamentos as $medicamento)
                <div class="modal fade" id="movimiento-medicamento-{{ $medicamento->id }}" tabindex="-1"
                    role="dialog" aria-labelledby="titulo-movimiento-medicamento-{{ $medicamento->id }}"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <form method="post"
                            action="{{ route('admin.medicamentos.movimientos.store', $medicamento->id) }}">
                            @csrf
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="titulo-movimiento-medicamento-{{ $medicamento->id }}">
                                        Movimiento de {{ $medicamento->denominacion }}
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>Stock actual: <strong>{{ $medicamento->stock }}</strong></p>
                                    <div class="form-group">
                                        <label for="tipo-movimiento-medicamento-{{ $medicamento->id }}">Movimiento</label>
                                        <select class="form-control"
                                            id="tipo-movimiento-medicamento-{{ $medicamento->id }}"
                                            name="tipo_movimiento" required>
                                            <option value="">Seleccionar</option>
                                            <option value="ingreso">Ingreso</option>
                                            <option value="egreso">Egreso</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="cantidad-medicamento-{{ $medicamento->id }}">Cantidad</label>
                                        <input class="form-control" type="number" min="1" step="1"
                                            id="cantidad-medicamento-{{ $medicamento->id }}"
                                            name="cantidad" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="notas-medicamento-{{ $medicamento->id }}">Nota</label>
                                        <textarea class="form-control" rows="3"
                                            id="notas-medicamento-{{ $medicamento->id }}"
                                            name="notas"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-outline-primary">Registrar movimiento</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@stop
