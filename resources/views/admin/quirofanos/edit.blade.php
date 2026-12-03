@extends('adminlte::page')

@section('title', 'Nuevo quirófano')


@section('content_header')
    <h1>Nuevo quirófano</h1>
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

                        @if (isset($quirofano))
                            {{ Form::model($quirofano, ['route' => ['admin.quirofanos.update', $quirofano->id], 'method' => 'PUT', 'role' => 'form', 'data-toggle' => 'validator']) }}
                        @else
                            {{ Form::open(['route' => 'admin.quirofanos.store', 'method' => 'POST', 'role' => 'form', 'data-toggle' => 'validator']) }}
                        @endif

                        @if (isset($quirofano->id))
                            <div class="row  col-md-12">
                                <div class="form-group col-md-6">
                                    <label for="id">Id</label>
                                    {{ Form::text('id', null, ['id' => 'id', 'class' => 'form-control', 'placeholder' => 'id', 'readonly']) }}
                                </div>
                            </div>
                        @endif
                        <div class="row  col-md-12">
                                <div class="col-md-6 form-group has-feedback">
                                    <label for="nombre">Nombre</label>
                                    {{ Form::text('nombre', null, array('id' => 'nombre','class' => 'form-control','placeholder' => trans('Nombre'), 'required')) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
                                  <div class="col-md-6 form-group has-feedback">
                            <label for="color">Color</label>
                            <div class="input-group">
                                <input id="color" name="color" type="color" value=
                                {{ isset($quirofano->color) ? $quirofano->color : "#ff0000" }} />
                            </div>
                        </div>
                               
                        
                            </div>

                        <div class="row  col-md-12">
                            <div class="col-md-6 form-group has-feedback">
                                <label for="direccion">Dirección</label>
                                {{ Form::text('direccion', null, ['id' => 'direccion', 'class' => 'form-control', 'placeholder' => 'Direccion']) }}
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>
                    
                            <div class="col-md-6  form-group has-feedback">
                            <label for="cuit">CUIT</label>
                                {{ Form::text('cuit', null, ['id' => 'cuit', 'class' => 'form-control', 'placeholder' => 'CUIT']) }}
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>

                        </div>
                          <div class="row  col-md-12">
                         <div class="col-md-6 form-group has-feedback">
                                    <label for="telefono">Teléfono</label>
                                    {{ Form::text('telefono', null, ['id' => 'telefono', 'class' => 'form-control', 'placeholder' => 'Telefono']) }}
                                    <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                                </div>
   <div class="col-md-6 form-group has-feedback">
                                <label for="mail">{{ trans('message.email') }}</label>
                                {{ Form::text('mail', null, ['id' => 'mail', 'class' => 'form-control', 'placeholder' => trans('message.email'), 'pattern' => '^[^@\\s]+@([^@\\s]+\\.)+[^@\\s]+$']) }}
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>
                                   </div>
                        <div class="row  col-md-12">
                        <div class="col-md-12  form-group has-feedback">
                                <label for="observacion">Observaciones </label>
                                <textarea class="form-control" name="observacion" id="observacion" rows="3">{{ isset($quirofano) ? $quirofano->observacion : '' }}</textarea>
                                <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                            </div>
                            </div>
                        <div class="box-footer col-md-6 form-group pull-right ">
                            <a type="button" class="btn btn-outline-danger"
                                href="{{ route('admin.quirofanos.index') }}">{{ trans('message.close') }}</a>
                            <button type="submit" class="btn btn-outline-primary">{{ trans('message.save') }}</button>
                        </div>
                        {{ Form::close() }}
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


@stop
