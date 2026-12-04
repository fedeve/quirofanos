@extends('adminlte::page')

@section('title', 'Nueva cirugía')


@section('content_header')
    <h1>Cirugías</h1>

@stop

@section('content')
    <div class="card">
        <div class="cadr-body">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">

                        <h3 class="box-title"></h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        @if (isset($cirugia->id))
                            <div class="row col-md-12 align-items-end">
                                <div class="form-group col-md-3">
                                    <label for="id">{{ trans('message.code') }}</label>
                                    {{ Form::text('id', $cirugia->id, ['id' => 'id', 'class' => 'form-control', 'placeholder' => 'id', 'readonly']) }}
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="descargar-cirugia">Detalle de cirugía</label>
                                    <form method="get" action="{{ route('admin.cirugias.pdf', $cirugia->id) }}">
                                        <button id="descargar-cirugia" type="submit" class="btn btn-outline-danger"
                                            title="Descargar detalle de cirugía">
                                            <i class="fa fa-file-pdf"></i>
                                        </button>
                                    </form>
                                </div>
                                @if ($cirugia->hasEvaluacion())
                                    <div class="form-group col-md-6 ml-auto">
                                        <label for="id">Asociar Evaluación</label>
                                        <form method="get"
                                            action="{{ route('admin.evaluaciones_anestesicas.asociar', $cirugia->id) }}">
                                            <button type="submit" class="btn btn-outline-primary"
                                                title="Asociar Evaluacion" {{ $cirugia->hasEvaluacion() ? '' : 'disabled' }}>
                                                <i class="fa fa-file"></i>
                                            </button>
                                        </form>
                                    </div>

                                @else
                                    <div class="form-group col-md-3">
                                        <label for="id">Descargar</label>
                                        <form method="get" 
                                            action="{{ route('admin.evaluaciones_anestesicas.export_evaluacion_pdf', ['id' => $cirugia->getEvaluacion(), 'mode' => 'pdf']) }}">
                                            <button type="submit" class="btn btn-outline-danger "
                                                title="Descargar Evaluacion">
                                                <i class="fa fa-download"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="id">Editar Evaluación</label>
                                        <form method="get"
                                            action="{{ route('admin.evaluaciones_anestesicas.edit', $cirugia->getEvaluacion()) }}">
                                            <button type="submit" class="btn btn-outline-success"
                                                title="Editar Evaluacion Anestesica">
                                                <i class="fa fa-file"></i>
                                            </button>
                                        </form>
                                    </div>

                                @endif
                            </div>
                        @endif

                        @if (isset($cirugia->id))
                            {{ Form::model($cirugia, ['route' => ['admin.cirugias.update', $cirugia->id], 'method' => 'PUT', 'role' => 'form', 'data-toggle' => 'validator', 'files' => true]) }}
                        @else
                            {{ Form::open(['route' => 'admin.cirugias.store', 'method' => 'POST', 'role' => 'form', 'data-toggle' => 'validator', 'files' => true]) }}
                        @endif
                        {{ Form::hidden('url', URL::previous()) }}


                        <div class="row  col-md-12">
                            <div class="col-md-6 form-group has-feedback">
                                <label for="id_quirofano">Quirófano</label>
                                {{ Form::select('id_quirofano', $quirofanos, null, ['id' => 'id_quirofano', 'class' => 'form-control select2']) }}
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>
                            <div class="col-md-6 form-group paciente-select has-feedback">
                                <a class="btn btn-xs btn-primary btn-add-paciente" title="Agregar Paciente" role="button">
                                    <i class="fa fa-plus"></i></a>

                                <label for="id_paciente">Paciente</label> @if (isset($cirugia->id_paciente)) <a href="https://api.whatsapp.com/send?phone=549{{ $cirugia->Paciente->telefono }}"
                                            title="Enviar Mensaje">
                                            <img src="{{ asset('img/whatsapp.png') }}"
                                                style=" width:20px;	height:20px;  " />
                                        </a> @endif
                                @if (isset($cirugia->id_paciente))
                                    {{ Form::select('id_paciente', $pacientes, $cirugia->id_paciente, ['id' => 'id_paciente', 'class' => 'form-control select2']) }}
                                @else
                                    {{ Form::select('id_paciente', $pacientes, null, ['id' => 'id_paciente', 'class' => 'form-control select2']) }}
                                @endif
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>

                        </div>
                        <div class="paciente_section">
                            <hr style="background-color:blue ; height: 1px">
                            </hr>


                            <div class="row col-md-12">
                                <h5 class=" box-title">
                                    <a class="btn btn-xs btn-warning btn-delete-paciente" title="Seleccionar paciente"
                                        role="button">
                                        <i class="fa fa-minus"></i></a> Nuevo Paciente
                                </h5>
                                <div class="col-md-6 form-group">
                                    <label for="nombre_paciente">Nombre</label>
                                    {{ Form::text('nombre_paciente', null, ['id' => 'nombre_paciente', 'class' => 'form-control', 'placeholder' => 'Nombre del paciente']) }}
                                </div>
                                <div class=" col-md-6 form-group">
                                    <label for="telefono_paciente">Telefono</label>
                                    {{ Form::text('telefono_paciente', null, ['id' => 'telefono_paciente', 'class' => 'form-control', 'placeholder' => 'Telefono del paciente']) }}
                                </div>
  <div class="col-md-6 form-group">
                                    <label for="dni_paciente">DNI</label>
                                    {{ Form::text('dni_paciente', null, ['id' => 'dni_paciente', 'class' => 'form-control', 'placeholder' => 'DNI del paciente']) }}
                                </div>
                                <div class=" col-md-6 form-group">
                                    <label for="numero_afiliado">Numero de Afiliado</label>
                                    {{ Form::text('numero_afiliado', null, ['id' => 'numero_afiliado', 'class' => 'form-control', 'placeholder' => 'Numero de afiliado']) }}
                                </div>
                            </div>
                            <hr style="background-color:blue ; height: 1px">
                        </div>

                        <div class="row  col-md-12">

                            @if (!isset(Auth::user()->Profesional))
                                <div class="col-md-6 form-group has-feedback">
                                    <label for="id_profesional">Anestesiólogo</label>
                                    {{ Form::select('id_profesional', $profesionales, null, ['id' => 'id_profesional', 'class' => 'form-control select2']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
                            @endif

                             <div class="col-md-6 form-group has-feedback">
                                <label for="id_convenio">Convenio</label>
                                {{ Form::select('id_convenio', $convenios, null, ['id' => 'id_convenio', 'class' => 'form-control select2']) }}
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>
                            
                        </div>
                        <div class="row  col-md-12">

                            <div class="col-md-6 form-group profesional-select has-feedback">
                                <a class="btn btn-xs btn-primary btn-add-profesional" title="Cirujano" role="button"> <i
                                        class="fa fa-plus"></i></a>

                                <label for="id_profesional_afin">Cirujano</label>
                                @if (isset($cirugia->id_profesional_afin))
                                    {{ Form::select('id_profesional_afin', $profesionales_afines, $cirugia->id_profesional_afin, ['id' => 'id_profesional_afin', 'class' => 'form-control select2']) }}
                                @else
                                    {{ Form::select('id_profesional_afin', $profesionales_afines, null, ['id' => 'id_profesional_afin', 'class' => 'form-control select2']) }}
                                @endif
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>


                        </div>
                       
                        <div class="profesional_section">
                            <hr style="background-color:blue ; height: 1px">
                            </hr>


                            <div class="row col-md-12">
                                <h5 class=" box-title">
                                    <a class="btn btn-xs btn-warning btn-delete-profesional" title="Seleccionar Cirujano"
                                        role="button">
                                        <i class="fa fa-minus"></i></a> Nuevo Cirujano
                                </h5>
                                <div class="col-md-6 form-group">
                                    <label for="nombre_profesional">Nombre</label>
                                    {{ Form::text('nombre_profesional', null, ['id' => 'nombre_profesional', 'class' => 'form-control', 'placeholder' => 'Nombre del cirujano']) }}
                                </div>
                                <div class=" col-md-6 form-group">
                                    <label for="matricula_profesional">Matricula</label>
                                    {{ Form::text('matricula_profesional', null, ['id' => 'matricula_profesional', 'class' => 'form-control', 'placeholder' => 'Matricula del cirujano']) }}
                                </div>


                            </div>
                            <hr style="background-color:blue ; height: 1px">
                        </div>
                         <div class="col-md-6 form-group has-feedback">
                                <label for="fecha">Fecha</label>
                                <div class="input-group date">

                                    {{ Form::text('fecha', isset($fecha) ? $fecha : null, ['id' => 'fecha', 'class' => 'form-control', 'placeholder' => 'dd-mm-aaaa']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>

                            </div>
                        <div class="row col-md-12">
                            <div class="col-md-6 form-group has-feedback">
                                <label for="hora_inicio">Horario inicio</label>
                                <div class="row">
                                    <div class="col-md-3 form-group has-feedback">

                                        {{ Form::select('hora_inicio', $horas, isset($hora) ? $hora : null, ['id' => 'hora_inicio', 'class' => 'form-control']) }}
                                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                    </div>
                                    <div class="col-md-3 form-group has-feedback">

                                        {{ Form::select('minuto_inicio', $minutos, isset($minuto) ? $minuto : null, ['id' => 'minuto_inicio', 'class' => 'form-control']) }}
                                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 form-group has-feedback">
                                <div class="row">
                                    <div class="col-md-6 ">
                                        <label for="hora_fin">Horario Fin</label>
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-3 form-group has-feedback">

                                        {{ Form::select('hora_fin', $horas, isset($hora_hasta) ? $hora_hasta : null, ['id' => 'hora_fin', 'class' => 'form-control']) }}
                                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                    </div>
                                    <div class="col-md-3 form-group has-feedback">

                                        {{ Form::select('minuto_fin', $minutos, isset($minuto) ? $minuto : null, ['id' => 'minuto_fin', 'class' => 'form-control']) }}
                                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                    </div>
                                  
                                </div>
                            </div>
                            <div class="row  col-md-12">
                                <div class="col-md-6 form-group has-feedback">
                                    <label for="id_tipos_cirugia">Tipo de cirugía</label>
                                    {{ Form::select('id_tipos_cirugia', $tipos_cirugia, null, ['id' => 'id_tipos_cirugia', 'class' => 'form-control select2']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
                                @if (isset($cirugia->id))
                                    <div class="col-md-6 form-group has-feedback">
                                        <label for="id_estado_cirugias">Estado</label>
                                        {{ Form::select('id_estado_cirugias', $estado_cirugias, null, ['id' => 'id_estado_cirugias', 'class' => 'form-control select2']) }}
                                        <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                    </div>
                                @endif

                            </div>

                            <div class="row  col-md-12">
                                <div class="col-md-6 form-group has-feedback">
                                    <label for="id_practica">Práctica</label>
                                    {{ Form::select('id_practica', $practicas, null, ['id' => 'id_practica', 'class' => 'form-control select2']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
                                <div class="col-md-6 form-group has-feedback">
                                    <label for="preanestesico">Pre Anestésico</label>
                                    {{ Form::select('preanestesico', ['No' => 'No', 'Si' => 'Si'], null, ['id' => 'preanestesico', 'class' => 'form-control']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
                            </div>
                            <div class="row col-md-12">
                                <div class="col-md-6 form-group has-feedback">
                                    <label for="autorizacion">¿La práctica fue autorizada?</label>
                                    {{ Form::select('autorizacion', ['No' => 'No', 'Si' => 'Sí'], null, ['id' => 'autorizacion', 'class' => 'form-control']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
                            </div>

                            <div class="row col-md-12">
                                <div class="col-12">
                                    <h5>Medicamentos</h5>
                                    @error('medicamentos')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    @foreach ($errors->get('medicamentos.*') as $medicamentoErrors)
                                        @foreach ($medicamentoErrors as $error)
                                            <div class="text-danger">{{ $error }}</div>
                                        @endforeach
                                    @endforeach
                                    <table class="table table-sm" id="medicamentos-cirugia">
                                        <thead>
                                            <tr>
                                                <th>Medicamento</th>
                                                <th style="width: 180px">Cantidad</th>
                                                <th>Notas</th>
                                                <th style="width: 80px">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $medicamentosSeleccionados = old(
                                                    'medicamentos',
                                                    isset($cirugia)
                                                        ? $cirugia->Medicamentos->map(fn ($medicamento) => [
                                                            'id_medicamento' => $medicamento->id,
                                                            'cantidad' => $medicamento->pivot->cantidad,
                                                            'notas' => $medicamento->pivot->notas,
                                                        ])->all()
                                                        : [],
                                                );
                                            @endphp
                                            @foreach ($medicamentosSeleccionados as $indice => $seleccion)
                                                <tr>
                                                    <td>
                                                        <select class="form-control" name="medicamentos[{{ $indice }}][id_medicamento]" required>
                                                            <option value="">Seleccione un medicamento</option>
                                                            @foreach ($medicamentos_disponibles as $medicamento)
                                                                <option value="{{ $medicamento->id }}"
                                                                    @selected((string) ($seleccion['id_medicamento'] ?? '') === (string) $medicamento->id)>
                                                                    {{ $medicamento->denominacion }} (stock: {{ $medicamento->stock }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input class="form-control" type="number" min="1" step="1"
                                                            name="medicamentos[{{ $indice }}][cantidad]"
                                                            value="{{ $seleccion['cantidad'] ?? 1 }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea class="form-control" rows="1"
                                                            name="medicamentos[{{ $indice }}][notas]">{{ $seleccion['notas'] ?? '' }}</textarea>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-outline-danger quitar-medicamento"
                                                            title="Quitar medicamento">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-outline-primary" id="agregar-medicamento">
                                        <i class="fa fa-plus"></i> Agregar medicamento
                                    </button>
                                </div>
                            </div>

                            <div class="row col-md-12 mt-3">
                                <div class="col-12">
                                    <h5>Insumos</h5>
                                    @error('insumos')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    @foreach ($errors->get('insumos.*') as $insumoErrors)
                                        @foreach ($insumoErrors as $error)
                                            <div class="text-danger">{{ $error }}</div>
                                        @endforeach
                                    @endforeach
                                    <table class="table table-sm" id="insumos-cirugia">
                                        <thead>
                                            <tr>
                                                <th>Insumo</th>
                                                <th style="width: 180px">Cantidad</th>
                                                <th>Notas</th>
                                                <th style="width: 80px">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $insumosSeleccionados = old(
                                                    'insumos',
                                                    isset($cirugia)
                                                        ? $cirugia->Insumos->map(fn ($insumo) => [
                                                            'id_insumo' => $insumo->id,
                                                            'cantidad' => $insumo->pivot->cantidad,
                                                            'notas' => $insumo->pivot->notas,
                                                        ])->all()
                                                        : [],
                                                );
                                            @endphp
                                            @foreach ($insumosSeleccionados as $indice => $seleccion)
                                                <tr>
                                                    <td>
                                                        <select class="form-control" name="insumos[{{ $indice }}][id_insumo]" required>
                                                            <option value="">Seleccione un insumo</option>
                                                            @foreach ($insumos_disponibles as $insumo)
                                                                <option value="{{ $insumo->id }}"
                                                                    @selected((string) ($seleccion['id_insumo'] ?? '') === (string) $insumo->id)>
                                                                    {{ $insumo->denominacion }} (stock: {{ $insumo->stock }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input class="form-control" type="number" min="1" step="1"
                                                            name="insumos[{{ $indice }}][cantidad]"
                                                            value="{{ $seleccion['cantidad'] ?? 1 }}" required>
                                                    </td>
                                                    <td>
                                                        <textarea class="form-control" rows="1"
                                                            name="insumos[{{ $indice }}][notas]">{{ $seleccion['notas'] ?? '' }}</textarea>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-outline-danger quitar-insumo"
                                                            title="Quitar insumo">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-outline-primary" id="agregar-insumo">
                                        <i class="fa fa-plus"></i> Agregar insumo
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                @foreach ([
                                    'quirurgico' => ['input' => 'protocolo_quirurgico', 'path' => 'protocolo_quirurgico_path', 'name' => 'protocolo_quirurgico_nombre', 'label' => 'Protocolo quirúrgico'],
                                    'anestesico' => ['input' => 'protocolo_anestesico', 'path' => 'protocolo_anestesico_path', 'name' => 'protocolo_anestesico_nombre', 'label' => 'Protocolo anestésico'],
                                ] as $tipo => $protocolo)
                                    <div class="col-md-6 form-group">
                                        <label for="{{ $protocolo['input'] }}">{{ $protocolo['label'] }}</label>
                                        @if (isset($cirugia->id) && $cirugia->{$protocolo['path']})
                                            <div class="mb-2">
                                                <span class="text-success">Cargado:</span>
                                                <a href="{{ route('admin.cirugias.protocolos.download', ['id' => $cirugia->id, 'type' => $tipo]) }}">
                                                    {{ $cirugia->{$protocolo['name']} }}
                                                </a>
                                            </div>
                                        @else
                                            <div class="text-muted mb-2">Sin cargar</div>
                                        @endif
                                        <input type="file" class="form-control" id="{{ $protocolo['input'] }}"
                                            name="{{ $protocolo['input'] }}">
                                        <small class="form-text text-muted">Máximo 80 MB. Si ya hay un archivo, solo se reemplaza al seleccionar uno nuevo.</small>
                                        @error($protocolo['input'])
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>

                            <div class="row">
                                <div class="col-sm-12  form-group has-feedback">
                                    <label for="observacion">Observaciones </label>
                                    <textarea class="form-control" name="observacion" id="observacion" rows="3">{{ isset($cirugia) ? $cirugia->observacion : '' }}</textarea>
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>

                            </div>
                        </div>



                        <div class="box-footer">
                            <div class="row  col-md-12">
                                <div class="col-md-6 form-group pull-right">
                                    <a type="button" class="btn btn-outline-danger"
                                        href="{{ url()->previous() }}">{{ trans('message.close') }}</a>

                                    <button type="submit"
                                        class="btn btn-outline-primary">{{ trans('message.save') }}</button>
                                </div>
                                {{ Form::close() }}
                                <div class="col-md-6 form-group">
                                    @if (isset($cirugia->id))
                                        <form method="post" action="{{ route('admin.cirugias.destroy', $cirugia->id) }}">
                                            @method('delete') @csrf
                                            <button type="submit" class="btn btn-outline-danger" title="Eliminar cirugía">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- /.box-body -->
                    </div>
                </div>
                <!-- /.box -->
            </div>


        </div>
    </div>
@stop

@section('css')
@stop


@section('js')

    <script src="{{ asset('admin1/cirugias/edit.js') }}"></script>
    <script src="{{ asset('admin1/cirugias/edit_paciente.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabla = document.querySelector('#medicamentos-cirugia tbody');
            const botonAgregar = document.getElementById('agregar-medicamento');
            const plantilla = `
                <tr>
                    <td>
                        <select class="form-control" name="medicamentos[__INDEX__][id_medicamento]" required>
                            <option value="">Seleccione un medicamento</option>
                            @foreach ($medicamentos_disponibles as $medicamento)
                                <option value="{{ $medicamento->id }}">{{ $medicamento->denominacion }} (stock: {{ $medicamento->stock }})</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input class="form-control" type="number" min="1" step="1" name="medicamentos[__INDEX__][cantidad]" value="1" required></td>
                    <td><textarea class="form-control" rows="1" name="medicamentos[__INDEX__][notas]"></textarea></td>
                    <td><button type="button" class="btn btn-outline-danger quitar-medicamento" title="Quitar medicamento"><i class="fa fa-trash"></i></button></td>
                </tr>`;

            botonAgregar.addEventListener('click', function () {
                const indice = Date.now();
                tabla.insertAdjacentHTML('beforeend', plantilla.replaceAll('__INDEX__', indice));
            });

            tabla.addEventListener('click', function (event) {
                const boton = event.target.closest('.quitar-medicamento');
                if (boton) {
                    boton.closest('tr').remove();
                }
            });

            const tablaInsumos = document.querySelector('#insumos-cirugia tbody');
            const botonAgregarInsumo = document.getElementById('agregar-insumo');
            const plantillaInsumo = `
                <tr>
                    <td>
                        <select class="form-control" name="insumos[__INDEX__][id_insumo]" required>
                            <option value="">Seleccione un insumo</option>
                            @foreach ($insumos_disponibles as $insumo)
                                <option value="{{ $insumo->id }}">{{ $insumo->denominacion }} (stock: {{ $insumo->stock }})</option>
                            @endforeach
                        </select>
                    </td>
                    <td><input class="form-control" type="number" min="1" step="1" name="insumos[__INDEX__][cantidad]" value="1" required></td>
                    <td><textarea class="form-control" rows="1" name="insumos[__INDEX__][notas]"></textarea></td>
                    <td><button type="button" class="btn btn-outline-danger quitar-insumo" title="Quitar insumo"><i class="fa fa-trash"></i></button></td>
                </tr>`;

            botonAgregarInsumo.addEventListener('click', function () {
                const indice = Date.now();
                tablaInsumos.insertAdjacentHTML('beforeend', plantillaInsumo.replaceAll('__INDEX__', indice));
            });

            tablaInsumos.addEventListener('click', function (event) {
                const boton = event.target.closest('.quitar-insumo');
                if (boton) {
                    boton.closest('tr').remove();
                }
            });
        });
    </script>

@stop
