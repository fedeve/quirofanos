@extends('adminlte::page')

@section('title', 'Nuevo tipo de cirugía')


@section('content_header')
<h1>Tipos de Cirugías</h1>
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

                    @if(isset($tipos_cirugia))
                    {{ Form::model($tipos_cirugia,['route'=>['admin.tipos_cirugia.update', $tipos_cirugia->id],'method' => 'PUT', 'role'=>'form', 'data-toggle'=>'validator']) }}
                    @else
                    {{ Form::open(['route' => 'admin.tipos_cirugia.store','method'=>'POST', 'role'=>'form', 'data-toggle'=>'validator']) }}
                    @endif

                    @if(isset($tipos_cirugia->id))
                    <div class="row  col-md-12">
                    <div class="form-group col-md-6">
                        <label for="id">{{ trans('message.code') }}</label>
                        {{ Form::text('id', null, array('id' => 'id','class' => 'form-control','placeholder'=>"id", 'readonly')) }}
                    </div>
                    </div>
                    @endif
                    <div class="row  col-md-12">
                        <div class="col-md-6 form-group has-feedback">
                            <label for="denominacion">Denominación</label>
                            {{ Form::text('denominacion', null, array('id' => 'denominacion','class' => 'form-control','placeholder' => trans('message.denomination'), 'required')) }}
                            <span class="glyphicon form-control-feedback" aria-hidden="true"></span>
                        </div>

                        <div class="col-md-6 form-group has-feedback">
                            <label for="color">Color</label>
                            <div class="input-group">
                                <input id="color" name="color" type="color" value=
                                {{ isset($tipos_cirugia->color) ? $tipos_cirugia->color : "#ff0000" }} />
                            </div>
                        </div>
                    </div> 
                    <div class="row col-md-12">  
                        <div class="col-md-6 form-group has-feedback">
                            <label for="alerta">Alerta</label>
                            {{ Form::select('alerta',[ 'No' => 'No', 'Si' => 'Si'], null, array('id' => 'alerta','class' => 'form-control') )}}
                            <span class="glyphicon form-control-feedback" aria-hidden="true"></span>      
                        </div>
                    </div>

                <div class="box-footer col-md-6 form-group pull-right ">
                   <a type="button" class="btn btn-outline-danger" href="{{route('admin.tipos_cirugia.index')}}">{{ trans('message.close') }}</a>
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