@extends('adminlte::page')

@section('title', 'Lista de tipos de cirugías')

@section('content_header')
    <h1>Tipos de Cirugías</h1>
@stop

@section('content')
    <div class="card">
        <a href="{{ route('admin.tipos_cirugia.create') }}" title="Crear nuevo tipo de cirugía"
            style="position:fixed;	width:60px;	height:60px; top:57px;	right:40px;
    background-color:#FFF;	color:#25d366;	border-radius:50px;	text-align:center;
    font-size:30px;	box-shadow: 2px 2px 3px #999; z-index:100;"
             onMouseOver="this.style.color='#FFF'; this.style.background = '#25d366'"
            onMouseOut="this.style.color='#25d366'; this.style.background = '#fff'">
            <i class="fa fa-plus" style="margin-top:16px"></i>
        </a>
        <div class="cadr-body">
            <div class="form-group col-sm-12">
                <div class="row">
                    <br>
                </div>
                <table id="tipos_cirugia" class="table table-striped col-sm-12">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Id</th>
                            <th>Denominación</th>
                            <th>Color</th>
                            <th>Alerta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tipos_cirugia as $tipos_cirugia)
                            <tr>
                                <td>{{ $tipos_cirugia->id }}</td>
                                <td>{{ $tipos_cirugia->denominacion }}</td>
                                <td><input id="color" name="color" type="color"
                                        value={{ isset($tipos_cirugia->color) ? $tipos_cirugia->color : '#ff0000' }}
                                        @disabled(true) /></td>
                                <td>{{$tipos_cirugia->alerta}}</td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-2 form-group">
                                            <form method="post"
                                                action="{{ route('admin.tipos_cirugia.destroy', $tipos_cirugia->id) }}">
                                                @method('delete')
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger"
                                                    title="Eliminar tipo de cirugía">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-md-2 form-group">
                                            <form method="get"
                                                action="{{ route('admin.tipos_cirugia.edit', $tipos_cirugia->id) }}">
                                                <button type="submit" class="btn btn-outline-primary"
                                                    title="Editar tipo de cirugía">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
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
    <script src="{{ asset('admin1/tipos_cirugia/index.js') }}"></script>

    @stop
