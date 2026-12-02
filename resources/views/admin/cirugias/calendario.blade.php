 @extends('adminlte::page')

 @section('title', 'Calendario de cirugías')


 @section('content_header')
     <h1>Calendario</h1>

 @stop

 @section('content')

     <div class="card">
         <div class="card-body">
             <div class="row">
                 <div class="form-group col-lg-10 col-md-12 col-sm-12">
                     <div id="calendar"
                         data-select-url="{{ route('admin.cirugias.fullcalendarAjax') }}"
                         data-events-url="{{ route('admin.cirugias.fullcalendar') }}"
                         data-resources-url="{{ route('admin.cirugias.resourcescalendar') }}"></div>
                 </div>
                 <div class="form-group col-lg-2 col-md-12 col-sm-12">
                     <br>
                     <div class="container text-center">

                         <div class="bg-secondary text-white">
                             <div class="p-3" style="text-transform:uppercase; font-weight: bolder">Boxes
                             </div>
                         </div>
                         <div class="list-group" style="padding: 1em">
                             @foreach ($instituciones as $institucion)
                                 <div class="list-group-item"
                                     style="border-radius:50px; border-color:{{ $institucion->color }}; text-align:center; 
                                            text-transform:uppercase; font-weight: bolder; font-size:12px; border-width:6px; padding: 2px;">
                                     {{ $institucion->nombre }}
                                 </div>
                             @endforeach
                         </div>

                     </div>
                 </div>
             </div>
         </div>
     </div>
 @stop

 @section('css')

     <style>
        
        
 

 
         .fc-toolbar {
             text-transform: capitalize;
         }

         .fc-day-header,
         .fc-col-header-cell-cushion {
             text-transform: capitalize;
         }

         .fc .fc-timegrid-event .fc-event-title {
             display: block !important;
             visibility: visible !important;
             opacity: 1 !important;
             color: #212529 !important;
             white-space: normal;
             overflow-wrap: anywhere;
         }
    
     
     </style>
 @stop

 @section('js') 
 
      @vite('resources/js/cirugias/calendario.js')

 @stop
