@extends('adminlte::page')

@section('title', 'Lista de quirófanos')

@section('content_header')
    <h1>Quirófanos</h1>
@stop

@section('content')
    <div class="card">
        <a href="{{ route('admin.quirofanos.create') }}" title="Crear nuevo quirófano"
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
                <table id="quirofanos" class="table table-striped col-sm-12">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Id</th>
                            <th>Nombre</th>
                             <th>Color</th>
                            <th>Teléfono</th>
                            <th>Mail</th>
                            <th>Dirección</th>
                            <th>CUIT</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quirofanos as $quirofano)
                            <tr>
                                <td>{{ $quirofano->id }}</td>
                                <td>{{ $quirofano->nombre }}</td>
                                 <td><input id="color" name="color" type="color"
                                        value={{ isset($quirofano->color) ? $quirofano->color : '#ff0000' }}
                                        @disabled(true) /></td>
                                <td>{{ $quirofano->telefono }}
                                <a href="https://api.whatsapp.com/send?phone=549{{$quirofano->telefono}}" title="Enviar Mensaje"  >
                        <img src="{{asset('img/whatsapp.png') }}" style=" width:20px;	height:20px;  "	 />
                    </a>
                                </td>
                                   <td>{{ $quirofano->mail }}</td>
                                <td>{{ $quirofano->direccion }}</td>
                                <td>{{ $quirofano->cuit }}</td>
                                <td>{{ $quirofano->observacion }}</td>
                                <td>
                                    <div class="row">
                                        <div class="col-md-4 form-group">
                                            <button type="button" class="btn btn-outline-danger"
                                                title="Eliminar Quirófano" data-toggle="modal"
                                                data-target="#EliminarModal" data-whatever="{{ $quirofano }}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <form method="get"
                                                action="{{ route('admin.quirofanos.edit', $quirofano->id) }}">

                                                <button type="submit" class="btn btn-outline-primary"
                                                    title="Editar Quirófano">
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
        @include('admin.quirofanos.partials.eliminar')
    </div>
    @stop
    @section('css')
    @stop

    @section('js')

        <script src="{{ asset('admin1/quirofanos/index.js') }}"></script>


    @stop
