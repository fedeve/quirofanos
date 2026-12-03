@extends('adminlte::page')

@section('title', 'Lista de cirugías')

@section('content_header')
    <h1>Cirugías</h1>
@stop

@section('content')
    <div class="card">
        <a href="{{ route('admin.cirugias.create') }}" title="Crear nueva cirugía"
            style="position:fixed;	width:60px;	height:60px; top:57px;	right:40px;
    background-color:#FFF;	color:#25d366;	border-radius:50px;	text-align:center;
    font-size:30px;	box-shadow: 2px 2px 3px #999; z-index:100;"
            onMouseOver="this.style.color='#FFF'; this.style.background = '#25d366'"
            onMouseOut="this.style.color='#25d366'; this.style.background = '#fff'">
            <i class="fa fa-plus" style="margin-top:16px"></i>
        </a>

        @include('admin.cirugias.partials.busqueda')

    </div>

    <div class="card">
        <div class="card-body">
            <div class="form-group col-sm-12">
                <div class="row">
                    <br>
                </div>
                <table id="cirugias" class="table table-striped col-sm-12">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Id</th>
                            <th>Paciente</th>
                            <th>Anestesiólogo</th>
                            <th>Cirujano</th>
                            <th>Pre Anestésico</th>
                            <th>Institución</th>
                            <th>Fecha</th>
                            <th>Horario inicio</th>
                            <th>Horario fin</th>
                            <th>Estado</th>
                            <th><i class="fa fa-trash"></i></th>
                            <th><i class="fa fa-edit"></i></th>
                            <th><i class="fa fa-file-pdf"></i></th>
                            <th colspan="1"><i class="fa fa-file"></i></th>
                            <th colspan="1"><i class="fa fa-file"></i></th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cirugias as $cirugia)
                            <tr>
                                <td>{{ $cirugia->id }}</td>
                                <td>
                                    @if (isset($cirugia->Paciente))
                                        {{ $cirugia->Paciente->nombre }}
                                        <a href="https://api.whatsapp.com/send?phone=549{{ $cirugia->Paciente->telefono }}"
                                            title="Enviar Mensaje">
                                            <img src="{{ asset('img/whatsapp.png') }}"
                                                style=" width:20px;	height:20px;  " />
                                        </a>
                                    @endif

                                </td>
                                <td>{{ isset($cirugia->Profesional) ? $cirugia->Profesional->nombre : '' }}</td>
                                <td>{{ isset($cirugia->ProfesionalAfin) ? $cirugia->ProfesionalAfin->nombre : '' }}</td>
                                <td>{{ $cirugia->preanestesico }}</td>
                                <td>{{ isset($cirugia->Institucion) ? $cirugia->Institucion->nombre : '' }}</td>
                                <td>{{ $cirugia->fecha }}</td>
                                <td>{{ $cirugia->hora_inicio . ':' . $cirugia->minuto_inicio }}</td>
                                <td>{{ $cirugia->hora_fin . ':' . $cirugia->minuto_fin }}</td>

                                <td>{{ isset($cirugia->EstadoCirugia) ? $cirugia->EstadoCirugia->denominacion : '' }}</td>
                                <td>
                                    <form method="post" action="{{ route('admin.cirugias.destroy', $cirugia->id) }}">
                                        @method('delete')
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger" title="Eliminar cirugía">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form method="get" action="{{ route('admin.cirugias.edit', $cirugia->id) }}">
                                        <button type="submit" class="btn btn-outline-primary" title="Editar cirugía">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <a href="{{ route('admin.cirugias.pdf', $cirugia->id) }}"
                                        class="btn btn-outline-danger" title="Descargar detalle de cirugía">
                                        <i class="fa fa-file-pdf"></i>
                                    </a>
                                </td>
                                @if ($cirugia->hasEvaluacion())
                                    <td colspan="1">
                                        <form method="get"
                                            action="{{ route('admin.evaluaciones_anestesicas.asociar', $cirugia->id) }}">
                                            <button type="submit" class="btn btn-outline-primary"
                                                title="Asociar Evaluacion" {{ $cirugia->hasEvaluacion() ? '' : 'disabled' }}>
                                                <i class="fa fa-file"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td colspan="1">

                                    </td>
                                @else
                                    <td colspan="1">
                                        <form method="get"
                                            action="{{ route('admin.evaluaciones_anestesicas.export_evaluacion_pdf', ['id' => $cirugia->getEvaluacion(), 'mode' => 'pdf']) }}">
                                            <button type="submit" class="btn btn-outline-danger"
                                                title="Descargar Evaluacion">
                                                <i class="fa fa-file"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td colspan="1">

                                        <form method="get"
                                            action="{{ route('admin.evaluaciones_anestesicas.edit', $cirugia->getEvaluacion()) }}">
                                            <button type="submit" class="btn btn-outline-success"
                                                title="Editar Evaluacion Anestesica">
                                                <i class="fa fa-file"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @stop

    @section('css')
    @stop

    @section('js')

        <script src="{{ asset('admin1/cirugias/index.js') }}"></script>

    @stop
