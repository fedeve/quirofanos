@extends('adminlte::page')

@section('title', isset($insumo) ? 'Editar insumo' : 'Nuevo insumo')

@section('content_header')
    <h1>{{ isset($insumo) ? 'Editar insumo' : 'Nuevo insumo' }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if (isset($insumo))
                {{ Form::model($insumo, [
                    'route' => ['admin.insumos.update', $insumo->id],
                    'method' => 'PUT',
                    'role' => 'form',
                ]) }}
            @else
                {{ Form::open([
                    'route' => 'admin.insumos.store',
                    'method' => 'POST',
                    'role' => 'form',
                ]) }}
            @endif

            @if (isset($insumo))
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
                <label for="descripcion">Descripción</label>
                {{ Form::textarea('descripcion', null, [
                    'id' => 'descripcion',
                    'class' => 'form-control',
                    'rows' => 4,
                ]) }}
                @error('descripcion')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group text-right">
                <a class="btn btn-outline-secondary" href="{{ route('admin.insumos.index') }}">
                    {{ trans('message.close') }}
                </a>
                <button type="submit" class="btn btn-outline-primary">{{ trans('message.save') }}</button>
            </div>

            {{ Form::close() }}
        </div>
    </div>
@stop
