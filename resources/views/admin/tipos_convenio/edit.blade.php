@extends('adminlte::page')

@section('title', isset($tipo_convenio) ? 'Editar tipo de convenio' : 'Nuevo tipo de convenio')

@section('content_header')
    <h1>Tipos de Convenio</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if (isset($tipo_convenio))
                {{ Form::model($tipo_convenio, [
                    'route' => ['admin.tipos_convenio.update', $tipo_convenio->id],
                    'method' => 'PUT',
                    'role' => 'form',
                ]) }}
            @else
                {{ Form::open([
                    'route' => 'admin.tipos_convenio.store',
                    'method' => 'POST',
                    'role' => 'form',
                ]) }}
            @endif

            @if (isset($tipo_convenio))
                <div class="form-group">
                    <label for="id">{{ trans('message.code') }}</label>
                    {{ Form::text('id', null, ['id' => 'id', 'class' => 'form-control', 'readonly']) }}
                </div>
            @endif

            <div class="form-group">
                <label for="denominacion">Denominación</label>
                {{ Form::text('denominacion', null, [
                    'id' => 'denominacion',
                    'class' => 'form-control',
                    'placeholder' => trans('message.denomination'),
                    'required',
                    'maxlength' => 255,
                ]) }}
                @error('denominacion')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group text-right">
                <a class="btn btn-outline-secondary" href="{{ route('admin.tipos_convenio.index') }}">
                    {{ trans('message.close') }}
                </a>
                <button type="submit" class="btn btn-outline-primary">{{ trans('message.save') }}</button>
            </div>

            {{ Form::close() }}
        </div>
    </div>
@stop
