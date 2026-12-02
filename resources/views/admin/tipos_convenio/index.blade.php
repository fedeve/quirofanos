@extends('adminlte::page')

@section('title', 'Tipos de Convenio')

@section('content_header')
    <h1>Tipos de Convenio</h1>
@stop

@section('content')
    <div class="card">
        <a href="{{ route('admin.tipos_convenio.create') }}" title="Crear tipo de convenio"
            style="position:fixed; width:60px; height:60px; top:57px; right:40px;
            background-color:#FFF; color:#25d366; border-radius:50px; text-align:center;
            font-size:30px; box-shadow:2px 2px 3px #999; z-index:100;"
            onMouseOver="this.style.color='#FFF'; this.style.background='#25d366'"
            onMouseOut="this.style.color='#25d366'; this.style.background='#fff'">
            <i class="fa fa-plus" style="margin-top:16px"></i>
        </a>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Id</th>
                            <th>Denominación</th>
                            <th>Convenios asociados</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tipos_convenio as $tipo_convenio)
                            <tr>
                                <td>{{ $tipo_convenio->id }}</td>
                                <td>{{ $tipo_convenio->denominacion }}</td>
                                <td>{{ $tipo_convenio->convenios_count }}</td>
                                <td>
                                    <div class="d-flex">
                                        <form method="post"
                                            action="{{ route('admin.tipos_convenio.destroy', $tipo_convenio->id) }}">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger mr-2"
                                                title="{{ $tipo_convenio->convenios_count > 0 ? 'No se puede eliminar porque está asignado a convenios' : 'Eliminar tipo de convenio' }}"
                                                @disabled($tipo_convenio->convenios_count > 0)>
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                        <a class="btn btn-outline-primary"
                                            href="{{ route('admin.tipos_convenio.edit', $tipo_convenio->id) }}"
                                            title="Editar tipo de convenio">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay tipos de convenio registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
