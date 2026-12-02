@extends('adminlte::page')
@section('title', 'Pagina Principal')

@section('css')

@stop

@section('content_header')

    <h1>Atención de Cirugías</h1>

@stop

@section('content')
    <p>Sistema de Gestión de Cirugías</p>
    
    <a href="{{ route('admin.cirugias.create') }}" title="Crear nueva cirugía"
        style="position:fixed;	width:60px;	height:60px; top:60px;	right:40px;
        background-color:#FFF;	color:#25d366;	border-radius:50px;	text-align:center;
        font-size:30px;	box-shadow: 2px 2px 3px #999; z-index:100;"
         onMouseOver="this.style.color='#FFF'; this.style.background = '#25d366'"
        onMouseOut="this.style.color='#25d366'; this.style.background = '#fff'">
        <i class="fa fa-plus" style="margin-top:16px"></i>
    </a>

    <a href="{{ route('admin.pacientes.create') }}" title="Crear Nuevo Paciente"
        style="position:fixed;	width:60px;	height:60px; top:130px;	right:40px;
    background-color:#FFF;	color:#25d366;	border-radius:50px;	text-align:center;
    font-size:30px;	box-shadow: 2px 2px 3px #999; z-index:100;"
         onMouseOver="this.style.color='#FFF'; this.style.background = '#25d366'"
        onMouseOut="this.style.color='#25d366'; this.style.background = '#fff'">
        <i class="fa fa-user-plus" style="margin-top:16px"></i>
    </a>


    <a href="{{ route('admin.cirugias.cronograma') }}" title="Ir a Cronograma"
        style="position:fixed;	width:60px;	height:60px; top:200px;	right:40px;
    background-color:#FFF;	color:#25d366;	border-radius:50px;	text-align:center;
    font-size:30px;	box-shadow: 2px 2px 3px #999; z-index:100;"
         onMouseOver="this.style.color='#FFF'; this.style.background = '#25d366'"
        onMouseOut="this.style.color='#25d366'; this.style.background = '#fff'">
        <i class="fa fa-file" style="margin-top:16px"></i>
    </a>

    <div class="row">
        <div class="col-lg-3 col-md-6 col-xs-12">
            <marquee direction="up" behavior="alternate" loop="6">
                <div class="info-box bg-green ">
                    <span class="info-box-icon">
                        <a  class="info-box-icon btn-success"
                            style="width: 50px;  height: 50px; border-radius: 50%;"
                            href="{{ url('admin/cirugias?fec_desde=' . $fecha_mes->format('d-m-Y') . '&id_estado_cirugias=1') }}"
                            title="Lista de cirugías programadas">

                            <i class="fa fa-calendar-plus"></i></a>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-number">Cirugías programadas</span>
                        <span class="myDIV info-box-text"> Cantidad: {{ $cantidad_programados }}</span>
                        <span class="info-box-text">Desde el {{ $fecha_mes->format('d-m-Y') }}</span>
                    </div>
                </div>
            </marquee>
        </div>

        <div class="col-lg-3 col-md-6 col-xs-12">
            <marquee direction="up" behavior="alternate" loop="6">
                <div class="info-box bg-red ">
                    <span class="info-box-icon"><a  class="info-box-icon btn-danger"
                            style="width: 50px;  height: 50px; border-radius: 50%;"
                            href="{{ url('admin/cirugias?fec_desde=' . $fecha_mes->format('d-m-Y') . '&id_estado_cirugias=2') }}"
                            title="Lista de cirugías canceladas">
                            <i class="fa fa-calendar-minus"></i></a>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-number">Cirugías canceladas</span>
                        <span class="myDIV info-box-text">Cantidad: {{ $cantidad_cancelados }}</span>
                        <span class="info-box-text">Desde el {{ $fecha_mes->format('d-m-Y') }}</span>
                    </div>
                </div>
            </marquee>
        </div>

        <div class="col-lg-3 col-md-6 col-xs-12">
            <marquee direction="up" behavior="alternate" loop="6">
                <div class="info-box bg-secondary">
                    <span class="info-box-icon"><a  class="info-box-icon btn-secondary"
                            style="width: 50px;  height: 50px; border-radius: 50%;"
                            href="{{ url('admin/cirugias?fec_desde=' . $fecha_mes->format('d-m-Y') . '&id_estado_cirugias=3') }}"
                            title="Lista de cirugías realizadas">
                            <i class="fa fa-calendar-check"></i></a>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-number">Cirugías realizadas</span>
                        <span class="myDIV info-box-text">Cantidad: {{ $cantidad_realizados }}</span>
                        <span class="info-box-text">Desde el {{ $fecha_mes->format('d-m-Y') }}</span>
                    </div>
                </div>
            </marquee>
        </div>
         
       

    </div>
    







    @stop

    @section('css')
    @stop


    @section('js')


    @stop
