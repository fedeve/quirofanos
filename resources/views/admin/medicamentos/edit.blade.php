@extends('adminlte::page')

@section('title', isset($medicamento) ? 'Editar medicamento' : 'Nuevo medicamento')

@section('content_header')
    <h1>{{ isset($medicamento) ? 'Editar medicamento' : 'Nuevo medicamento' }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if (isset($medicamento))
                {{ Form::model($medicamento, [
                    'route' => ['admin.medicamentos.update', $medicamento->id],
                    'method' => 'PUT',
                    'role' => 'form',
                ]) }}
            @else
                {{ Form::open([
                    'route' => 'admin.medicamentos.store',
                    'method' => 'POST',
                    'role' => 'form',
                ]) }}
            @endif

            @if (isset($medicamento))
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
                    'required',
                    'maxlength' => 255,
                ]) }}
                @error('denominacion')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="codigo">Código</label>
                {{ Form::text('codigo', null, [
                    'id' => 'codigo',
                    'class' => 'form-control',
                    'maxlength' => 255,
                ]) }}
                @error('codigo')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="notas">Notas</label>
                {{ Form::textarea('notas', null, [
                    'id' => 'notas',
                    'class' => 'form-control',
                    'rows' => 3,
                ]) }}
                @error('notas')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                {{ Form::number('stock', null, [
                    'id' => 'stock',
                    'class' => 'form-control',
                    'required',
                    'min' => 0,
                    'step' => 1,
                ]) }}
                @error('stock')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group text-right">
                <a class="btn btn-outline-secondary" href="{{ route('admin.medicamentos.index') }}">
                    {{ trans('message.close') }}
                </a>
                <button type="submit" class="btn btn-outline-primary">{{ trans('message.save') }}</button>
            </div>

            {{ Form::close() }}
        </div>
    </div>
@stop
